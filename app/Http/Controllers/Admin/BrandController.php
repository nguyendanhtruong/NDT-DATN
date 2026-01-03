<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BrandController extends Controller
{
    /**
     * DANH SÁCH THƯƠNG HIỆU
     */
    public function index()
    {
        $brands = Brand::latest()->paginate(10);
        return view('admin.brands.index', compact('brands'));
    }

    /**
     * FORM THÊM
     */
    public function create()
    {
        return view('admin.brands.create');
    }

    /**
     * LƯU THƯƠNG HIỆU
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'   => 'required|max:100',
            'origin' => 'nullable|max:100',
            'website'=> 'nullable|max:255',
            'status' => 'required|in:0,1',
        ]);

        Brand::create([
            'name'        => $request->name,
            'slug'        => Str::slug($request->name),
            'origin'      => $request->origin,
            'website'     => $request->website,
            'description' => $request->description,
            'status'      => $request->status,
        ]);

        return redirect()
            ->route('admin.brands.index')
            ->with('success', '✅ Thêm thương hiệu thành công');
    }

    /**
     * FORM SỬA
     */
    public function edit(Brand $brand)
    {
        return view('admin.brands.edit', compact('brand'));
    }

    /**
     * CẬP NHẬT
     */
    public function update(Request $request, Brand $brand)
    {
        $request->validate([
            'name'   => 'required|max:100',
            'origin' => 'nullable|max:100',
            'website'=> 'nullable|max:255',
            'status' => 'required|in:0,1',
        ]);

        $brand->update([
            'name'        => $request->name,
            'slug'        => Str::slug($request->name),
            'origin'      => $request->origin,
            'website'     => $request->website,
            'description' => $request->description,
            'status'      => $request->status,
        ]);

        return redirect()
            ->route('admin.brands.index')
            ->with('success', '✏️ Cập nhật thương hiệu thành công');
    }

    /**
     * XÓA
     */
    public function destroy(Brand $brand)
    {
        $brand->delete();

        return redirect()
            ->route('admin.brands.index')
            ->with('success', '🗑️ Đã xóa thương hiệu');
    }
}
