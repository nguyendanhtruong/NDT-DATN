<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    /* =========================
        TRANG CHECKOUT
    ========================= */
    public function index()
    {
        $carts = Cart::with('product')
            ->where('user_id', Auth::id())
            ->get();

        if ($carts->isEmpty()) {
            return redirect()->route('cart.index')
                ->with('error', 'Giỏ hàng trống!');
        }

        $subtotal = $carts->sum(
            fn ($item) => $item->price_at_cart * $item->quantity
        );

        $shipping_fee = 30000;
        $total = $subtotal + $shipping_fee;

        return view('client.checkout.index', compact(
            'carts',
            'subtotal',
            'shipping_fee',
            'total'
        ));
    }

    /* =========================
        XỬ LÝ ĐẶT HÀNG
    ========================= */
    public function store(Request $request)
    {
        $request->validate([
            'customer_name'    => 'required|string|max:100',
            'customer_phone'   => 'required|string|max:20',
            'customer_address' => 'required|string|max:500',
            'customer_email'   => 'nullable|email',
            'payment_method'   => 'required|in:cod,bank_transfer,momo',
            'note'             => 'nullable|string|max:1000',
        ]);

        $carts = Cart::with('product')
            ->where('user_id', Auth::id())
            ->get();

        if ($carts->isEmpty()) {
            return redirect()->route('cart.index')
                ->with('error', 'Giỏ hàng trống!');
        }

        /* ===== KIỂM TRA TỒN KHO ===== */
        foreach ($carts as $item) {
            if ($item->product->stock < $item->quantity) {
                return back()->with(
                    'error',
                    'Sản phẩm "' . $item->product->name . '" không đủ hàng trong kho'
                );
            }
        }

        $subtotal = $carts->sum(
            fn ($item) => $item->price_at_cart * $item->quantity
        );

        $shipping_fee = 30000;
        $total = $subtotal + $shipping_fee;

        // mã đơn hàng
        $order_code = 'BG' . now()->format('YmdHis');

        DB::beginTransaction();
        try {
            /* ===== TẠO ĐƠN HÀNG ===== */
            $order = Order::create([
                'order_code'       => $order_code,
                'user_id'          => Auth::id(),
                'customer_name'    => $request->customer_name,
                'customer_email'   => $request->customer_email,
                'customer_phone'   => $request->customer_phone,
                'customer_address' => $request->customer_address,
                'total_amount'     => $total,
                'shipping_fee'     => $shipping_fee,
                'discount_amount'  => 0,
                'status'           => 'pending',
                'payment_method'   => $request->payment_method,
                'payment_status'   => 'unpaid',
                'note'             => $request->note,
            ]);

            /* ===== CHI TIẾT ĐƠN HÀNG ===== */
            foreach ($carts as $item) {
                OrderDetail::create([
                    'order_id'      => $order->id,
                    'product_id'    => $item->product_id,
                    'product_name'  => $item->product->name,
                    'product_image' => $item->product->image,
                    'price'         => $item->price_at_cart,
                    'quantity'      => $item->quantity,
                    'subtotal'      => $item->price_at_cart * $item->quantity,
                ]);

                // cập nhật kho
                $item->product->decrement('stock', $item->quantity);
                $item->product->increment('sold', $item->quantity);
            }

            // xoá giỏ hàng
            Cart::where('user_id', Auth::id())->delete();

            DB::commit();

            /* ===== PHÂN LUỒNG THANH TOÁN ===== */
            if ($request->payment_method === 'momo') {
                // MoMo cá nhân (giả lập)
                return redirect()->route('momo.payment', $order->id);
            }

            // COD / Bank transfer
            return redirect()->route('orders.success')
                ->with('order_code', $order->order_code);

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Thanh toán thất bại, vui lòng thử lại!');
        }
    }

    /* =========================
        MOMO CÁ NHÂN (GIẢ LẬP)
    ========================= */
    public function momoPayment(Order $order)
    {
        // chỉ cho thanh toán khi chưa trả tiền
        if ($order->payment_status === 'paid') {
            return redirect()->route('orders.success')
                ->with('order_code', $order->order_code);
        }

        return view('client.checkout.momo', compact('order'));
    }

    public function momoConfirm(Order $order)
    {
        if ($order->payment_status === 'paid') {
            return redirect()->route('orders.success')
                ->with('order_code', $order->order_code);
        }

        $order->update([
            'payment_status' => 'paid',
            'status' => 'confirmed'
        ]);

        return redirect()->route('orders.success')
            ->with('order_code', $order->order_code);
    }
}
