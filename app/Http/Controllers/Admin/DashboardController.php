<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;
use App\Models\Product;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();

        // Doanh thu hôm nay (không lấy đơn bị huỷ)
        $todayRevenue = Order::whereDate('created_at', $today)
            ->where('status', '!=', 'cancelled')
            ->sum('total_amount');

        // Đơn hàng hôm nay
        $todayOrders = Order::whereDate('created_at', $today)->count();

        // Khách hàng mới
        $newCustomers = User::where('role', 'user')
            ->whereDate('created_at', $today)
            ->count();

        // Sản phẩm sắp hết
        $lowStockCount = Product::where('stock', '<=', 5)->count();

        // Doanh thu 7 ngày gần nhất
        $last7Days = collect();
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);

            $last7Days->push([
                'date' => $date->format('d/m'),
                'revenue' => Order::whereDate('created_at', $date)
                    ->where('status', '!=', 'cancelled')
                    ->sum('total_amount'),
            ]);
        }

        return view('admin.dashboard', compact(
            'todayRevenue',
            'todayOrders',
            'newCustomers',
            'lowStockCount',
            'last7Days'
        ));
    }
}
