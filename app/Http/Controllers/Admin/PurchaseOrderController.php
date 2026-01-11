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
            ->get();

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
            'import_date'   => 'required|date',
            'products'      => 'required|array',
        ]);

        DB::transaction(function () use ($request) {

            // 1. Tạo phiếu nhập
            $purchaseOrder = PurchaseOrder::create([
                'purchase_code' => $request->purchase_code,
                'supplier_id'   => $request->supplier_id,
                'import_date'   => $request->import_date,
                'note'          => $request->note,
                'status'        => 'draft',
                'total_amount'  => 0,
                'created_by'    => Auth::id(),
            ]);

            // 2. Thêm chi tiết + tính tổng tiền
            $totalAmount = 0;

            foreach ($request->products as $item) {
                if (
                    empty($item['product_id']) ||
                    empty($item['quantity']) ||
                    empty($item['unit_price']) ||
                    $item['quantity'] <= 0
                ) {
                    continue;
                }

                $subtotal = $item['quantity'] * $item['unit_price'];

                PurchaseOrderDetail::create([
                    'purchase_order_id' => $purchaseOrder->id,
                    'product_id'        => $item['product_id'],
                    'quantity'          => $item['quantity'],
                    'unit_price'        => $item['unit_price'],
                    'subtotal'          => $subtotal,
                ]);

                $totalAmount += $subtotal;
            }

            // 3. Cập nhật tổng tiền
            $purchaseOrder->update([
                'total_amount' => $totalAmount
            ]);
        });

        return redirect()
            ->route('admin.purchase-orders.index')
            ->with('success', 'Tạo phiếu nhập thành công');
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
        // Không cho sửa khi đã nhập kho
        if ($purchaseOrder->status === 'imported') {
            return redirect()
                ->route('admin.purchase-orders.show', $purchaseOrder->id)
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

            // 1. Cập nhật thông tin phiếu
            $purchaseOrder->update([
                'supplier_id' => $request->supplier_id,
                'import_date' => $request->import_date,
                'note'        => $request->note,
                'status'      => $request->status,
            ]);

            // 2. Nếu chuyển sang IMPORTED → nhập kho
            if ($oldStatus !== 'imported' && $request->status === 'imported') {

                foreach ($purchaseOrder->details as $detail) {
                    $product = $detail->product;

                    // Cộng kho
                    $product->increment('stock', $detail->quantity);

                    // Lịch sử kho
                    StockHistory::create([
                        'product_id'      => $product->id,
                        'reference_type'  => 'import',
                        'reference_id'    => $purchaseOrder->id,
                        'quantity_change' => $detail->quantity,
                        'quantity_after'  => $product->stock,
                        'note'            => 'Nhập kho từ phiếu ' . $purchaseOrder->purchase_code,
                        'created_by'      => Auth::id(),
                    ]);
                }
            }
        });

        return redirect()
            ->route('admin.purchase-orders.show', $purchaseOrder->id)
            ->with('success', 'Cập nhật phiếu nhập thành công');
    }

    /* =========================
        XOÁ PHIẾU NHẬP
    ========================= */
    public function destroy(PurchaseOrder $purchaseOrder)
    {
        if ($purchaseOrder->status === 'imported') {
            return back()->with(
                'error',
                'Không thể xoá phiếu đã nhập kho'
            );
        }

        $purchaseOrder->details()->delete();
        $purchaseOrder->delete();

        return back()->with('success', 'Đã xoá phiếu nhập');
    }
}
