<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\StockHistory;

class StockController extends Controller
{
    // DANH SÁCH TỒN KHO
    public function index()
    {
        $products = Product::select('id', 'name', 'stock', 'sold')
            ->orderBy('name')
            ->get();

        return view('admin.stock.index', compact('products'));
    }

    // LỊCH SỬ KHO THEO SẢN PHẨM
    public function history(Product $product)
    {
        $histories = StockHistory::where('product_id', $product->id)
            ->orderByDesc('created_at')
            ->get();

        return view('admin.stock.history', compact('product', 'histories'));
    }
}
