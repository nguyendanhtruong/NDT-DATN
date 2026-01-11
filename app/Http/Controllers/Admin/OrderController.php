<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * DANH SÁCH ĐƠN HÀNG
     */
    public function index()
    {
        $orders = Order::latest()->paginate(20);
        return view('admin.orders.index', compact('orders'));
    }

    /**
     * CHI TIẾT ĐƠN HÀNG
     */
    public function show(Order $order)
    {
        $order->load('details');
        return view('admin.orders.show', compact('order'));
    }

    /**
     * CẬP NHẬT TRẠNG THÁI
     */
    public function update(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:pending,confirmed,shipping,delivered,cancelled'
        ]);

        $order->update([
            'status' => $request->status
        ]);

        return back()->with('success', 'Cập nhật trạng thái thành công');
    }

    /**
     * XOÁ ĐƠN HÀNG
     */
    public function destroy(Order $order)
    {
        // ❗ Không cho xoá đơn đã giao
        if ($order->status === 'delivered') {
            return back()->with('error', 'Không thể xoá đơn hàng đã giao!');
        }

        // Xoá chi tiết đơn hàng (nếu chưa cascade)
        $order->details()->delete();

        $order->delete();

        return redirect()
            ->route('admin.orders.index')
            ->with('success', 'Đã xoá đơn hàng');
    }
}
