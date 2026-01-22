<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\StockHistory;
use Carbon\Carbon;

class StockController extends Controller
{
    /* ===============================
        1. DANH SÁCH TỒN KHO
    =============================== */
    public function index()
    {
        $products = Product::select(
                'id',
                'name',
                'stock',
                'sold',
                'status'
            )
            ->orderBy('name')
            ->get()
            ->map(function ($product) {

                // 🔔 Đếm số lô sắp hết hạn (<=30 ngày)
                $product->near_expiry_count = StockHistory::where('product_id', $product->id)
                    ->whereNotNull('expiry_date')
                    ->whereBetween('expiry_date', [
                        now(),
                        now()->addDays(30)
                    ])
                    ->count();

                // ❌ Đếm số lô đã hết hạn
                $product->expired_count = StockHistory::where('product_id', $product->id)
                    ->whereNotNull('expiry_date')
                    ->where('expiry_date', '<', now())
                    ->count();

                return $product;
            });

        return view('admin.stock.index', compact('products'));
    }

    /* ===============================
        2. THẺ KHO / LỊCH SỬ SẢN PHẨM
    =============================== */
    public function history(Product $product)
    {
        $histories = StockHistory::with('creator')
            ->where('product_id', $product->id)
            ->orderByDesc('created_at')
            ->paginate(20);

        return view(
            'admin.stock.history',
            compact('product', 'histories')
        );
    }
}
