<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StockHistory;
use App\Models\Product;
use Illuminate\Http\Request;

class StockHistoryController extends Controller
{
    /* ============================
        LỊCH SỬ KHO TOÀN HỆ THỐNG
    ============================ */
    public function index(Request $request)
    {
        $query = StockHistory::with(['product', 'creator'])
            ->orderByDesc('created_at');

        // 🔍 lọc theo sản phẩm
        if ($request->filled('product_id')) {
            $query->where('product_id', $request->product_id);
        }

        // 🔍 lọc theo loại nghiệp vụ
        if ($request->filled('reference_type')) {
            $query->where('reference_type', $request->reference_type);
        }

        // 🔍 lọc theo ngày
        if ($request->filled('from_date')) {
            $query->whereDate('created_at', '>=', $request->from_date);
        }

        if ($request->filled('to_date')) {
            $query->whereDate('created_at', '<=', $request->to_date);
        }

        $histories = $query
            ->paginate(20)
            ->withQueryString();

        $products = Product::select('id','name')
            ->orderBy('name')
            ->get();

        return view('admin.stock.history_all', [
            'histories' => $histories,
            'products'  => $products,
        ]);
    }
}
