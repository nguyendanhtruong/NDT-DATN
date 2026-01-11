<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    // ❌ TẮT TIMESTAMPS vì bảng invoices KHÔNG có created_at, updated_at
    public $timestamps = false;

    protected $table = 'invoices';

    protected $fillable = [
        'invoice_code',
        'order_id',
        'invoice_date',

        'customer_name',
        'customer_phone',
        'customer_email',
        'customer_address',

        'subtotal',
        'discount_amount',
        'shipping_fee',
        'tax_amount',
        'total_amount',

        'payment_method',
        'note',
        'created_by',
    ];

    /* =======================
     | RELATIONSHIPS
     ======================= */

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function details()
    {
        return $this->hasMany(InvoiceDetail::class);
    }
}
