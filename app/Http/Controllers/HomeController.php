<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Blog;
use App\Models\Slider;

class HomeController extends Controller
{
    public function index()
    {
        /* ================= SLIDER ================= */
        $sliders = Slider::where('status', 1)
            ->orderBy('sort_order')
            ->get();

        /* ================= SẢN PHẨM NỔI BẬT (LUÔN ĐỦ 4) ================= */
        // Lấy sản phẩm được đánh dấu nổi bật
        $featuredProducts = Product::where('is_featured', 1)
            ->where('status', 1)
            ->latest()
            ->take(4)
            ->get();
        /* ================= SẢN PHẨM BÁN CHẠY (TOP 4) ================= */
        $bestSellingProducts = Product::where('status', 1)
            ->orderByDesc('sold')
            ->take(4)
            ->get();
        // Nếu chưa đủ 4 → lấy thêm sản phẩm thường
        if ($featuredProducts->count() < 4) {
            $need = 4 - $featuredProducts->count();

            $extraProducts = Product::where('status', 1)
                ->whereNotIn('id', $featuredProducts->pluck('id'))
                ->latest()
                ->take($need)
                ->get();

            $featuredProducts = $featuredProducts->merge($extraProducts);
        }

        /* ================= SẢN PHẨM MỚI ================= */
        $newProducts = Product::where('is_new', 1)
            ->where('status', 1)
            ->latest()
            ->take(4)
            ->get();

        /* ================= BLOG ================= */
        $blogs = Blog::where('status', 1)
            ->latest()
            ->take(3)
            ->get();

        return view('client.home', compact(
            'sliders',
            'featuredProducts',
            'bestSellingProducts',
            'blogs'
        ));
    }
}
