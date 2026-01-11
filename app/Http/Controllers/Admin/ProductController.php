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
    public function index()
    {
        $products = Product::with('category','brand','images')
            ->latest()->paginate(10);

        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        return view('admin.products.create', [
            'categories' => Category::all(),
            'brands'     => Brand::all()
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'price'       => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
            'brand_id'    => 'nullable|exists:brands,id',
            'image'       => 'required|image|mimes:jpg,jpeg,png,webp',
            'gallery.*'   => 'nullable|image|mimes:jpg,jpeg,png,webp',
            'stock'       => 'nullable|integer|min:0'
        ]);

        DB::beginTransaction();

        try {
            /* ===== ẢNH CHÍNH ===== */
            $mainName = time().'_'.$request->image->getClientOriginalName();
            $request->image->move(public_path('uploads/products/main'), $mainName);

            /* ===== LƯU SẢN PHẨM ===== */
            $product = Product::create([
                'name'              => $request->name,
                'slug'              => Str::slug($request->name),
                'price'             => $request->price,
                'sale_price'        => $request->sale_price,
                'category_id'       => $request->category_id,
                'brand_id'          => $request->brand_id,
                'image'             => $mainName,
                'stock'             => $request->stock ?? 0,
                'status'            => $request->status ?? 1,

                // ✅ BẮT BUỘC PHẢI CÓ
                'short_description' => $request->short_description,
                'description'       => $request->description,
            ]);

            /* ===== ẢNH PHỤ ===== */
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

            return redirect()
                ->route('admin.products.index')
                ->with('success','Thêm sản phẩm thành công');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors('Có lỗi xảy ra khi thêm sản phẩm');
        }
    }

    public function edit(Product $product)
    {
        $product->load('images');

        return view('admin.products.edit', [
            'product'    => $product,
            'categories' => Category::all(),
            'brands'     => Brand::all()
        ]);
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'price'       => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
            'brand_id'    => 'nullable|exists:brands,id',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp',
            'gallery.*'   => 'nullable|image|mimes:jpg,jpeg,png,webp',
            'stock'       => 'nullable|integer|min:0'
        ]);

        DB::beginTransaction();

        try {
            /* ===== ẢNH CHÍNH ===== */
            if ($request->hasFile('image')) {
                if ($product->image && file_exists(public_path('uploads/products/main/'.$product->image))) {
                    unlink(public_path('uploads/products/main/'.$product->image));
                }

                $mainName = time().'_'.$request->image->getClientOriginalName();
                $request->image->move(public_path('uploads/products/main'), $mainName);
                $product->image = $mainName;
            }

            /* ===== UPDATE DATA ===== */
            $product->update([
                'name'              => $request->name,
                'slug'              => Str::slug($request->name),
                'price'             => $request->price,
                'sale_price'        => $request->sale_price,
                'stock'             => $request->stock ?? 0,
                'category_id'       => $request->category_id,
                'brand_id'          => $request->brand_id,
                'status'            => $request->status ?? 1,

                // ✅ BẮT BUỘC
                'short_description' => $request->short_description,
                'description'       => $request->description,
            ]);

            /* ===== THÊM ẢNH PHỤ ===== */
            if ($request->hasFile('gallery')) {
                $order = $product->images()->max('sort_order') + 1;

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
            return back()->with('success','Cập nhật sản phẩm thành công');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors('Có lỗi xảy ra khi cập nhật');
        }
    }

    public function destroy(Product $product)
    {
        $product->load('images');

        if ($product->image && file_exists(public_path('uploads/products/main/'.$product->image))) {
            unlink(public_path('uploads/products/main/'.$product->image));
        }

        foreach ($product->images as $img) {
            if (file_exists(public_path('uploads/products/gallery/'.$img->image))) {
                unlink(public_path('uploads/products/gallery/'.$img->image));
            }
        }

        $product->delete();

        return back()->with('success','Đã xoá sản phẩm');
    }
}
