<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProductImage;

class ProductImageController extends Controller
{
    public function destroy(ProductImage $image)
    {
        // ❌ Không cho xoá ảnh cuối cùng
        if ($image->product->images()->count() <= 1) {
            return back()->withErrors('Sản phẩm phải có ít nhất 1 ảnh phụ');
        }

        $path = public_path('uploads/products/gallery/' . $image->image);

        if (file_exists($path)) {
            unlink($path);
        }

        $image->delete();

        return back()->with('success','Đã xoá ảnh phụ');
    }
}
