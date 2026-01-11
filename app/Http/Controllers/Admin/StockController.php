<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\StockHistory;

class StockController extends Controller
{
    // ===============================
    // 1. DANH SÁCH TỒN KHO
    // ===============================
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
            ->get();

        return view('admin.stock.index', compact('products'));
    }

    // ===============================
    // 2. THẺ KHO / LỊCH SỬ THEO SẢN PHẨM
    // ===============================
    public function history(Product $product)
    {
        $histories = StockHistory::with('creator')
            ->where('product_id', $product->id)
            ->orderByDesc('created_at')
            ->paginate(20);

        return view('admin.stock.history', compact('product', 'histories'));
    }
}
