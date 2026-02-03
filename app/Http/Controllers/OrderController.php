<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Cart;
use App\Models\OrderDetail;
use App\Models\StockHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class OrderController extends Controller
{
    /* =====================================================
     | DANH SÁCH ĐƠN HÀNG CỦA NGƯỜI DÙNG
     | GHI CHÚ:
     | - Chỉ lấy đơn hàng của user đang đăng nhập
     | - Sắp xếp mới nhất trước
     ===================================================== */
    public function index()
    {
        $orders = Order::where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('client.orders.index', compact('orders'));
    }

    /* =====================================================
     | CHI TIẾT ĐƠN HÀNG
     | GHI CHÚ:
     | - User chỉ được xem đơn hàng của chính mình
     | - Load chi tiết sản phẩm + thông tin giao hàng
     ===================================================== */
    public function show(Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        $order->load([
            'details.product',
            'shipping'
        ]);

        return view('client.orders.show', compact('order'));
    }

    /* =====================================================
     | ĐẶT HÀNG
     | GHI CHÚ NGHIỆP VỤ:
     | - Kiểm tra giỏ hàng
     | - Kiểm tra tồn kho
     | - Tạo đơn + chi tiết đơn
     | - Trừ kho CHỈ 1 LẦN tại đây
     | - Xoá giỏ hàng sau khi đặt thành công
     ===================================================== */
    public function store(Request $request)
    {
        /* ===== VALIDATE DỮ LIỆU ĐẶT HÀNG ===== */
        $validated = $request->validate([
            'customer_name'     => 'required|string|max:100',
            'customer_phone'    => 'required|string|max:20',
            'customer_address'  => 'required|string|max:500',
            'customer_email'    => 'nullable|email|max:150',
            'payment_method'    => 'required|in:cod,bank_transfer,momo,vnpay,card',
            'note'              => 'nullable|string|max:1000',
        ]);

        /* ===== LẤY GIỎ HÀNG ===== */
        $cartItems = Cart::with('product')
            ->where('user_id', Auth::id())
            ->get();

        if ($cartItems->isEmpty()) {
            return back()->with('error', 'Giỏ hàng trống');
        }

        DB::beginTransaction();

        try {
            /* ===== KIỂM TRA TỒN KHO ===== */
            foreach ($cartItems as $item) {
                if (
                    !$item->product ||
                    $item->product->stock < $item->quantity
                ) {
                    throw new \Exception('Sản phẩm không đủ tồn kho');
                }
            }

            /* ===== TÍNH TIỀN ===== */
            $subtotal = $cartItems->sum(
                fn ($i) => $i->price_at_cart * $i->quantity
            );
            $shippingFee = 30000;
            $totalAmount = $subtotal + $shippingFee;

            /* ===== TẠO MÃ ĐƠN HÀNG ===== */
            $lastId = Order::lockForUpdate()->max('id') ?? 0;
            $orderCode = 'BG' . str_pad($lastId + 1, 6, '0', STR_PAD_LEFT);

            /* ===== TẠO ĐƠN HÀNG ===== */
            $order = Order::create([
                'order_code'       => $orderCode,
                'user_id'          => Auth::id(),
                'customer_name'    => $validated['customer_name'],
                'customer_email'   => $validated['customer_email'] ?? null,
                'customer_phone'   => $validated['customer_phone'],
                'customer_address' => $validated['customer_address'],
                'total_amount'     => $totalAmount,
                'shipping_fee'     => $shippingFee,
                'discount_amount'  => 0,
                'payment_method'   => $validated['payment_method'],
                'payment_status'   => 'unpaid',
                'status'           => 'pending', // trạng thái ban đầu
                'note'             => $validated['note'] ?? null,
            ]);

            /* ===== TẠO CHI TIẾT ĐƠN + TRỪ KHO ===== */
            foreach ($cartItems as $item) {

                $product = $item->product;

                OrderDetail::create([
                    'order_id'      => $order->id,
                    'product_id'    => $product->id,
                    'product_name'  => $product->name,
                    'product_image' => $product->image,
                    'price'         => $item->price_at_cart,
                    'quantity'      => $item->quantity,
                    'subtotal'      => $item->price_at_cart * $item->quantity,
                ]);

                // 🔥 TRỪ KHO THỰC
                $product->decrement('stock', $item->quantity);
                $product->increment('sold', $item->quantity);
            }

            /* ===== XOÁ GIỎ HÀNG ===== */
            Cart::where('user_id', Auth::id())->delete();

            DB::commit();

            return redirect()
                ->route('orders.show', $order)
                ->with('success', '🎉 Đặt hàng thành công');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error($e->getMessage());
            return back()->with('error', $e->getMessage());
        }
    }

    /* =====================================================
     | USER HUỶ ĐƠN
     | GHI CHÚ NGHIỆP VỤ:
     | - Chỉ huỷ khi trạng thái = pending
     | - Hoàn kho + ghi lịch sử kho
     | - Cập nhật trạng thái = cancelled
     ===================================================== */
    public function cancel(Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        if ($order->status !== 'pending') {
            return back()->with('error', 'Chỉ huỷ khi đơn đang chờ xác nhận');
        }

        DB::transaction(function () use ($order) {

            $order->load('details.product');

            foreach ($order->details as $item) {
                if ($item->product) {

                    // ✅ HOÀN KHO
                    $item->product->increment('stock', $item->quantity);
                    $item->product->decrement('sold', $item->quantity);

                    // ✅ GHI LỊCH SỬ KHO
                    StockHistory::create([
                        'product_id'      => $item->product_id,
                        'reference_type'  => StockHistory::TYPE_RETURN,
                        'reference_id'    => $order->id,
                        'quantity_change' => $item->quantity,
                        'quantity_after'  => $item->product->stock,
                        'note'            => "Khách huỷ đơn {$order->order_code}",
                        'created_by'      => Auth::id(),
                    ]);
                }
            }

            $order->update([
                'status' => 'cancelled',
                'payment_status' => 'unpaid',
            ]);
        });

        return back()->with('success', 'Huỷ đơn thành công');
    }

    /* =====================================================
     | USER XÁC NHẬN ĐÃ NHẬN HÀNG
     | GHI CHÚ NGHIỆP VỤ:
     | - Chỉ xác nhận khi trạng thái = shipping
     | - Ghi nhận nghiệp vụ bán
     | - Cập nhật trạng thái = delivered
     ===================================================== */
    public function confirmReceived(Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        if ($order->status !== 'shipping') {
            return back()->with('error', 'Đơn hàng chưa ở trạng thái giao');
        }

        DB::transaction(function () use ($order) {

            // ✅ GHI NHẬN DOANH THU
            $order->recordSaleIfNeeded();

            $order->update([
                'status' => 'delivered',
                'payment_status' => 'paid',
            ]);

            if ($order->shipping) {
                $order->shipping->update([
                    'shipping_status' => 'delivered',
                    'delivered_at' => now(),
                ]);
            }
        });

        return back()->with('success', '🎉 Xác nhận nhận hàng thành công');
    }
}
