<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseOrderDetail extends Model
{
    protected $table = 'purchase_order_details';

    /* =========================
     | FILLABLE
     ========================= */
    protected $fillable = [
        'purchase_order_id',
        'product_id',
        'quantity',
        'unit_price',
        'subtotal',
        'batch_number',   // Số lô
        'expiry_date',    // Hạn sử dụng
    ];

    /* =========================
     | CASTS
     ========================= */
    protected $casts = [
        'quantity'    => 'integer',
        'unit_price'  => 'float',
        'subtotal'    => 'float',
        'expiry_date' => 'date',
    ];

    /* =========================
     | RELATIONSHIPS
     ========================= */

    // Sản phẩm
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    // Phiếu nhập
    public function purchaseOrder()
    {
        return $this->belongsTo(PurchaseOrder::class);
    }

    /* =========================
     | ACCESSORS
     ========================= */

    /**
     * Còn hạn hay không
     */
    public function getIsExpiredAttribute()
    {
        if (!$this->expiry_date) {
            return false;
        }

        return now()->gt($this->expiry_date);
    }

    /**
     * Số ngày còn lại trước khi hết hạn
     */
    public function getDaysToExpireAttribute()
    {
        if (!$this->expiry_date) {
            return null;
        }

        return now()->diffInDays($this->expiry_date, false);
    }

    /**
     * Nhãn hạn sử dụng (hiển thị)
     */
    public function getExpiryLabelAttribute()
    {
        if (!$this->expiry_date) {
            return 'Không áp dụng';
        }

        $days = $this->days_to_expire;

        if ($days < 0) {
            return 'Đã hết hạn';
        }

        if ($days <= 30) {
            return 'Sắp hết hạn';
        }

        return 'Còn hạn';
    }
}
