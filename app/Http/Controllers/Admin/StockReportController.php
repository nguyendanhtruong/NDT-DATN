<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StockHistory;
use App\Models\Product;
use Illuminate\Http\Request;

class StockReportController extends Controller
{
    public function index(Request $request)
    {
        // ====== FILTER ======
        $date      = $request->input('date', now()->toDateString());
        $productId = $request->input('product_id');

        // ====== TỔNG HỢP THEO NGÀY ======
        $dailyQuery = StockHistory::selectRaw('
                reference_type,
                SUM(quantity_change) as total
            ')
            ->whereDate('created_at', $date);

        if ($productId) {
            $dailyQuery->where('product_id', $productId);
        }

        $daily = $dailyQuery
            ->groupBy('reference_type')
            ->pluck('total', 'reference_type');

        // ====== CHI TIẾT THEO GIỜ ======
        $hourlyQuery = StockHistory::selectRaw('
                HOUR(created_at) as hour,
                reference_type,
                SUM(quantity_change) as total
            ')
            ->whereDate('created_at', $date);

        if ($productId) {
            $hourlyQuery->where('product_id', $productId);
        }

        $hourly = $hourlyQuery
            ->groupBy('hour', 'reference_type')
            ->orderBy('hour')
            ->get();

        $products = Product::orderBy('name')->get();

        return view('admin.stock.report', compact(
            'date',
            'productId',
            'daily',
            'hourly',
            'products'
        ));
    }
}
