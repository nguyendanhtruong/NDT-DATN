<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function store(Request $request, Product $product)
    {
        $request->validate([
            'rating'  => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        // ❌ Không cho đánh giá trùng
        $exists = Review::where('product_id', $product->id)
            ->where('user_id', Auth::id())
            ->exists();

        if ($exists) {
            return back()->withErrors('Bạn đã đánh giá sản phẩm này rồi');
        }

        Review::create([
            'product_id' => $product->id,
            'user_id'    => Auth::id(),
            'rating'     => $request->rating,
            'comment'    => $request->comment,
            'status'     => 0, // chờ admin duyệt
        ]);

        return back()->with('success', 'Đã gửi đánh giá, chờ duyệt');
    }
}
