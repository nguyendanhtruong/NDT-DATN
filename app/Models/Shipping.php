<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Order; // ✅ BẮT BUỘC

class Shipping extends Model
{
    protected $table = 'shippings';

    protected $fillable = [
        'order_id',
        'carrier',
        'tracking_code',
        'shipping_status',
        'shipped_at',
        'delivered_at',
    ];

    protected $casts = [
        'shipped_at'   => 'datetime',
        'delivered_at' => 'datetime',
    ];

    /* =====================
     | RELATIONSHIP
     ===================== */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    /* =====================
     | ACCESSOR
     ===================== */

    /**
     * Text trạng thái vận chuyển (tiếng Việt)
     */
    public function getStatusTextAttribute(): string
    {
        return match ($this->shipping_status) {
            'created'     => 'Đã tạo vận đơn',
            'picked'      => 'Đã lấy hàng',
            'in_transit'  => 'Đang vận chuyển',
            'delivered'   => 'Đã giao hàng',
            'failed'      => 'Giao thất bại',
            'returned'    => 'Hoàn hàng',
            default       => ucfirst($this->shipping_status),
        };
    }
}
