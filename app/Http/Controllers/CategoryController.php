<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function show($slug)
    {
        $category = Category::where('slug', $slug)->where('status', 1)->firstOrFail();
        
        $products = Product::where('category_id', $category->id)
            ->orWhereIn('category_id', $category->children->pluck('id')) // nếu có danh mục con
            ->where('status', 1)
            ->with(['brand', 'productImages'])
            ->paginate(16);

        return view('category.show', compact('category', 'products'));
    }
}