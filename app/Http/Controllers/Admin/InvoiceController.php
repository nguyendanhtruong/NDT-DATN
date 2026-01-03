<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Invoice;
use App\Models\InvoiceDetail;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class InvoiceController extends Controller
{
    public function index()
    {
        $invoices = Invoice::latest()->paginate(20);
        return view('admin.invoices.index', compact('invoices'));
    }

    public function show(Invoice $invoice)
    {
        $invoice->load('details','order');
        return view('admin.invoices.show', compact('invoice'));
    }

    /**
     * TẠO HÓA ĐƠN TỪ ĐƠN HÀNG
     */
    public function createFromOrder(Order $order)
    {
        if ($order->invoice_id) {
            return back()->with('error','Đơn hàng đã có hóa đơn');
        }

        DB::transaction(function () use ($order) {

            $invoice = Invoice::create([
                'invoice_code'     => 'HD'.now()->format('YmdHis'),
                'order_id'         => $order->id,
                'invoice_date'     => now(),
                'customer_name'    => $order->customer_name,
                'customer_phone'   => $order->customer_phone,
                'customer_email'   => $order->customer_email,
                'customer_address' => $order->customer_address,
                'subtotal'         => $order->total_amount - $order->shipping_fee,
                'shipping_fee'     => $order->shipping_fee,
                'discount_amount'  => $order->discount_amount,
                'tax_amount'       => 0,
                'total_amount'     => $order->total_amount,
                'payment_method'   => $order->payment_method,
                'created_by'       => Auth::id(),
            ]);

            foreach ($order->details as $item) {
                InvoiceDetail::create([
                    'invoice_id'   => $invoice->id,
                    'product_id'   => $item->product_id,
                    'product_name' => $item->product_name,
                    'product_image'=> $item->product_image,
                    'quantity'     => $item->quantity,
                    'unit_price'   => $item->price,
                    'subtotal'     => $item->subtotal,
                ]);
            }

            $order->update([
                'invoice_id' => $invoice->id,
                'payment_status' => 'paid'
            ]);
        });

        return back()->with('success','Đã tạo hóa đơn thành công');
    }
}
