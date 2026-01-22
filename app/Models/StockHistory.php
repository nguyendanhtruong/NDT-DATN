<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockHistory extends Model
{
    protected $table = 'stock_history';

    /**
     * Bảng có created_at, không có updated_at
     */
    public $timestamps = true;
    const UPDATED_AT = null;

    /**
     * Các cột cho phép insert
     */
    protected $fillable = [
        'product_id',
        'reference_type',   // import | sale | return | adjustment
        'reference_id',     // id phiếu nhập / đơn hàng
        'quantity_change',  // + hoặc -
        'quantity_after',   // tồn kho sau thay đổi
        'batch_number',     // số lô
        'expiry_date',      // HẠN SỬ DỤNG
        'note',
        'created_by',
    ];

    /**
     * Ép kiểu dữ liệu
     */
    protected $casts = [
        'quantity_change' => 'integer',
        'quantity_after'  => 'integer',
        'expiry_date'     => 'date', // rất quan trọng cho mỹ phẩm
    ];

    /* ======================
     | RELATIONSHIPS
     ====================== */

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /* ======================
     | ACCESSORS (TIỆN DÙNG)
     ====================== */

    /**
     * Kiểm tra lô hàng đã hết hạn chưa
     */
    public function getIsExpiredAttribute(): bool
    {
        if (!$this->expiry_date) {
            return false;
        }

        return $this->expiry_date->isPast();
    }

    /**
     * Text loại nghiệp vụ
     */
    public function getReferenceTypeTextAttribute(): string
    {
        return match ($this->reference_type) {
            'import'     => 'Nhập kho',
            'sale'       => 'Bán hàng',
            'return'     => 'Hoàn trả',
            'adjustment' => 'Điều chỉnh',
            default      => $this->reference_type,
        };
    }
}
