<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PageController extends Controller
{
    /* ===== DANH SÁCH ===== */
    public function index()
    {
        $pages = Page::latest()->paginate(10);
        return view('admin.pages.index', compact('pages'));
    }

    /* ===== FORM THÊM ===== */
    public function create()
    {
        return view('admin.pages.create');
    }

    /* ===== LƯU TRANG ===== */
    public function store(Request $request)
    {
        $request->validate([
            'title'    => 'required|max:150',
            'content'  => 'required',
            'image'    => 'nullable|image|max:2048',
            'images.*' => 'nullable|image|max:2048',
            'status'   => 'required|in:0,1',
        ]);

        // slug
        $slug = Str::slug($request->title);
        if (Page::where('slug', $slug)->exists()) {
            $slug .= '-' . time();
        }

        // ảnh chính
        $mainImage = null;
        if ($request->hasFile('image')) {
            $mainImage = $request->file('image')->store('pages/main', 'public');
        }

        // content gốc
        $content = trim($request->input('content'));

        // ảnh phụ (gallery)
        if ($request->hasFile('images')) {
            $gallery = '<hr><div class="grid grid-cols-2 md:grid-cols-3 gap-4 mt-6">';
            foreach ($request->file('images') as $img) {
                $path = $img->store('pages/gallery', 'public');
                $gallery .= '<img src="/storage/'.$path.'" class="rounded-xl shadow">';
            }
            $gallery .= '</div>';

            $content .= $gallery;
        }

        Page::create([
            'title'   => $request->title,
            'slug'    => $slug,
            'content' => $content,
            'image'   => $mainImage,
            'status'  => $request->status,
        ]);

        return redirect()
            ->route('admin.pages.index')
            ->with('success', '✅ Thêm trang thành công');
    }

    /* ===== FORM SỬA ===== */
    public function edit(Page $page)
    {
        return view('admin.pages.edit', compact('page'));
    }

    /* ===== CẬP NHẬT ===== */
    public function update(Request $request, Page $page)
    {
        $request->validate([
            'title'    => 'required|max:150',
            'content'  => 'required',
            'image'    => 'nullable|image|max:2048',
            'images.*' => 'nullable|image|max:2048',
            'status'   => 'required|in:0,1',
        ]);

        // ảnh chính
        $mainImage = $page->image;
        if ($request->hasFile('image')) {
            $mainImage = $request->file('image')->store('pages/main', 'public');
        }

        /**
         * ⚠ QUAN TRỌNG
         * LUÔN lấy content người dùng nhập (KHÔNG lấy content cũ)
         */
        $content = trim($request->input('content'));

        // nếu upload ảnh phụ mới → tạo gallery mới
        if ($request->hasFile('images')) {
            $gallery = '<hr><div class="grid grid-cols-2 md:grid-cols-3 gap-4 mt-6">';
            foreach ($request->file('images') as $img) {
                $path = $img->store('pages/gallery', 'public');
                $gallery .= '<img src="/storage/'.$path.'" class="rounded-xl shadow">';
            }
            $gallery .= '</div>';

            $content .= $gallery;
        }

        $page->update([
            'title'   => $request->title,
            'content' => $content,
            'image'   => $mainImage,
            'status'  => $request->status,
        ]);

        return back()->with('success', '✅ Cập nhật trang thành công');
    }

    /* ===== XOÁ ===== */
    public function destroy(Page $page)
    {
        $page->delete();

        return redirect()
            ->route('admin.pages.index')
            ->with('success', '🗑️ Đã xoá trang');
    }
}
