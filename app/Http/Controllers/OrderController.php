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
            abort(403);
        }

        $order->load(['details.product', 'shipping']);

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

        DB::beginTransaction();

        try {
            /* ========= KIỂM TRA HẠN SỬ DỤNG ========= */
            foreach ($cartItems as $item) {
                $product = $item->product;

                if (!$product) {
                    throw new \Exception('Sản phẩm không tồn tại');
                }

                // ❌ Không đủ tồn kho
                if ($product->stock < $item->quantity) {
                    throw new \Exception(
                        "Sản phẩm {$product->name} không đủ tồn kho"
                    );
                }

                // ❌ Kiểm tra có lô hàng hết hạn
                $expired = StockHistory::where('product_id', $product->id)
                    ->whereNotNull('expiry_date')
                    ->whereDate('expiry_date', '<', now())
                    ->exists();

                if ($expired) {
                    throw new \Exception(
                        "Sản phẩm {$product->name} đã hết hạn sử dụng"
                    );
                }
            }

            /* ========= TÍNH TIỀN ========= */
            $subtotal = $cartItems->sum(
                fn ($item) => $item->price_at_cart * $item->quantity
            );

            $shippingFee    = 30000;
            $discountAmount = 0;
            $totalAmount    = $subtotal + $shippingFee - $discountAmount;

            /* ========= TẠO ĐƠN ========= */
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

            /* ========= CHI TIẾT + TRỪ KHO ========= */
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

            Cart::where('user_id', Auth::id())->delete();

            DB::commit();

            return redirect()
                ->route('orders.show', $order)
                ->with('success', '🎉 Đặt hàng thành công!');

        } catch (\Exception $e) {

            DB::rollBack();
            Log::error('[ORDER ERROR] ' . $e->getMessage());

            return back()->with('error', $e->getMessage());
        }
    }

    /* ==========================
     | USER HUỶ ĐƠN
     ========================== */
    public function cancel(Order $order)
    {
        if ($order->user_id !== Auth::id()) abort(403);

        if ($order->status !== 'pending') {
            return back()->with('error', 'Chỉ huỷ khi đang chờ xác nhận');
        }

        DB::transaction(function () use ($order) {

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
        });

        return back()->with('success', '✅ Huỷ đơn hàng thành công');
    }

    
    /* ==========================
     | USER XÁC NHẬN ĐÃ NHẬN HÀNG
     ========================== */
    public function confirmReceived(Order $order)
    {
        if ($order->user_id !== Auth::id()) abort(403);

        if ($order->status !== 'shipping') {
            return back()->with('error', 'Đơn hàng chưa ở trạng thái đang giao');
        }

        DB::transaction(function () use ($order) {

            $order->load('shipping');

            $order->update([
                'status'         => 'delivered',
                'payment_status' => 'paid',
            ]);

            if ($order->shipping) {
                $order->shipping->update([
                    'shipping_status' => 'delivered',
                    'delivered_at'    => now(),
                ]);
            }
        });

        return back()->with('success', '🎉 Xác nhận nhận hàng thành công');
    }
}
