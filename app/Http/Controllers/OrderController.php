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
    /**
     * Danh sách đơn hàng của user
     */
    public function index()
    {
        $orders = Order::where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('client.orders.index', compact('orders'));
    }

    /**
     * Chi tiết đơn hàng
     */
    public function show(Order $order)
    {
        // 🔒 Bảo mật: chỉ chủ đơn mới xem được
        if ($order->user_id !== Auth::id()) {
            abort(403, 'Bạn không có quyền xem đơn hàng này');
        }

        // ✅ LOAD ĐỦ QUAN HỆ ĐỂ HIỂN THỊ ẢNH
        $order->load('details.product');

        return view('client.orders.show', compact('order'));
    }

    /**
     * Xử lý đặt hàng
     */
    public function store(Request $request)
    {
        // 1️⃣ Validate dữ liệu đầu vào
        $validated = $request->validate([
            'customer_name'     => 'required|string|max:100',
            'customer_phone'    => 'required|string|max:20',
            'customer_address'  => 'required|string|max:500',
            'customer_email'    => 'nullable|email|max:150',
            'payment_method'    => 'required|in:cod,bank_transfer,momo,vnpay,card',
            'note'              => 'nullable|string|max:1000',
        ]);

        // 2️⃣ Lấy giỏ hàng của user
        $cartItems = Cart::with('product')
            ->where('user_id', Auth::id())
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart')
                ->with('error', 'Giỏ hàng của bạn đang trống!');
        }

        // 3️⃣ Tính tổng tiền
        $subtotal = $cartItems->sum(
            fn ($item) => $item->price_at_cart * $item->quantity
        );

        $shippingFee    = 30000;
        $discountAmount = 0;
        $totalAmount    = $subtotal + $shippingFee - $discountAmount;

        DB::beginTransaction();

        try {
            // 4️⃣ Sinh mã đơn hàng (an toàn khi concurrent)
            $lastId = Order::lockForUpdate()->max('id') ?? 0;
            $orderCode = 'BG' . str_pad($lastId + 1, 6, '0', STR_PAD_LEFT);

            // 5️⃣ Tạo đơn hàng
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

            // 6️⃣ Tạo chi tiết đơn + cập nhật kho
            foreach ($cartItems as $item) {

                $product = $item->product;

                // Kiểm tra tồn kho
                if (!$product || $product->stock < $item->quantity) {
                    throw new \Exception(
                        "Sản phẩm {$product->name} không đủ tồn kho"
                    );
                }

                // Lưu snapshot chi tiết đơn
                OrderDetail::create([
                    'order_id'       => $order->id,
                    'product_id'     => $product->id,
                    'product_name'   => $product->name,
                    'product_image'  => $product->image, // chỉ lưu tên file
                    'price'          => $item->price_at_cart,
                    'quantity'       => $item->quantity,
                    'subtotal'       => $item->price_at_cart * $item->quantity,
                ]);

                // Cập nhật kho
                $product->decrement('stock', $item->quantity);
                $product->increment('sold', $item->quantity);

                // Ghi lịch sử xuất kho
                StockHistory::create([
                    'product_id'      => $product->id,
                    'reference_type'  => 'sale',
                    'reference_id'    => $order->id,
                    'quantity_change' => -$item->quantity,
                    'quantity_after'  => $product->stock,
                    'note'            => "Bán theo đơn {$orderCode}",
                ]);
            }

            // 7️⃣ Xóa giỏ hàng
            Cart::where('user_id', Auth::id())->delete();

            DB::commit();

            // 8️⃣ Điều hướng sang trang chi tiết đơn
            return redirect()
                ->route('orders.show', $order->id)
                ->with('success', '🎉 Đặt hàng thành công!');

        } catch (\Exception $e) {

            DB::rollBack();

            Log::error(
                '[ORDER ERROR] UserID: ' . Auth::id() .
                ' | Message: ' . $e->getMessage()
            );

            return redirect()->back()
                ->with('error', 'Đặt hàng thất bại! ' . $e->getMessage());
        }
    }
}
