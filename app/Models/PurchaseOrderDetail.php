<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseOrderDetail extends Model
{
    protected $fillable = [
        'purchase_order_id',
        'product_id',
        'quantity',
        'unit_price',
        'subtotal',
        'batch_number',
        'manufacturing_date',
        'expiry_date',
        'origin',
        'note'
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
