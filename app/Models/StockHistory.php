<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockHistory extends Model
{
    protected $table = 'stock_history';

    public $timestamps = false; // ✅ QUAN TRỌNG

    protected $fillable = [
        'product_id',
        'reference_type',
        'reference_id',
        'quantity_change',
        'quantity_after',
        'batch_number',
        'expiry_date',
        'note',
    ];

    protected $casts = [
        'quantity_change' => 'integer',
        'quantity_after'  => 'integer',
        'expiry_date'     => 'date',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
