<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseOrder extends Model
{
    protected $table = 'purchase_orders';

    /* =========================
     | FILLABLE
     ========================= */
    protected $fillable = [
        'purchase_code',
        'supplier_id',
        'invoice_number',
        'invoice_image',
        'total_amount',
        'import_date',
        'note',
        'created_by',
        'status'
    ];

    /* =========================
     | CASTS
     ========================= */
    protected $casts = [
        'total_amount' => 'float',
        'import_date'  => 'date',
    ];

    /* =========================
     | CONSTANT STATUS
     ========================= */
    public const STATUS_DRAFT     = 'draft';      // Nháp
    public const STATUS_IMPORTED  = 'imported';   // Đã nhập kho
    public const STATUS_CANCELLED = 'cancelled';  // Đã huỷ

    /* =========================
     | RELATIONSHIPS
     ========================= */

    // Nhà cung cấp
    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    // Chi tiết phiếu nhập
    public function details()
    {
        return $this->hasMany(PurchaseOrderDetail::class);
    }

    // Người tạo
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /* =========================
     | ACCESSORS
     ========================= */

    /**
     * Nhãn trạng thái (tiếng Việt)
     */
    public function getStatusLabelAttribute()
    {
        return match ($this->status) {
            self::STATUS_DRAFT     => 'Nháp',
            self::STATUS_IMPORTED  => 'Đã nhập kho',
            self::STATUS_CANCELLED => 'Đã huỷ',
            default               => 'Không xác định',
        };
    }

    /**
     * Màu trạng thái (dùng cho badge)
     */
    public function getStatusColorAttribute()
    {
        return match ($this->status) {
            self::STATUS_DRAFT     => 'gray',
            self::STATUS_IMPORTED  => 'green',
            self::STATUS_CANCELLED => 'red',
            default               => 'gray',
        };
    }

    /**
     * URL ảnh hoá đơn
     */
    public function getInvoiceImageUrlAttribute()
    {
        if (!$this->invoice_image) {
            return null;
        }

        return asset('uploads/purchase_invoices/' . $this->invoice_image);
    }

    /* =========================
     | SCOPES
     ========================= */

    // Phiếu đã nhập kho
    public function scopeImported($query)
    {
        return $query->where('status', self::STATUS_IMPORTED);
    }

    // Phiếu nháp
    public function scopeDraft($query)
    {
        return $query->where('status', self::STATUS_DRAFT);
    }

    // Phiếu bị huỷ
    public function scopeCancelled($query)
    {
        return $query->where('status', self::STATUS_CANCELLED);
    }
}
