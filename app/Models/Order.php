<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Order extends Model
{
    protected $table = 'orders';

    protected $fillable = [
        'order_code',
        'user_id',
        'customer_name',
        'customer_email',
        'customer_phone',
        'customer_address',
        'total_amount',
        'shipping_fee',
        'discount_amount',
        'status',
        'payment_method',
        'payment_status',
        'note',
    ];

    /**
     * Ép kiểu dữ liệu
     */
    protected $casts = [
        'total_amount'    => 'decimal:2',
        'shipping_fee'    => 'decimal:2',
        'discount_amount' => 'decimal:2',
    ];

    /* ======================
     | RELATIONSHIPS
     ====================== */

    /**
     * Một đơn hàng có nhiều chi tiết đơn hàng
     */
    public function details(): HasMany
    {
        return $this->hasMany(OrderDetail::class, 'order_id', 'id');
    }

    /**
     * Người đặt hàng
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /* ======================
     | ACCESSORS (OPTIONAL BUT GOOD)
     ====================== */

    /**
     * Tổng tiền hàng (chưa ship, chưa giảm)
     */
    public function getSubtotalAttribute(): float
    {
        return (float) ($this->total_amount - $this->shipping_fee + $this->discount_amount);
    }

    /**
     * Text trạng thái đơn hàng (tiếng Việt)
     */
    public function getStatusTextAttribute(): string
    {
        return match ($this->status) {
            'pending'   => 'Chờ xác nhận',
            'confirmed' => 'Đã xác nhận',
            'shipping'  => 'Đang giao',
            'delivered' => 'Đã giao',
            'cancelled' => 'Đã huỷ',
            'returned'  => 'Hoàn hàng',
            default     => ucfirst($this->status),
        };
    }
}
