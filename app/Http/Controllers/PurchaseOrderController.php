<?php

namespace App\Http\Controllers;

use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderDetail;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\StockHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class PurchaseOrderController extends Controller
{
    /* ==========================
       DANH SÁCH PHIẾU NHẬP
    ========================== */
    public function index()
    {
        $purchaseOrders = PurchaseOrder::with('supplier')
            ->latest()
            ->paginate(10);

        return view('admin.purchase_orders.index', compact('purchaseOrders'));
    }

    /* ==========================
       FORM TẠO PHIẾU NHẬP
    ========================== */
    public function create()
    {
        return view('admin.purchase_orders.create', [
            'suppliers' => Supplier::where('status', 1)->get(),
            'products'  => Product::orderBy('name')->get(),
        ]);
    }

    /* ==========================
       LƯU PHIẾU NHẬP + NHẬP KHO
    ========================== */
    public function store(Request $request)
    {
        /* ================= VALIDATION ================= */
        $request->validate(
            [
                'supplier_id' => 'nullable|exists:suppliers,id',
                'import_date' => 'required|date',

                'products' => 'required|array|min:1',
                'products.*.product_id' => 'required|exists:products,id',
                'products.*.quantity'   => 'required|integer|min:1',
                'products.*.unit_price' => 'required|numeric|min:0',

                // 🔥 MỸ PHẨM BẮT BUỘC CÓ NSX + HSD
                'products.*.manufacturing_date' => 'required|date',
                'products.*.expiry_date'        => 'required|date',
            ],
            [
                'import_date.required' => 'Vui lòng chọn ngày nhập',

                'products.required' => 'Phiếu nhập phải có ít nhất 1 sản phẩm',

                'products.*.product_id.required' => 'Thiếu sản phẩm',
                'products.*.quantity.required'   => 'Vui lòng nhập số lượng',
                'products.*.quantity.min'        => 'Số lượng phải ≥ 1',
                'products.*.unit_price.required' => 'Vui lòng nhập giá nhập',

                'products.*.manufacturing_date.required'
                    => 'Mỹ phẩm bắt buộc có ngày sản xuất',

                'products.*.expiry_date.required'
                    => 'Mỹ phẩm bắt buộc có hạn sử dụng',
            ]
        );

        DB::beginTransaction();

        try {
            /* ===== SINH MÃ PHIẾU ===== */
            $lastId = PurchaseOrder::lockForUpdate()->max('id') ?? 0;
            $purchaseCode = 'PN' . str_pad($lastId + 1, 5, '0', STR_PAD_LEFT);

            $purchaseOrder = PurchaseOrder::create([
                'purchase_code' => $purchaseCode,
                'supplier_id'   => $request->supplier_id,
                'import_date'   => $request->import_date,
                'total_amount'  => 0,
                'created_by'    => Auth::id(),
                'status'        => 'imported',
            ]);

            $totalAmount = 0;

            foreach ($request->products as $item) {

                /* ===== CHECK NSX < HSD ===== */
                if (strtotime($item['expiry_date']) <= strtotime($item['manufacturing_date'])) {
                    throw new \Exception(
                        'Hạn sử dụng phải lớn hơn ngày sản xuất'
                    );
                }

                $subtotal = $item['quantity'] * $item['unit_price'];
                $totalAmount += $subtotal;

                /* ===== CHI TIẾT NHẬP ===== */
                PurchaseOrderDetail::create([
                    'purchase_order_id' => $purchaseOrder->id,
                    'product_id'        => $item['product_id'],
                    'quantity'          => $item['quantity'],
                    'unit_price'        => $item['unit_price'],
                    'subtotal'          => $subtotal,
                    'batch_number'      => $item['batch_number'] ?? null,
                    'manufacturing_date'=> $item['manufacturing_date'],
                    'expiry_date'       => $item['expiry_date'],
                    'origin'            => $item['origin'] ?? null,
                    'note'              => $item['note'] ?? null,
                ]);

                /* ===== CỘNG KHO ===== */
                $product = Product::findOrFail($item['product_id']);
                $product->increment('stock', $item['quantity']);

                /* ===== LỊCH SỬ KHO ===== */
                StockHistory::create([
                    'product_id'      => $product->id,
                    'reference_type'  => 'import',
                    'reference_id'    => $purchaseOrder->id,
                    'quantity_change' => $item['quantity'],
                    'quantity_after'  => $product->stock,
                    'batch_number'    => $item['batch_number'] ?? null,
                    'expiry_date'     => $item['expiry_date'],
                    'note'            => 'Nhập kho - ' . $purchaseCode,
                    'created_by'      => Auth::id(),
                ]);
            }

            $purchaseOrder->update([
                'total_amount' => $totalAmount,
            ]);

            DB::commit();

            return redirect()
                ->route('admin.purchase-orders.index')
                ->with('success', '✅ Nhập kho thành công');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors($e->getMessage());
        }
    }

    /* ==========================
       CHI TIẾT PHIẾU NHẬP
    ========================== */
    public function show(PurchaseOrder $purchaseOrder)
    {
        $purchaseOrder->load('details.product','supplier');

        return view('admin.purchase_orders.show', compact('purchaseOrder'));
    }
}
