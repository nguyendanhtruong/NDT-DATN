<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;
use Carbon\Carbon;

class StockHistory extends Model
{
    protected $table = 'stock_history';

    /**
     * Có created_at, không có updated_at
     */
    public $timestamps = true;
    const UPDATED_AT = null;

    /* ======================
     | CONSTANTS (CHUẨN HÓA)
     ====================== */
    public const TYPE_IMPORT     = 'import';
    public const TYPE_SALE       = 'sale';
    public const TYPE_RETURN     = 'return';
    public const TYPE_ADJUSTMENT = 'adjustment';

    /* ======================
     | MASS ASSIGNMENT
     ====================== */
    protected $fillable = [
        'product_id',
        'reference_type',   // import | sale | return | adjustment
        'reference_id',     // phiếu nhập / đơn hàng
        'quantity_change',  // + / -
        'quantity_after',   // tồn sau
        'batch_number',
        'expiry_date',
        'note',
        'created_by',
        'created_at',       // 👈 cho phép ghi giờ cụ thể
    ];

    /* ======================
     | CASTS
     ====================== */
    protected $casts = [
    'quantity_change' => 'integer',
    'quantity_after'  => 'integer',
    'expiry_date'     => 'datetime', // ✅ SỬA DÒNG NÀY
    'created_at'      => 'datetime',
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
     | ACCESSORS
     ====================== */

    /**
     * Kiểm tra hết hạn
     */
    public function getIsExpiredAttribute(): bool
    {
        return $this->expiry_date
            ? $this->expiry_date->isPast()
            : false;
    }

    /**
     * Text loại nghiệp vụ
     */
    public function getReferenceTypeTextAttribute(): string
    {
        return match ($this->reference_type) {
            self::TYPE_IMPORT     => 'Nhập kho',
            self::TYPE_SALE       => 'Bán hàng',
            self::TYPE_RETURN     => 'Hoàn hàng',
            self::TYPE_ADJUSTMENT => 'Điều chỉnh',
            default               => 'Khác',
        };
    }

    /* ======================
     | SCOPES (RẤT QUAN TRỌNG)
     ====================== */

    /**
     * Lọc theo ngày (YYYY-MM-DD)
     */
    public function scopeOnDate(Builder $query, string|Carbon $date): Builder
    {
        return $query->whereDate('created_at', $date);
    }

    /**
     * Lọc theo khoảng ngày
     */
    public function scopeBetweenDates(
        Builder $query,
        string|Carbon $from,
        string|Carbon $to
    ): Builder {
        return $query->whereBetween('created_at', [
            Carbon::parse($from)->startOfDay(),
            Carbon::parse($to)->endOfDay(),
        ]);
    }

    /**
     * Lọc theo loại nghiệp vụ
     */
    public function scopeType(Builder $query, string $type): Builder
    {
        return $query->where('reference_type', $type);
    }

    /**
     * Tổng hợp theo ngày
     */
    public function scopeDailySummary(Builder $query): Builder
    {
        return $query->selectRaw('
            DATE(created_at) as date,
            reference_type,
            SUM(quantity_change) as total_quantity
        ')
        ->groupBy('date', 'reference_type')
        ->orderBy('date');
    }

    /**
     * Tổng hợp theo giờ (trong ngày)
     */
    public function scopeHourlySummary(Builder $query): Builder
    {
        return $query->selectRaw('
            HOUR(created_at) as hour,
            reference_type,
            SUM(quantity_change) as total_quantity
        ')
        ->groupBy('hour', 'reference_type')
        ->orderBy('hour');
    }
}
