<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PageController extends Controller
{
    /* ================= DANH SÁCH ================= */
    public function index()
    {
        $pages = Page::latest()->paginate(10);
        return view('admin.pages.index', compact('pages'));
    }

    /* ================= FORM THÊM ================= */
    public function create()
    {
        return view('admin.pages.create');
    }

    /* ================= LƯU TRANG ================= */
    public function store(Request $request)
    {
        $request->validate([
            'title'   => 'required|string|max:150',
            'content' => 'required',
            'image'   => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status'  => 'required|in:0,1',
        ]);

        // slug
        $slug = Str::slug($request->title);
        if (Page::where('slug', $slug)->exists()) {
            $slug .= '-' . time();
        }

        // upload ảnh
        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('pages', 'public');
        }

Page::create([
    'title'   => $request->input('title'),
    'slug'    => $slug,
    'content' => $request->input('content'),
    'image'   => $imagePath,
    'status'  => $request->input('status'),
]);


        return redirect()
            ->route('admin.pages.index')
            ->with('success', '✅ Đã thêm trang');
    }

    /* ================= FORM SỬA ================= */
    public function edit(Page $page)
    {
        return view('admin.pages.edit', compact('page'));
    }

    /* ================= CẬP NHẬT ================= */
    public function update(Request $request, Page $page)
    {
        $request->validate([
            'title'   => 'required|string|max:150',
            'content' => 'required',
            'image'   => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status'  => 'required|in:0,1',
        ]);

        // giữ ảnh cũ
        $imagePath = $page->image;

        // nếu upload ảnh mới
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('pages', 'public');
        }

        // ✅ UPDATE DUY NHẤT 1 LẦN
$page->update([
    'title'   => $request->input('title'),
    'content' => $request->input('content'),
    'image'   => $imagePath,
    'status'  => $request->input('status'),
]);


        return redirect()
            ->route('admin.pages.edit', $page)
            ->with('success', '✅ Đã cập nhật trang');
    }

    /* ================= XOÁ ================= */
    public function destroy(Page $page)
    {
        $page->delete();

        return redirect()
            ->route('admin.pages.index')
            ->with('success', '🗑️ Đã xoá trang');
    }
}
