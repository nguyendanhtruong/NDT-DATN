<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    /* =========================
     | DANH SÁCH ĐƠN HÀNG
     ========================= */
    public function index(Request $request)
    {
        $query = Order::query();

        // 🔍 tìm kiếm
        if ($request->filled('q')) {
            $query->where(function ($q) use ($request) {
                $q->where('order_code', 'like', '%' . $request->q . '%')
                  ->orWhere('customer_name', 'like', '%' . $request->q . '%');
            });
        }

        // lọc trạng thái
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // lọc thanh toán
        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->payment_method);
        }

        $orders = $query
            ->orderByDesc('created_at')
            ->paginate(20)
            ->withQueryString();

        return view('admin.orders.index', compact('orders'));
    }

    /* =========================
     | CHI TIẾT ĐƠN HÀNG
     ========================= */
    public function show(Order $order)
    {
        $order->load(['details.product', 'shipping', 'invoice']);
        return view('admin.orders.show', compact('order'));
    }

    /* =========================
     | CẬP NHẬT TRẠNG THÁI
     ========================= */
public function update(Request $request, Order $order)
{
    $request->validate([
        'status' => 'required|in:confirmed,delivered,cancelled'
    ]);

    // ❌ đã giao thì khoá
    if ($order->status === 'delivered') {
        return back()->with('error', 'Đơn hàng đã giao không thể chỉnh sửa');
    }

    DB::transaction(function () use ($order, $request) {

        /* ===== XÁC NHẬN ĐƠN ===== */
        if ($request->status === 'confirmed') {

            if ($order->status !== 'pending') {
                throw new \Exception('Chỉ có thể xác nhận đơn đang chờ');
            }

            $order->update([
                'status' => 'confirmed'
            ]);
        }

        /* ===== GIAO HÀNG (ADMIN) ===== */
        if ($request->status === 'delivered') {

            // ✅ ADMIN được phép giao khi confirmed hoặc shipping
            if (!in_array($order->status, ['confirmed', 'shipping'])) {
                throw new \Exception('Trạng thái đơn không hợp lệ để giao hàng');
            }

            // ✅ GHI NGHIỆP VỤ BÁN (CHỈ 1 LẦN)
            $order->recordSaleIfNeeded();

            // ✅ CẬP NHẬT ĐƠN
            $order->update([
                'status'         => 'delivered',
                'payment_status' => 'paid',
            ]);

            // ✅ CẬP NHẬT VẬN ĐƠN (NẾU CÓ)
            if ($order->shipping) {
                $order->shipping->update([
                    'shipping_status' => 'delivered',
                    'delivered_at'    => now(),
                ]);
            }
        }

        /* ===== HUỶ ĐƠN (ADMIN) ===== */
        if ($request->status === 'cancelled') {

            // ❌ không cho huỷ khi đã xác nhận hoặc đã giao
            if ($order->status !== 'pending') {
                throw new \Exception('Chỉ có thể huỷ đơn đang chờ');
            }

            // ❌ không cho huỷ nếu đã có vận đơn
            if ($order->shipping) {
                throw new \Exception('Đơn hàng đã tạo vận đơn không thể huỷ');
            }

            $order->update([
                'status' => 'cancelled'
            ]);
        }
    });

    return back()->with('success', 'Cập nhật trạng thái đơn hàng thành công');
}

    /* =========================
     | XOÁ ĐƠN HÀNG
     ========================= */
    public function destroy(Order $order)
    {
        if ($order->status === 'delivered') {
            return back()->with('error', 'Không thể xoá đơn hàng đã giao');
        }

        if ($order->shipping) {
            return back()->with('error', 'Không thể xoá đơn hàng đã có vận đơn');
        }

        DB::transaction(function () use ($order) {
            $order->delete();
        });

        return redirect()
            ->route('admin.orders.index')
            ->with('success', 'Đã xoá đơn hàng');
    }
}
