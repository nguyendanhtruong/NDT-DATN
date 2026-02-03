<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\StockHistory;

class StockController extends Controller
{
    /* ===============================
        1. DANH SÁCH TỒN KHO
    =============================== */
    public function index()
    {
        $products = Product::select('id','name','stock','sold','status')
            ->orderBy('name')
            ->get();

        return view('admin.stock.index', compact('products'));
    }

    /* ===============================
        2. THẺ KHO / LỊCH SỬ SẢN PHẨM
    =============================== */
    public function history(Product $product)
    {
        // 1️⃣ LỊCH SỬ CHI TIẾT
        $histories = StockHistory::with('creator')
            ->where('product_id', $product->id)
            ->orderByDesc('created_at')
            ->paginate(20);

        // 2️⃣ TỔNG NHẬP / XUẤT / HOÀN
        $summary = StockHistory::where('product_id', $product->id)
            ->selectRaw('reference_type, SUM(quantity_change) as total')
            ->groupBy('reference_type')
            ->pluck('total', 'reference_type');

        // 3️⃣ TỒN ĐẦU KỲ
        $first = StockHistory::where('product_id', $product->id)
            ->orderBy('created_at')
            ->first();

        $openingStock = $first
            ? $first->quantity_after - $first->quantity_change
            : 0;

        // 4️⃣ TỒN CUỐI KỲ
        $closingStock = $product->stock;

        return view('admin.stock.history', [
            'product'       => $product,
            'histories'     => $histories,
            'summary'       => $summary,
            'openingStock'  => $openingStock,
            'closingStock'  => $closingStock,
        ]);
    }
}
