<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Category;
use App\Models\Brand;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    /* =========================
        DANH SÁCH + TÌM KIẾM + LỌC
    ========================= */
    public function index(Request $request)
    {
        $query = Product::with([
    'category',
    'brand',
    'images',
    'stockHistories' // ✅ BẮT BUỘC để lấy hạn sử dụng
]);

        // 🔍 tìm theo tên
        if ($request->filled('keyword')) {
            $query->where('name','like','%'.$request->keyword.'%');
        }

        // 📂 lọc danh mục
        if ($request->filled('category_id')) {
            $query->where('category_id',$request->category_id);
        }

        // 🏷️ lọc thương hiệu
        if ($request->filled('brand_id')) {
            $query->where('brand_id',$request->brand_id);
        }

        // 👁️ lọc trạng thái
        if ($request->filled('status')) {
            $query->where('status',$request->status);
        }

        $products = $query->latest()
            ->paginate(10)
            ->appends($request->query());

        return view('admin.products.index', [
            'products'   => $products,
            'categories' => Category::all(),
            'brands'     => Brand::all(),
        ]);
    }

    /* =========================
        FORM TẠO
    ========================= */
    public function create()
    {
        return view('admin.products.create', [
            'categories' => Category::all(),
            'brands'     => Brand::all()
        ]);
    }

    /* =========================
        LƯU SẢN PHẨM
    ========================= */
    public function store(Request $request)
    {
        $request->validate([
            'name'              => 'required|string|max:255',
            'price'             => 'required|numeric|min:0',
            'sale_price'        => 'nullable|numeric|min:0',
            'category_id'       => 'required|exists:categories,id',
            'brand_id'          => 'nullable|exists:brands,id',
            'image'             => 'required|image|mimes:jpg,jpeg,png,webp',
            'gallery.*'         => 'nullable|image|mimes:jpg,jpeg,png,webp',
            'stock'             => 'nullable|integer|min:0',
            'short_description' => 'nullable|string|max:500',
            'description'       => 'nullable|string',
        ]);

        DB::beginTransaction();

        try {
            // ===== SLUG KHÔNG TRÙNG =====
            $slug = Str::slug($request->name);
            $count = Product::where('slug','like',$slug.'%')->count();
            if ($count) $slug .= '-'.($count+1);

            // ===== ẢNH CHÍNH =====
            $mainName = time().'_'.$request->image->getClientOriginalName();
            $request->image->move(public_path('uploads/products/main'), $mainName);

            // ===== LƯU PRODUCT =====
            $product = Product::create([
                'name'              => $request->name,
                'slug'              => $slug,
                'price'             => $request->price,
                'sale_price'        => $request->sale_price,
                'category_id'       => $request->category_id,
                'brand_id'          => $request->brand_id,
                'image'             => $mainName,
                'stock'             => $request->stock ?? 0,
                'status'            => $request->status ?? 1,
                'short_description' => $request->short_description,
                'description'       => $request->description,
            ]);

            // ===== ẢNH PHỤ =====
            if ($request->hasFile('gallery')) {
                $order = 0;
                foreach ($request->gallery as $img) {
                    $name = time().'_'.$order.'_'.$img->getClientOriginalName();
                    $img->move(public_path('uploads/products/gallery'), $name);

                    ProductImage::create([
                        'product_id' => $product->id,
                        'image'      => $name,
                        'sort_order' => $order++
                    ]);
                }
            }

            DB::commit();
            return redirect()->route('admin.products.index')
                ->with('success','Thêm sản phẩm thành công');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors('Có lỗi xảy ra');
        }
    }

    /* =========================
        FORM SỬA
    ========================= */
    public function edit(Product $product)
    {
        $product->load('images');

        return view('admin.products.edit', [
            'product'    => $product,
            'categories' => Category::all(),
            'brands'     => Brand::all()
        ]);
    }

    /* =========================
        CẬP NHẬT
    ========================= */
    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name'              => 'required|string|max:255',
            'price'             => 'required|numeric|min:0',
            'sale_price'        => 'nullable|numeric|min:0',
            'category_id'       => 'required|exists:categories,id',
            'brand_id'          => 'nullable|exists:brands,id',
            'image'             => 'nullable|image|mimes:jpg,jpeg,png,webp',
            'gallery.*'         => 'nullable|image|mimes:jpg,jpeg,png,webp',
            'stock'             => 'nullable|integer|min:0',
            'short_description' => 'nullable|string|max:500',
            'description'       => 'nullable|string',
        ]);

        DB::beginTransaction();

        try {
            // ===== SLUG KHÔNG TRÙNG =====
            $slug = Str::slug($request->name);
            $count = Product::where('slug','like',$slug.'%')
                ->where('id','!=',$product->id)
                ->count();
            if ($count) $slug .= '-'.($count+1);

            $data = [
                    'name'              => $request->name,
                    'slug'              => $slug,
                    'price'             => $request->price,
                    'sale_price'        => $request->sale_price,
                    'category_id'       => $request->category_id,
                    'brand_id'          => $request->brand_id,
                    'status'            => $request->status ?? 1,
                    'short_description' => $request->short_description,
                    'description'       => $request->description,
                ];


            // ===== ẢNH CHÍNH =====
            if ($request->hasFile('image')) {
                @unlink(public_path('uploads/products/main/'.$product->image));
                $mainName = time().'_'.$request->image->getClientOriginalName();
                $request->image->move(public_path('uploads/products/main'), $mainName);
                $data['image'] = $mainName;
            }

            $product->update($data);

            // ===== THÊM ẢNH PHỤ =====
            if ($request->hasFile('gallery')) {
                $order = ($product->images()->max('sort_order') ?? 0) + 1;
                foreach ($request->gallery as $img) {
                    $name = time().'_'.$order.'_'.$img->getClientOriginalName();
                    $img->move(public_path('uploads/products/gallery'), $name);

                    ProductImage::create([
                        'product_id' => $product->id,
                        'image'      => $name,
                        'sort_order' => $order++
                    ]);
                }
            }

            DB::commit();
            return back()->with('success','Cập nhật thành công');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors('Có lỗi xảy ra');
        }
    }

    /* =========================
        XOÁ
    ========================= */
    public function destroy(Product $product)
    {
        $product->load('images');

        @unlink(public_path('uploads/products/main/'.$product->image));

        foreach ($product->images as $img) {
            @unlink(public_path('uploads/products/gallery/'.$img->image));
        }

        $product->delete();

        return back()->with('success','Đã xoá sản phẩm');
    }
}
