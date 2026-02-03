<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    /**
     * =====================================================
     * HIỂN THỊ GIỎ HÀNG
     * GHI CHÚ:
     * - Lấy toàn bộ sản phẩm trong giỏ của người dùng hiện tại
     * - Tính tổng tiền dựa trên:
     *   price_at_cart * quantity
     * - price_at_cart là giá tại thời điểm thêm vào giỏ,
     *   không bị ảnh hưởng khi giá sản phẩm thay đổi sau này
     * =====================================================
     */
    public function index()
    {
        $carts = Cart::with('product')
            ->where('user_id', Auth::id())
            ->get();

        $total = $carts->sum(function ($item) {
            return $item->price_at_cart * $item->quantity;
        });

        return view('client.cart.index', compact('carts', 'total'));
    }

    /**
     * =====================================================
     * THÊM VÀO GIỎ HÀNG (CỘNG DỒN SỐ LƯỢNG)
     * GHI CHÚ THIẾT KẾ:
     * - Trang danh sách sản phẩm KHÔNG cho chọn số lượng
     *   → mặc định quantity = 1
     * - Trang chi tiết sản phẩm có thể truyền quantity
     * - Nếu sản phẩm đã tồn tại trong giỏ → cộng dồn số lượng
     * - Luôn kiểm tra tồn kho trước khi thêm
     * =====================================================
     */
    public function add(Request $request, $productId)
    {
        // Lấy sản phẩm đang hoạt động
        $product = Product::active()->findOrFail($productId);

        // Lấy số lượng từ form (mặc định = 1)
        // Phù hợp với thiết kế trang danh sách sản phẩm
        $qty = max(1, (int) $request->quantity);

        // Kiểm tra tồn kho trước khi thêm
        if ($qty > $product->stock) {
            return back()->with('error', 'Số lượng vượt quá tồn kho!');
        }

        // Giá tại thời điểm thêm vào giỏ
        // Ưu tiên giá khuyến mãi nếu có
        $price = $product->sale_price > 0
            ? $product->sale_price
            : $product->price;

        // Lấy hoặc tạo mới sản phẩm trong giỏ hàng
        $cartItem = Cart::firstOrCreate(
            [
                'user_id'    => Auth::id(),
                'product_id' => $productId,
            ],
            [
                'price_at_cart' => $price,
                'quantity'      => 0, // khởi tạo = 0 để cộng dồn
            ]
        );

        // Kiểm tra tổng số lượng sau khi cộng
        if ($cartItem->quantity + $qty > $product->stock) {
            return back()->with('error', 'Số lượng vượt quá tồn kho!');
        }

        // 👉 CỘNG DỒN SỐ LƯỢNG
        $cartItem->increment('quantity', $qty);

        return back()->with('success', 'Đã thêm vào giỏ hàng!');
    }

    /**
     * =====================================================
     * CẬP NHẬT SỐ LƯỢNG TRONG GIỎ
     * GHI CHÚ:
     * - Chỉ thao tác tại trang giỏ hàng
     * - Người dùng có thể tăng / giảm số lượng
     * - Bắt buộc kiểm tra tồn kho
     * =====================================================
     */
    public function update(Request $request, $cartId)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1'
        ]);

        $cartItem = Cart::with('product')
            ->where('id', $cartId)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        // Không cho vượt quá tồn kho
        if ($request->quantity > $cartItem->product->stock) {
            return back()->with('error', 'Số lượng vượt quá tồn kho!');
        }

        // Cập nhật số lượng mới
        $cartItem->update([
            'quantity' => $request->quantity
        ]);

        return redirect()
            ->route('cart.index')
            ->with('success', 'Cập nhật giỏ hàng thành công!');
    }

    /**
     * =====================================================
     * XOÁ 1 SẢN PHẨM KHỎI GIỎ
     * GHI CHÚ:
     * - Chỉ xoá sản phẩm thuộc giỏ hàng của user hiện tại
     =====================================================
     */
    public function remove($cartId)
    {
        Cart::where('id', $cartId)
            ->where('user_id', Auth::id())
            ->delete();

        return back()->with('success', 'Đã xoá sản phẩm khỏi giỏ!');
    }

    /**
     * =====================================================
     * XOÁ TOÀN BỘ GIỎ HÀNG
     * GHI CHÚ:
     * - Sử dụng khi người dùng muốn làm trống giỏ
     =====================================================
     */
    public function clear()
    {
        Cart::where('user_id', Auth::id())->delete();

        return back()->with('success', 'Đã xoá toàn bộ giỏ hàng!');
    }
}
