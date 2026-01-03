<?php

namespace App\Http\Controllers;

use App\Models\Blog;

class BlogController extends Controller
{
    // Danh sách bài viết
    public function index()
    {
        $blogs = Blog::where('status', 1)
            ->latest()
            ->paginate(6);

        return view('client.blogs.index', compact('blogs'));
    }

    // Chi tiết bài viết
    public function show($slug)
    {
        $blog = Blog::where('slug', $slug)
            ->where('status', 1)
            ->firstOrFail();

        // tăng lượt xem
        $blog->increment('views');

        // gợi ý bài viết khác
        $relatedBlogs = Blog::where('id', '!=', $blog->id)
            ->where('status', 1)
            ->latest()
            ->limit(4)
            ->get();

        return view('client.blogs.show', compact('blog', 'relatedBlogs'));
    }
}
