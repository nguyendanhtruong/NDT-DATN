<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Blog;
use App\Models\Slider; // ⭐ THÊM

class HomeController extends Controller
{
    public function index()
    {
        // SLIDER
        $sliders = Slider::where('status', 1)
            ->orderBy('sort_order')
            ->get();

        // SẢN PHẨM NỔI BẬT
        $featuredProducts = Product::where('is_featured', 1)
            ->where('status', 1)
            ->latest()
            ->take(8)
            ->get();

        // SẢN PHẨM MỚI
        $newProducts = Product::where('is_new', 1)
            ->where('status', 1)
            ->latest()
            ->take(8)
            ->get();

        // BLOG
        $blogs = Blog::where('status', 1)
            ->latest()
            ->take(3)
            ->get();

        return view('client.home', compact(
            'sliders',           // ⭐ TRUYỀN SANG VIEW
            'featuredProducts',
            'newProducts',
            'blogs'
        ));
    }
}
