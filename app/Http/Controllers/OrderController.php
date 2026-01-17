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
    /* ==========================
     | DANH SÁCH ĐƠN HÀNG USER
     ========================== */
    public function index()
    {
        $orders = Order::where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('client.orders.index', compact('orders'));
    }

    /* ==========================
     | CHI TIẾT ĐƠN HÀNG
     ========================== */
    public function show(Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403, 'Bạn không có quyền xem đơn hàng này');
        }

        $order->load('details.product');

        return view('client.orders.show', compact('order'));
    }

    /* ==========================
     | ĐẶT HÀNG
     ========================== */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_name'     => 'required|string|max:100',
            'customer_phone'    => 'required|string|max:20',
            'customer_address'  => 'required|string|max:500',
            'customer_email'    => 'nullable|email|max:150',
            'payment_method'    => 'required|in:cod,bank_transfer,momo,vnpay,card',
            'note'              => 'nullable|string|max:1000',
        ]);

        $cartItems = Cart::with('product')
            ->where('user_id', Auth::id())
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()
                ->route('cart.index')
                ->with('error', 'Giỏ hàng của bạn đang trống!');
        }

        $subtotal = $cartItems->sum(
            fn ($item) => $item->price_at_cart * $item->quantity
        );

        $shippingFee    = 30000;
        $discountAmount = 0;
        $totalAmount    = $subtotal + $shippingFee - $discountAmount;

        DB::beginTransaction();

        try {
            // 🔐 Sinh mã đơn
            $lastId = Order::lockForUpdate()->max('id') ?? 0;
            $orderCode = 'BG' . str_pad($lastId + 1, 6, '0', STR_PAD_LEFT);

            $order = Order::create([
                'order_code'       => $orderCode,
                'user_id'          => Auth::id(),
                'customer_name'    => $validated['customer_name'],
                'customer_email'   => $validated['customer_email'] ?? null,
                'customer_phone'   => $validated['customer_phone'],
                'customer_address' => $validated['customer_address'],
                'total_amount'     => $totalAmount,
                'shipping_fee'     => $shippingFee,
                'discount_amount'  => $discountAmount,
                'payment_method'   => $validated['payment_method'],
                'payment_status'   => 'unpaid',
                'status'           => 'pending',
                'note'             => $validated['note'] ?? null,
            ]);

            foreach ($cartItems as $item) {
                $product = $item->product;

                if (!$product) {
                    throw new \Exception('Sản phẩm không tồn tại');
                }

                // ❌ Không đủ kho
                if ($product->stock < $item->quantity) {
                    throw new \Exception(
                        "Sản phẩm {$product->name} không đủ tồn kho"
                    );
                }

                // ❌ HẾT HẠN SỬ DỤNG (DÙNG ACCESSOR)
                if ($product->is_expired) {
                    throw new \Exception(
                        "Sản phẩm {$product->name} đã hết hạn sử dụng"
                    );
                }

                OrderDetail::create([
                    'order_id'      => $order->id,
                    'product_id'    => $product->id,
                    'product_name'  => $product->name,
                    'product_image' => $product->image,
                    'price'         => $item->price_at_cart,
                    'quantity'      => $item->quantity,
                    'subtotal'      => $item->price_at_cart * $item->quantity,
                ]);

                // 🔻 Trừ kho
                $product->decrement('stock', $item->quantity);
                $product->increment('sold', $item->quantity);

                StockHistory::create([
                    'product_id'      => $product->id,
                    'reference_type'  => 'sale',
                    'reference_id'    => $order->id,
                    'quantity_change' => -$item->quantity,
                    'quantity_after'  => $product->stock,
                    'note'            => "Bán theo đơn {$orderCode}",
                ]);
            }

            // 🧹 Xoá giỏ hàng
            Cart::where('user_id', Auth::id())->delete();

            DB::commit();

            return redirect()
                ->route('orders.show', $order->id)
                ->with('success', '🎉 Đặt hàng thành công!');

        } catch (\Exception $e) {

            DB::rollBack();
            Log::error('[ORDER ERROR] ' . $e->getMessage());

            return back()->with('error', $e->getMessage());
        }
    }

    /* ==========================
     | USER HUỶ ĐƠN (CHỈ PENDING)
     ========================== */
    public function cancel(Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403, 'Bạn không có quyền huỷ đơn hàng này');
        }

        if ($order->status !== 'pending') {
            return back()->with(
                'error',
                'Chỉ có thể huỷ đơn hàng khi đang chờ xác nhận!'
            );
        }

        DB::beginTransaction();

        try {
            $order->load('details.product');

            foreach ($order->details as $item) {
                if ($item->product) {
                    $item->product->increment('stock', $item->quantity);
                    $item->product->decrement('sold', $item->quantity);

                    StockHistory::create([
                        'product_id'      => $item->product_id,
                        'reference_type'  => 'return',
                        'reference_id'    => $order->id,
                        'quantity_change' => $item->quantity,
                        'quantity_after'  => $item->product->stock,
                        'note'            => "Khách huỷ đơn {$order->order_code}",
                    ]);
                }
            }

            $order->update([
                'status'         => 'cancelled',
                'payment_status' => 'unpaid',
            ]);

            DB::commit();

            return back()->with('success', '✅ Huỷ đơn hàng thành công');

        } catch (\Exception $e) {

            DB::rollBack();
            Log::error('[ORDER CANCEL ERROR] ' . $e->getMessage());

            return back()->with('error', 'Huỷ đơn hàng thất bại');
        }
    }
}
