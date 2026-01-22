<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
class BlogController extends Controller
{
    // =========================
    // DANH SÁCH BLOG
    // =========================
    public function index()
    {
        $blogs = Blog::with('author')
            ->latest()
            ->paginate(10);

        return view('admin.blogs.index', compact('blogs'));
    }

    // =========================
    // FORM THÊM
    // =========================
    public function create()
    {
        return view('admin.blogs.create');
    }

    // =========================
    // LƯU BLOG
    // =========================
    public function store(Request $request)
    {
        $request->validate([
            'title'             => 'required|max:255',
            'short_description' => 'nullable|max:500',
            'content'           => 'required',
            'image'             => 'nullable|image|max:2048',
            'status'            => 'required|in:0,1',
        ]);

        $data = [
            'title'             => $request->input('title'),
            'slug'              => Str::slug($request->input('title')) . '-' . time(),
            'short_description' => $request->input('short_description'),
            'content'           => $request->input('content'),
            'status'            => (int) $request->input('status'),
            'author_id'         => Auth::id(),
            'views'             => 0,
        ];

        // Upload ảnh từ máy
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')
                ->store('blogs', 'public');
        }

        Blog::create($data);

        return redirect()
            ->route('admin.blogs.index')
            ->with('success', 'Thêm bài viết thành công');
    }

    // =========================
    // FORM SỬA
    // =========================
    public function edit(Blog $blog)
    {
        return view('admin.blogs.edit', compact('blog'));
    }

    // =========================
    // CẬP NHẬT BLOG
    // =========================
    public function update(Request $request, Blog $blog)
    {
        $request->validate([
            'title'             => 'required|max:255',
            'short_description' => 'nullable|max:500',
            'content'           => 'required',
            'image'             => 'nullable|image|max:2048',
            'status'            => 'required|in:0,1',
        ]);

        $data = [
            'title'             => $request->input('title'),
            'slug'              => Str::slug($request->input('title')),
            'short_description' => $request->input('short_description'),
            'content'           => $request->input('content'),
            'status'            => (int) $request->input('status'),
        ];

        // Nếu upload ảnh mới → xoá ảnh cũ
        if ($request->hasFile('image')) {

            if ($blog->image && Storage::disk('public')->exists($blog->image)) {
                Storage::disk('public')->delete($blog->image);
            }

            $data['image'] = $request->file('image')
                ->store('blogs', 'public');
        }

        $blog->update($data);

        return redirect()
            ->route('admin.blogs.index')
            ->with('success', 'Cập nhật bài viết thành công');
    }

    // =========================
    // XOÁ BLOG
    // =========================
    public function destroy(Blog $blog)
    {
        if ($blog->image && Storage::disk('public')->exists($blog->image)) {
            Storage::disk('public')->delete($blog->image);
        }

        $blog->delete();

        return back()->with('success', 'Đã xoá bài viết');
    }
}
