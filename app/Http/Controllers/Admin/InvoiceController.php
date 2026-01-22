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
    /**
     * ===============================
     * DANH SÁCH HÓA ĐƠN
     * ===============================
     */
    public function index()
    {
        $invoices = Invoice::with('order')
            ->latest()
            ->paginate(20);

        return view('admin.invoices.index', compact('invoices'));
    }

    /**
     * ===============================
     * CHI TIẾT HÓA ĐƠN
     * ===============================
     */
    public function show(Invoice $invoice)
    {
        $invoice->load(['details', 'order']);
        return view('admin.invoices.show', compact('invoice'));
    }

    /**
     * ==================================================
     * TẠO HÓA ĐƠN TỪ ĐƠN HÀNG (CHUẨN – KHÔNG LỖI)
     * ==================================================
     */
    public function createFromOrder(Order $order)
    {
        // ❌ CHỈ TẠO KHI ĐÃ GIAO HÀNG
        if ($order->status !== 'delivered') {
            return back()->with(
                'error',
                'Chỉ có thể tạo hóa đơn khi đơn hàng đã giao'
            );
        }

        DB::beginTransaction();

        try {
            /**
             * 🔒 LOCK ĐƠN HÀNG (CHỐNG TẠO TRÙNG)
             */
            $order = Order::where('id', $order->id)
                ->lockForUpdate()
                ->first();

            // ❌ ĐƠN ĐÃ CÓ HÓA ĐƠN
            if ($order->invoice_id) {
                DB::rollBack();
                return back()->with(
                    'error',
                    'Đơn hàng này đã có hóa đơn'
                );
            }

            // LOAD CHI TIẾT
            $order->load('details');

            // 💰 TÍNH TẠM TÍNH
            $subtotal = $order->details->sum('subtotal');

            /**
             * ✅ TẠO HÓA ĐƠN
             */
            $invoice = Invoice::create([
                'invoice_code'     => 'HD' . now()->format('YmdHis'),
                'order_id'         => $order->id,
                'invoice_date'     => now(),

                'customer_name'    => $order->customer_name,
                'customer_phone'   => $order->customer_phone,
                'customer_email'   => $order->customer_email,
                'customer_address' => $order->customer_address,

                'subtotal'         => $subtotal,
                'shipping_fee'     => $order->shipping_fee,
                'discount_amount'  => $order->discount_amount,
                'tax_amount'       => 0,
                'total_amount'     => $order->total_amount,

                'payment_method'   => $order->payment_method,
                'created_by'       => Auth::id(),
            ]);

            /**
             * ✅ CHI TIẾT HÓA ĐƠN
             */
            foreach ($order->details as $item) {
                InvoiceDetail::create([
                    'invoice_id'    => $invoice->id,
                    'product_id'    => $item->product_id,
                    'product_name'  => $item->product_name,
                    'product_image' => $item->product_image,
                    'quantity'      => $item->quantity,
                    'unit_price'    => $item->price,
                    'subtotal'      => $item->subtotal,
                ]);
            }

            /**
             * 🔗 CẬP NHẬT ĐƠN HÀNG
             */
            $order->update([
                'invoice_id'     => $invoice->id,
                'payment_status' => 'paid',
            ]);

            DB::commit();

            return redirect()
                ->route('admin.invoices.show', $invoice->id)
                ->with('success', 'Đã tạo hóa đơn thành công');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with(
                'error',
                'Không thể tạo hóa đơn. Vui lòng thử lại!'
            );
        }
    }
}
