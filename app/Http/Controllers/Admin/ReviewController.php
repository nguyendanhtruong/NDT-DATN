<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index()
    {
        $reviews = Review::with('product', 'user')
            ->latest()
            ->paginate(10);

        return view('admin.reviews.index', compact('reviews'));
    }

    /**
     * Duyệt / Ẩn đánh giá
     */
    public function update(Request $request, Review $review)
    {
        // validate an toàn
        $request->validate([
            'status' => 'required|in:0,1',
        ]);

        $review->status = $request->status;

        // chỉ set approved_at khi duyệt
        if ($request->status == 1) {
            $review->approved_at = now();
        } else {
            $review->approved_at = null;
        }

        $review->save();

        // cập nhật lại rating sản phẩm (chỉ tính review đã duyệt)
        $product = $review->product;

        if ($product) {
            $product->rating = round(
                $product->reviews()->where('status', 1)->avg('rating') ?? 0,
                2
            );
            $product->review_count = $product->reviews()->where('status', 1)->count();
            $product->save();
        }

        return back()->with('success', 'Cập nhật trạng thái đánh giá thành công');
    }

    /**
     * Xóa đánh giá
     */
    public function destroy(Review $review)
    {
        $review->delete();

        // cập nhật lại rating sản phẩm sau khi xóa
        $product = $review->product;
        if ($product) {
            $product->rating = round(
                $product->reviews()->where('status', 1)->avg('rating') ?? 0,
                2
            );
            $product->review_count = $product->reviews()->where('status', 1)->count();
            $product->save();
        }

        return back()->with('success', 'Đã xóa đánh giá');
    }
}
