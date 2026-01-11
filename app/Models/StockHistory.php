<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockHistory extends Model
{
    protected $table = 'stock_history';

    // Bảng CÓ created_at, KHÔNG có updated_at
    public $timestamps = true;
    const UPDATED_AT = null;

    protected $fillable = [
        'product_id',
        'reference_type',
        'reference_id',
        'quantity_change',
        'quantity_after',
        'batch_number',
        'expiry_date',
        'note',
        'created_by'
    ];

    protected $casts = [
        'quantity_change' => 'integer',
        'quantity_after'  => 'integer',
        'expiry_date'     => 'date',
    ];

    /* ================= RELATIONS ================= */

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
