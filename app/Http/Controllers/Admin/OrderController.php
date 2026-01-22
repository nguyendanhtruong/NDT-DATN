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

    // 🔍 Tìm theo mã đơn hoặc tên khách
    if ($request->filled('q')) {
        $query->where(function ($q) use ($request) {
            $q->where('order_code', 'like', '%' . $request->q . '%')
              ->orWhere('customer_name', 'like', '%' . $request->q . '%');
        });
    }

    // 📌 Lọc trạng thái đơn
    if ($request->filled('status')) {
        $query->where('status', $request->status);
    }

    // 💳 Lọc phương thức thanh toán
    if ($request->filled('payment_method')) {
        $query->where('payment_method', $request->payment_method);
    }

    $orders = $query
        ->orderByDesc('created_at')
        ->paginate(20)
        ->withQueryString(); // ⚠️ Giữ query khi phân trang

    return view('admin.orders.index', compact('orders'));
}

    /* =========================
     | CHI TIẾT ĐƠN HÀNG
     ========================= */
    public function show(Order $order)
    {
        $order->load(['details', 'shipping', 'invoice']);
        return view('admin.orders.show', compact('order'));
    }

    /* =========================
     | ADMIN XÁC NHẬN / HUỶ ĐƠN
     ========================= */
    public function update(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:confirmed,cancelled'
        ]);

        // ❌ Đơn đã giao thì không được sửa
        if ($order->status === 'delivered') {
            return back()->with('error', 'Đơn hàng đã giao không thể chỉnh sửa');
        }

        // ❌ Chỉ xử lý khi đang chờ hoặc đã xác nhận
        if (!in_array($order->status, ['pending', 'confirmed'])) {
            return back()->with('error', 'Không thể cập nhật trạng thái đơn này');
        }

        // ❌ Không cho huỷ nếu đã có vận đơn
        if ($order->shipping && $request->status === 'cancelled') {
            return back()->with('error', 'Đơn hàng đã tạo vận đơn không thể huỷ');
        }

        // ❌ Chỉ đơn đang chờ mới được xác nhận
        if ($request->status === 'confirmed' && $order->status !== 'pending') {
            return back()->with('error', 'Chỉ có thể xác nhận đơn đang chờ');
        }

        DB::transaction(function () use ($order, $request) {
            $order->update([
                'status' => $request->status
            ]);
        });

        return back()->with('success', 'Cập nhật trạng thái đơn hàng thành công');
    }

    /* =========================
     | XOÁ ĐƠN HÀNG
     ========================= */
    public function destroy(Order $order)
    {
        // ❌ Không xoá đơn đã giao
        if ($order->status === 'delivered') {
            return back()->with('error', 'Không thể xoá đơn hàng đã giao');
        }

        // ❌ Không xoá nếu đã có vận đơn
        if ($order->shipping) {
            return back()->with('error', 'Không thể xoá đơn hàng đã có vận đơn');
        }

        DB::transaction(function () use ($order) {
            $order->delete(); // cascade xoá order_details
        });

        return redirect()
            ->route('admin.orders.index')
            ->with('success', 'Đã xoá đơn hàng');
    }
}
