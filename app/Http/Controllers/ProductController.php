<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use App\Models\StockHistory;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\Slider;
class ProductController extends Controller
{
    /* ==========================
     | DANH SÁCH SẢN PHẨM + BỘ LỌC
     ========================== */
   public function index(Request $request)
{
$sliders = Slider::where('status',1)
    ->orderBy('id','desc')   // hoặc ->latest()
    ->get();

    $query = Product::query()
        ->active()
        ->withCount('approvedReviews as review_count')
        ->withAvg('approvedReviews as average_rating','rating');

    /* ===== SEARCH ===== */
    if ($request->filled('keyword')) {
        $query->where('name','like','%'.$request->keyword.'%');
    }

    /* ===== BRAND (checkbox) ===== */
    if ($request->filled('brand')) {
        $query->whereIn('brand_id', (array)$request->brand);
    }

    /* ===== PRICE FILTER ===== */
    if ($request->filled('price')) {
        $query->where(function ($q) use ($request) {

            $realPrice = "IFNULL(sale_price, price)";

            foreach ($request->price as $price) {
                match ($price) {
                    'under_100' => $q->orWhereRaw("$realPrice < 100000"),
                    '100_200'   => $q->orWhereRaw("$realPrice BETWEEN 100000 AND 200000"),
                    '200_300'   => $q->orWhereRaw("$realPrice BETWEEN 200000 AND 300000"),
                    'over_500'  => $q->orWhereRaw("$realPrice > 500000"),
                };
            }
        });
    }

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

    /* ==========================
     | CHI TIẾT SẢN PHẨM
     ========================== */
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

        /* ===== HẠN SỬ DỤNG (LÔ GẦN NHẤT) ===== */
        $expiryDate = StockHistory::where('product_id', $product->id)
            ->whereNotNull('expiry_date')
            ->whereDate('expiry_date', '>=', now())
            ->orderBy('expiry_date', 'asc')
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
            ->withAvg('approvedReviews as average_rating', 'rating')
            ->withCount('approvedReviews as review_count')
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
