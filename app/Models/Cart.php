<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class Cart extends Model
{
    protected $table = 'carts';

    protected $fillable = [
        'user_id',
        'session_id',
        'product_id',
        'quantity',
        'price_at_cart',
    ];

    protected $casts = [
        'quantity'      => 'integer',
        'price_at_cart' => 'decimal:2',
        'user_id'       => 'integer',
        'product_id'    => 'integer',
    ];

    /* ======================
     | RELATIONSHIPS
     ====================== */

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class)->withDefault();
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class)->withDefault();
    }

    /* ======================
     | ACCESSORS
     ====================== */

    // Subtotal của 1 item trong giỏ
    public function getSubtotalAttribute(): float
    {
        return (float) ($this->quantity * $this->price_at_cart);
    }

    /* ======================
     | SCOPES
     ====================== */

    // Lấy giỏ hàng hiện tại (login hoặc guest)
    public function scopeForCurrentUser($query)
    {
        if (Auth::check()) {
            return $query->where('user_id', Auth::id());
        }

        return $query->where('session_id', session()->getId());
    }

    /* ======================
     | STATIC METHODS
     ====================== */

    // Tổng tiền giỏ hàng hiện tại (CÁCH CHUẨN – NÊN DÙNG)
    public static function getCurrentTotal(): float
    {
        return (float) static::forCurrentUser()
            ->sum(DB::raw('quantity * price_at_cart'));
    }

    /**
     * Tạo cart item mới từ product
     * → đặt giá tại thời điểm thêm vào giỏ
     */
    public static function createFromProduct(int $productId, int $quantity = 1): self
    {
        $product = Product::findOrFail($productId);

        return static::create([
            'user_id'       => Auth::id(),
            'session_id'    => Auth::check() ? null : session()->getId(),
            'product_id'    => $product->id,
            'quantity'      => $quantity,
            'price_at_cart' => $product->sale_price ?? $product->price,
        ]);
    }
}
