<?php

namespace App\Http\Controllers;

use App\Models\Page;

class PageController extends Controller
{
    /**
     * Hiển thị trang tĩnh theo slug
     * Ví dụ:
     *  - /gioi-thieu
     *  - /chinh-sach
     *  - /dieu-khoan
     */
    public function show(string $slug)
    {
        $page = Page::where('slug', $slug)
            ->where('status', 1)
            ->firstOrFail();

        return view('client.pages.show', compact('page'));
    }
}
