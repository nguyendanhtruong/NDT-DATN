<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use App\Models\StockHistory;
use App\Models\Slider;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ProductController extends Controller
{
    /* =====================================================
     | DANH SÁCH SẢN PHẨM + TÌM KIẾM + BỘ LỌC
     ===================================================== */
    public function index(Request $request)
    {
        /* ===== SLIDER ===== */
        $sliders = Slider::where('status', 1)
            ->orderByDesc('id')
            ->get();

        /* ===== QUERY SẢN PHẨM ===== */
        $query = Product::query()
            ->active()
            ->withCount('approvedReviews as review_count')
            ->withAvg('approvedReviews as average_rating', 'rating');

        /* ===== TÌM KIẾM ===== */
        if ($request->filled('keyword')) {
            $query->where('name', 'like', '%' . trim($request->keyword) . '%');
        }

        /* ===== LỌC DANH MỤC ===== */
        if ($request->filled('category')) {
            $query->where('category_id', (int) $request->category);
        }

        /* ===== LỌC THƯƠNG HIỆU ===== */
        if ($request->filled('brand')) {
            $query->whereIn(
                'brand_id',
                array_map('intval', (array) $request->brand)
            );
        }

        /* ===== LỌC GIÁ (SLIDER) ===== */
        $min = $request->filled('min_price')
            ? max(0, (int) $request->min_price)
            : null;

        $max = $request->filled('max_price')
            ? max(0, (int) $request->max_price)
            : null;

        if ($min !== null && $max !== null) {
            if ($min > $max) {
                [$min, $max] = [$max, $min];
            }

            $query->whereRaw(
                'IFNULL(sale_price, price) BETWEEN ? AND ?',
                [$min, $max]
            );
        } elseif ($min !== null) {
            $query->whereRaw(
                'IFNULL(sale_price, price) >= ?',
                [$min]
            );
        } elseif ($max !== null) {
            $query->whereRaw(
                'IFNULL(sale_price, price) <= ?',
                [$max]
            );
        }

        /* ===== PHÂN TRANG ===== */
        $products = $query
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('client.products.index', [
            'products'   => $products,
            'brands'     => Brand::orderBy('name')->get(),
            'categories' => Category::orderBy('name')->get(),
            'sliders'    => $sliders,
        ]);
    }

    /* =====================================================
     | CHI TIẾT SẢN PHẨM
     ===================================================== */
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
            ->withCount('approvedReviews as review_count')
            ->withAvg('approvedReviews as average_rating', 'rating')
            ->firstOrFail();

        /* ===== HẠN SỬ DỤNG ===== */
        $expiryDate = StockHistory::where('product_id', $product->id)
            ->whereNotNull('expiry_date')
            ->whereDate('expiry_date', '>=', now())
            ->orderBy('expiry_date')
            ->value('expiry_date');

        $expiryStatus = null;

        if ($expiryDate) {
            $daysLeft = Carbon::now()->diffInDays(
                Carbon::parse($expiryDate),
                false
            );

            if ($daysLeft < 0) {
                $expiryStatus = 'expired';
            } elseif ($daysLeft <= 30) {
                $expiryStatus = 'warning';
            } else {
                $expiryStatus = 'ok';
            }
        }

        /* ===== SẢN PHẨM LIÊN QUAN ===== */
        $relatedProducts = Product::active()
            ->where('id', '!=', $product->id)
            ->where(function ($q) use ($product) {
                $q->where('category_id', $product->category_id)
                  ->orWhere('brand_id', $product->brand_id);
            })
            ->withCount('approvedReviews as review_count')
            ->withAvg('approvedReviews as average_rating', 'rating')
            ->limit(6)
            ->get();

        return view('client.products.show', compact(
            'product',
            'relatedProducts',
            'expiryDate',
            'expiryStatus'
        ));
    }
}
