<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\Auth;
use App\Models\StockHistory;
use App\Models\Shipping;
use App\Models\Invoice;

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
        'invoice_id',
    ];

    /* ======================
     | CASTS
     ====================== */
    protected $casts = [
        'total_amount'    => 'decimal:2',
        'shipping_fee'    => 'decimal:2',
        'discount_amount' => 'decimal:2',
    ];

    /* ======================
     | RELATIONSHIPS
     ====================== */

    /** Chi tiết đơn hàng */
    public function details(): HasMany
    {
        return $this->hasMany(OrderDetail::class);
    }

    /** Người đặt hàng */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** Vận đơn */
    public function shipping(): HasOne
    {
        return $this->hasOne(Shipping::class, 'order_id');
    }

    /** Hóa đơn */
    public function invoice(): HasOne
    {
        return $this->hasOne(Invoice::class, 'order_id');
    }

    /* ======================
     | ACCESSORS
     ====================== */

    /** Tạm tính */
    public function getSubtotalAttribute(): float
    {
        return max(
            0,
            (float) (
                $this->total_amount
                - $this->shipping_fee
                + $this->discount_amount
            )
        );
    }

    /** Text trạng thái đơn */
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

    /** Text trạng thái vận chuyển */
    public function getShippingStatusTextAttribute(): string
    {
        if (!$this->shipping) {
            return 'Chưa tạo vận đơn';
        }

        return match ($this->shipping->shipping_status) {
            'created'    => 'Đã tạo vận đơn',
            'picked'     => 'Đã lấy hàng',
            'in_transit' => 'Đang giao',
            'delivered'  => 'Giao thành công',
            'failed'     => 'Giao thất bại',
            'returned'   => 'Hoàn hàng',
            default      => ucfirst($this->shipping->shipping_status),
        };
    }

    /* ======================
     | BUSINESS HELPERS
     ====================== */

    public function canCreateShipping(): bool
    {
        return !$this->shipping && $this->status === 'confirmed';
    }

    public function isDelivered(): bool
    {
        return $this->status === 'delivered';
    }

    public function isShipping(): bool
    {
        return $this->status === 'shipping';
    }

    public function canCreateInvoice(): bool
    {
        return $this->isDelivered() && !$this->invoice;
    }

    /* ======================
     | CORE BUSINESS LOGIC
     ====================== */

    /**
     * ✅ Ghi nghiệp vụ bán hàng (SALE)
     * - Chỉ ghi khi đơn đã DELIVERED
     * - Chỉ ghi 1 lần duy nhất
     * - Không trừ kho
     */
    public function recordSaleIfNeeded(): void
    {
        $this->loadMissing('details.product');

        foreach ($this->details as $detail) {

            if (!$detail->product) continue;

            $exists = StockHistory::where('reference_type', StockHistory::TYPE_SALE)
                ->where('reference_id', $this->id)
                ->where('product_id', $detail->product_id)
                ->exists();

            if ($exists) continue;

            StockHistory::create([
                'product_id'      => $detail->product_id,
                'reference_type'  => StockHistory::TYPE_SALE,
                'reference_id'    => $this->id,
                'quantity_change' => -$detail->quantity,
                'quantity_after'  => $detail->product->stock, // đã trừ khi đặt
                'note'            => 'Bán hàng - Đơn ' . $this->order_code,
                'created_by'      => Auth::id(), // admin hoặc user
                'created_at'      => now(),
            ]);
        }
    }
}
