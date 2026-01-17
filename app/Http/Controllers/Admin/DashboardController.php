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

        /* ================= DOANH THU ================= */
        $revenueToday = Order::whereDate('created_at', $today)
            ->where('status', '!=', 'cancelled')
            ->sum('total_amount');

        $revenueWeek = Order::whereBetween('created_at', [
                Carbon::now()->startOfWeek(),
                Carbon::now()->endOfWeek()
            ])
            ->where('status', '!=', 'cancelled')
            ->sum('total_amount');

        $revenueMonth = Order::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->where('status', '!=', 'cancelled')
            ->sum('total_amount');

        $revenueYear = Order::whereYear('created_at', now()->year)
            ->where('status', '!=', 'cancelled')
            ->sum('total_amount');

        /* ================= THỐNG KÊ KHÁC ================= */
        $orderToday = Order::whereDate('created_at', $today)->count();
        $totalCustomers = User::where('role', 'user')->count();
        $newCustomers = User::where('role', 'user')
            ->whereDate('created_at', $today)
            ->count();

        $totalProducts = Product::count();
        $lowStock = Product::where('stock', '<=', 5)->count();

        /* ================= BIỂU ĐỒ 7 NGÀY ================= */
        $revenue7Days = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);

            $revenue7Days[] = [
                'date'  => $date->format('d/m'),
                'value' => Order::whereDate('created_at', $date)
                    ->where('status', '!=', 'cancelled')
                    ->sum('total_amount'),
            ];
        }

        /* ================= TOP SẢN PHẨM ================= */
        $topProducts = Product::orderByDesc('sold')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'revenueToday',
            'revenueWeek',
            'revenueMonth',
            'revenueYear',
            'orderToday',
            'totalCustomers',
            'newCustomers',
            'totalProducts',
            'lowStock',
            'revenue7Days',
            'topProducts'
        ));
    }
}
