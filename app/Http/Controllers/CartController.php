<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
    {
        $carts = Cart::with('product')
            ->where('user_id', Auth::id())
            ->get();

        $total = $carts->sum(fn($item) => $item->price_at_cart * $item->quantity);

        return view('client.cart.index', compact('carts', 'total'));
    }

    public function add($productId)
    {
        $product = Product::where('id', $productId)
            ->where('status', 1)
            ->firstOrFail();

        // kiểm tra tồn kho
        if ($product->stock < 1) {
            return back()->with('error', 'Sản phẩm đã hết hàng!');
        }

        $price = $product->sale_price ?? $product->price;

        $cartItem = Cart::firstOrCreate(
            [
                'user_id'    => Auth::id(),
                'product_id' => $productId
            ],
            [
                'price_at_cart' => $price,
                'quantity'      => 0
            ]
        );

        // không vượt quá kho
        if ($cartItem->quantity + 1 > $product->stock) {
            return back()->with(
                'error',
                'Số lượng vượt quá tồn kho!'
            );
        }

        $cartItem->increment('quantity');

        return back()->with('success', 'Đã thêm vào giỏ hàng!');
    }

    public function update(Request $request, $cartId)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1'
        ]);

        $cartItem = Cart::with('product')
            ->where('id', $cartId)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        // kiểm tra tồn kho
        if ($request->quantity > $cartItem->product->stock) {
            return back()->with(
                'error',
                'Số lượng vượt quá tồn kho!'
            );
        }

        $cartItem->update([
            'quantity' => $request->quantity
        ]);

        return back()->with('success', 'Cập nhật giỏ hàng thành công!');
    }

    public function remove($cartId)
    {
        Cart::where('id', $cartId)
            ->where('user_id', Auth::id())
            ->delete();

        return back()->with('success', 'Đã xóa sản phẩm khỏi giỏ!');
    }

    public function clear()
    {
        Cart::where('user_id', Auth::id())->delete();

        return back()->with('success', 'Đã xóa toàn bộ giỏ hàng!');
    }
}
