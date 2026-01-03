<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{
    PurchaseOrder,
    PurchaseOrderDetail,
    Supplier,
    Product,
    StockHistory
};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class PurchaseOrderController extends Controller
{
    public function index()
    {
        $orders = PurchaseOrder::with('supplier')
            ->latest()->paginate(10);

        return view('admin.purchase_orders.index', compact('orders'));
    }

    public function create()
    {
        return view('admin.purchase_orders.create', [
            'suppliers' => Supplier::all(),
            'products'  => Product::all()
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'supplier_id' => 'required',
            'import_date' => 'required|date',
            'products.*'  => 'required',
            'quantities.*'=> 'required|integer|min:1',
            'prices.*'    => 'required|numeric|min:0'
        ]);

        DB::beginTransaction();
        try {
            $code = 'PN' . now()->format('YmdHis');

            $order = PurchaseOrder::create([
                'purchase_code' => $code,
                'supplier_id'   => $request->supplier_id,
                'import_date'   => $request->import_date,
                'note'          => $request->note,
                'created_by'    => Auth::id(),
                'total_amount'  => 0
            ]);

            $total = 0;

            foreach ($request->products as $i => $productId) {
                $qty   = $request->quantities[$i];
                $price = $request->prices[$i];
                $sub   = $qty * $price;

                PurchaseOrderDetail::create([
                    'purchase_order_id' => $order->id,
                    'product_id'        => $productId,
                    'quantity'          => $qty,
                    'unit_price'        => $price,
                    'subtotal'          => $sub
                ]);

                $product = Product::find($productId);
                $product->increment('stock', $qty);

                StockHistory::create([
                    'product_id'      => $productId,
                    'reference_type'  => 'import',
                    'reference_id'    => $order->id,
                    'quantity_change' => $qty,
                    'quantity_after'  => $product->stock,
                    'note'            => "Nhập kho {$code}"
                ]);

                $total += $sub;
            }

            $order->update(['total_amount' => $total]);

            DB::commit();

            return redirect()->route('admin.purchase-orders.index')
                ->with('success','Nhập hàng thành công');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error',$e->getMessage());
        }
    }

    public function show(PurchaseOrder $purchaseOrder)
    {
        $purchaseOrder->load('details.product','supplier');
        return view('admin.purchase_orders.show', compact('purchaseOrder'));
    }
}
