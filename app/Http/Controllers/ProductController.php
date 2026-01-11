<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * ==========================
     * DANH SÁCH SẢN PHẨM
     * ==========================
     */
    public function index(Request $request)
    {
        $query = Product::query()
            ->active()
            ->withCount([
                'approvedReviews as review_count'
            ])
            ->withAvg(
                'approvedReviews as average_rating',
                'rating'
            );

        // 🔍 Tìm theo từ khoá
        if ($request->filled('keyword')) {
            $query->where('name', 'like', '%' . $request->keyword . '%');
        }

        // 📂 Lọc theo danh mục
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        // 🏷️ Lọc theo thương hiệu
        if ($request->filled('brand')) {
            $query->where('brand_id', $request->brand);
        }

        $products = $query
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('client.products.index', [
            'products'   => $products,
            'categories' => Category::all(),
            'brands'     => Brand::all()
        ]);
    }

    /**
     * ==========================
     * CHI TIẾT SẢN PHẨM
     * ==========================
     */
    public function show($slug)
    {
        $product = Product::where('slug', $slug)
            ->active()
            ->with([
                'images',
                'category',
                'brand',
                'approvedReviews.user'
            ])
            ->withCount([
                'approvedReviews as review_count'
            ])
            ->withAvg(
                'approvedReviews as average_rating',
                'rating'
            )
            ->firstOrFail();

        return view('client.products.show', compact('product'));
    }
}
