<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderDetail;
use App\Models\Supplier;
use App\Models\Product;
use App\Models\StockHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PurchaseOrderController extends Controller
{
    /* =========================
        DANH SÁCH PHIẾU NHẬP
    ========================= */
    public function index()
    {
        $purchaseOrders = PurchaseOrder::with('supplier', 'creator')
            ->orderByDesc('id')
            ->paginate(20);

        return view('admin.purchase_orders.index', compact('purchaseOrders'));
    }

    /* =========================
        FORM TẠO PHIẾU NHẬP
    ========================= */
    public function create()
    {
        $suppliers = Supplier::where('status', 1)->get();
        $products  = Product::where('status', 1)->get();

        return view(
            'admin.purchase_orders.create',
            compact('suppliers', 'products')
        );
    }

    /* =========================
        LƯU PHIẾU NHẬP
    ========================= */
    public function store(Request $request)
    {
        $request->validate([
            'purchase_code' => 'required|unique:purchase_orders,purchase_code',
            'supplier_id'   => 'nullable|exists:suppliers,id',
            'import_date'   => 'required|date',
            'products'      => 'required|array|min:1',

            'products.*.product_id'  => 'required|exists:products,id',
            'products.*.quantity'    => 'required|integer|min:1',
            'products.*.unit_price'  => 'required|numeric|min:0',
            'products.*.expiry_date' => 'nullable|date|after:import_date',
            'products.*.batch_number'=> 'nullable|string|max:50',
        ]);

        DB::transaction(function () use ($request) {

            // 1️⃣ Tạo phiếu nhập
            $purchaseOrder = PurchaseOrder::create([
                'purchase_code' => $request->purchase_code,
                'supplier_id'   => $request->supplier_id,
                'import_date'   => $request->import_date,
                'note'          => $request->note,
                'status'        => 'draft',
                'total_amount'  => 0,
                'created_by'    => Auth::id(),
            ]);

            // 2️⃣ Chi tiết phiếu nhập
            $totalAmount = 0;

            foreach ($request->products as $item) {

                $subtotal = $item['quantity'] * $item['unit_price'];

                PurchaseOrderDetail::create([
                    'purchase_order_id' => $purchaseOrder->id,
                    'product_id'        => $item['product_id'],
                    'quantity'          => $item['quantity'],
                    'unit_price'        => $item['unit_price'],
                    'subtotal'          => $subtotal,
                    'batch_number'      => $item['batch_number'] ?? null,
                    'expiry_date'       => $item['expiry_date'] ?? null,
                    'origin'            => $item['origin'] ?? null,
                    'note'              => $item['note'] ?? null,
                ]);

                $totalAmount += $subtotal;
            }

            // 3️⃣ Cập nhật tổng tiền
            $purchaseOrder->update([
                'total_amount' => $totalAmount
            ]);
        });

        return redirect()
            ->route('admin.purchase-orders.index')
            ->with('success', '✅ Tạo phiếu nhập thành công');
    }

    /* =========================
        CHI TIẾT PHIẾU NHẬP
    ========================= */
    public function show(PurchaseOrder $purchaseOrder)
    {
        $purchaseOrder->load([
            'supplier',
            'creator',
            'details.product'
        ]);

        return view(
            'admin.purchase_orders.show',
            compact('purchaseOrder')
        );
    }

    /* =========================
        FORM SỬA PHIẾU NHẬP
    ========================= */
    public function edit(PurchaseOrder $purchaseOrder)
    {
        if ($purchaseOrder->status === 'imported') {
            return redirect()
                ->route('admin.purchase-orders.show', $purchaseOrder)
                ->with('error', 'Phiếu đã nhập kho, không thể chỉnh sửa');
        }

        $suppliers = Supplier::where('status', 1)->get();
        $products  = Product::where('status', 1)->get();

        $purchaseOrder->load('details');

        return view(
            'admin.purchase_orders.edit',
            compact('purchaseOrder', 'suppliers', 'products')
        );
    }

    /* =========================
        CẬP NHẬT PHIẾU NHẬP
    ========================= */
    public function update(Request $request, PurchaseOrder $purchaseOrder)
    {
        $request->validate([
            'import_date' => 'required|date',
            'status'      => 'required|in:draft,imported,cancelled',
        ]);

        DB::transaction(function () use ($request, $purchaseOrder) {

            $oldStatus = $purchaseOrder->status;

            // 1️⃣ Cập nhật phiếu
            $purchaseOrder->update([
                'supplier_id' => $request->supplier_id,
                'import_date' => $request->import_date,
                'note'        => $request->note,
                'status'      => $request->status,
            ]);

            // 2️⃣ CHỈ NHẬP KHO 1 LẦN DUY NHẤT
            if ($oldStatus !== 'imported' && $request->status === 'imported') {

                foreach ($purchaseOrder->details as $detail) {

                    $product = $detail->product;

                    // 🔺 Cộng tồn kho
                    $product->increment('stock', $detail->quantity);

                    // 🧾 Ghi lịch sử kho (CÓ HẠN SỬ DỤNG)
                    StockHistory::create([
                        'product_id'      => $product->id,
                        'reference_type'  => 'import',
                        'reference_id'    => $purchaseOrder->id,
                        'quantity_change' => $detail->quantity,
                        'quantity_after'  => $product->stock,
                        'batch_number'    => $detail->batch_number,
                        'expiry_date'     => $detail->expiry_date,
                        'note'            => 'Nhập kho từ phiếu ' . $purchaseOrder->purchase_code,
                        'created_by'      => Auth::id(),
                    ]);
                }
            }
        });

        return redirect()
            ->route('admin.purchase-orders.show', $purchaseOrder)
            ->with('success', '✅ Cập nhật phiếu nhập thành công');
    }

    /* =========================
        XOÁ PHIẾU NHẬP
    ========================= */
    public function destroy(PurchaseOrder $purchaseOrder)
    {
        if ($purchaseOrder->status === 'imported') {
            return back()->with('error', 'Không thể xoá phiếu đã nhập kho');
        }

        DB::transaction(function () use ($purchaseOrder) {
            $purchaseOrder->details()->delete();
            $purchaseOrder->delete();
        });

        return back()->with('success', '🗑️ Đã xoá phiếu nhập');
    }
}
