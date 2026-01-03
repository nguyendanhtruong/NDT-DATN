<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::where('status',1);

        if ($request->keyword) {
            $query->where('name','like','%'.$request->keyword.'%');
        }

        if ($request->category) {
            $query->where('category_id',$request->category);
        }

        if ($request->brand) {
            $query->where('brand_id',$request->brand);
        }

        $products = $query->latest()->paginate(12);

        return view('client.products.index', [
            'products'=>$products,
            'categories'=>Category::all(),
            'brands'=>Brand::all()
        ]);
    }

    public function show($slug)
    {
        $product = Product::where('slug',$slug)
            ->where('status',1)
            ->with('images')
            ->firstOrFail();

        return view('client.products.show', compact('product'));
    }
}
