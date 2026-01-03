<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Carbon\Carbon;

class ReviewController extends Controller
{
    public function index()
    {
        $reviews = Review::with('product','user')
            ->latest()->paginate(10);

        return view('admin.reviews.index', compact('reviews'));
    }

    public function update(Review $review)
    {
        $review->update([
            'status' => 1,
            'approved_at' => Carbon::now()
        ]);

        // cập nhật rating sản phẩm
        $product = $review->product;
        $product->rating = $product->reviews()->where('status',1)->avg('rating');
        $product->review_count = $product->reviews()->where('status',1)->count();
        $product->save();

        return back()->with('success','Đã duyệt đánh giá');
    }

    public function destroy(Review $review)
    {
        $review->delete();
        return back()->with('success','Đã xóa đánh giá');
    }
}
