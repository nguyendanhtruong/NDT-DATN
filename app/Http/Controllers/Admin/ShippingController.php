<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Shipping;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ShippingController extends Controller
{
    /* ==========================
     | DANH SÁCH VẬN ĐƠN
     ========================== */
    public function index(Request $request)
    {
        $query = Shipping::with('order')->latest();

        if ($request->filled('q')) {
            $query->where('tracking_code', 'like', '%' . $request->q . '%');
        }

        if ($request->filled('status')) {
            $query->where('shipping_status', $request->status);
        }

        $shippings = $query->paginate(20)->withQueryString();

        return view('admin.shippings.index', compact('shippings'));
    }

    /* ==========================
     | FORM TẠO VẬN ĐƠN
     ========================== */
    public function create(Order $order)
    {
        if ($order->status !== 'confirmed') {
            return back()->with('error', 'Chỉ tạo vận đơn khi đơn hàng đã xác nhận');
        }

        if ($order->shipping) {
            return back()->with('error', 'Đơn hàng này đã có vận đơn');
        }

        return view('admin.shippings.create', compact('order'));
    }

    /* ==========================
     | LƯU VẬN ĐƠN (CHỜ LẤY HÀNG)
     ========================== */
    public function store(Request $request, Order $order)
    {
        $request->validate([
            'carrier' => 'required|string|max:50'
        ]);

        if (
            $order->status !== 'confirmed' ||
            $order->shipping
        ) {
            return back()->with('error', 'Không thể tạo vận đơn cho đơn hàng này');
        }

        DB::transaction(function () use ($request, $order) {

            // Sinh mã vận đơn không trùng
            do {
                $trackingCode = 'VD' . strtoupper(Str::random(8));
            } while (Shipping::where('tracking_code', $trackingCode)->exists());

            Shipping::create([
                'order_id'        => $order->id,
                'carrier'         => $request->carrier,
                'tracking_code'   => $trackingCode,
                'shipping_status' => 'created', // ⏳ CHỜ LẤY HÀNG
            ]);
        });

        return redirect()
            ->route('admin.orders.show', $order)
            ->with('success', '🚚 Đã tạo vận đơn – chờ đơn vị vận chuyển lấy hàng');
    }

    /* ==========================
     | XÁC NHẬN ĐÃ LẤY HÀNG
     | (TỪ SHIPPING INDEX)
     ========================== */
    public function pickup(Shipping $shipping)
    {
        if ($shipping->shipping_status !== 'created') {
            return back()->with('error', 'Vận đơn không hợp lệ để lấy hàng');
        }

        DB::transaction(function () use ($shipping) {

            // Vận đơn sang đang giao
            $shipping->update([
                'shipping_status' => 'in_transit',
                'shipped_at'      => now(),
            ]);

            // Đơn hàng sang đang giao
            $shipping->order->update([
                'status' => 'shipping'
            ]);
        });

        return back()->with('success', '📦 Đã lấy hàng – đơn hàng đang giao');
    }

    /* ==========================
     | CẬP NHẬT TRẠNG THÁI LỖI
     ========================== */
    public function update(Request $request, Shipping $shipping)
    {
        $request->validate([
            'shipping_status' => 'required|in:failed,returned'
        ]);

        DB::transaction(function () use ($request, $shipping) {

            $shipping->update([
                'shipping_status' => $request->shipping_status
            ]);

            // Đưa đơn hàng về đã xác nhận
            $shipping->order->update([
                'status' => 'confirmed'
            ]);
        });

        return back()->with('success', 'Cập nhật trạng thái vận chuyển thành công');
    }
}
