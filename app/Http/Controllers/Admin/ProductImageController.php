<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProductImage;

class ProductImageController extends Controller
{
    public function destroy(ProductImage $image)
    {
        if (file_exists(public_path('uploads/products/gallery/'.$image->image))) {
            unlink(public_path('uploads/products/gallery/'.$image->image));
        }

        $image->delete();
        return back()->with('success','Đã xoá ảnh');
    }
}
