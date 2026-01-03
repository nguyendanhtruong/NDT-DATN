<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvoiceDetail extends Model
{
    protected $fillable = [
        'invoice_id','product_id','product_name',
        'product_sku','product_image',
        'quantity','unit_price','subtotal','note'
    ];

    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }
}
