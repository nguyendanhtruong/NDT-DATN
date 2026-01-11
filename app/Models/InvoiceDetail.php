<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvoiceDetail extends Model
{
    // ❌ TẮT TIMESTAMPS vì bảng không có created_at, updated_at
    public $timestamps = false;

    protected $table = 'invoice_details';

    protected $fillable = [
        'invoice_id',
        'product_id',
        'product_name',
        'product_sku',
        'product_image',
        'quantity',
        'unit_price',
        'subtotal',
        'note',
    ];

    /* =======================
     | RELATIONSHIPS
     ======================= */

    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }
}
