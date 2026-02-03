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
    /* =====================================================
        DANH SÁCH PHIẾU NHẬP
        - Hiển thị toàn bộ phiếu nhập
        - Có nhà cung cấp + người tạo
    ===================================================== */
    public function index()
    {
        $purchaseOrders = PurchaseOrder::with('supplier', 'creator')
            ->orderByDesc('id')
            ->paginate(20);

        return view('admin.purchase_orders.index', compact('purchaseOrders'));
    }

    /* =====================================================
        FORM TẠO PHIẾU NHẬP
        - Chỉ lấy NCC + sản phẩm đang hoạt động
    ===================================================== */
    public function create()
    {
        $suppliers = Supplier::where('status', 1)->get();
        $products  = Product::where('status', 1)->get();

        return view('admin.purchase_orders.create', compact('suppliers', 'products'));
    }

    /* =====================================================
        LƯU PHIẾU NHẬP (QUAN TRỌNG)
        NGHIỆP VỤ CHUẨN:
        - Cho phép nhập 1 / vài sản phẩm
        - KHÔNG bắt nhập toàn bộ danh sách
        - Chỉ lưu sản phẩm có quantity > 0
        - KHÔNG nhập kho tại bước này
    ===================================================== */
    public function store(Request $request)
    {
        /* ===== VALIDATE THÔNG TIN CHUNG ===== */
        $request->validate([
            'purchase_code' => 'required|unique:purchase_orders,purchase_code',
            'supplier_id'   => 'nullable|exists:suppliers,id',
            'import_date'   => 'required|date',
            'products'      => 'required|array',
        ]);

        /* ===== LỌC SẢN PHẨM THỰC SỰ ĐƯỢC NHẬP ===== */
        $products = collect($request->products)
            ->filter(function ($item) {
                return isset($item['quantity']) && $item['quantity'] > 0;
            })
            ->values();

        if ($products->isEmpty()) {
            return back()->with('error', 'Vui lòng nhập ít nhất 1 sản phẩm');
        }

        DB::transaction(function () use ($request, $products) {

            /* ===== 1️⃣ TẠO PHIẾU NHẬP (DRAFT) ===== */
            $purchaseOrder = PurchaseOrder::create([
                'purchase_code' => $request->purchase_code,
                'supplier_id'   => $request->supplier_id,
                'import_date'   => $request->import_date,
                'note'          => $request->note,
                'status'        => 'draft',
                'total_amount'  => 0,
                'created_by'    => Auth::id(),
            ]);

            /* ===== 2️⃣ CHI TIẾT PHIẾU NHẬP ===== */
            $totalAmount = 0;

            foreach ($products as $item) {

                // Validate từng dòng (sau khi lọc)
                validator($item, [
                    'product_id'  => 'required|exists:products,id',
                    'quantity'    => 'required|integer|min:1',
                    'unit_price'  => 'required|numeric|min:0',
                    'expiry_date' => 'nullable|date|after:import_date',
                    'batch_number'=> 'nullable|string|max:50',
                ])->validate();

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

            /* ===== 3️⃣ CẬP NHẬT TỔNG TIỀN ===== */
            $purchaseOrder->update([
                'total_amount' => $totalAmount
            ]);
        });

        return redirect()
            ->route('admin.purchase-orders.index')
            ->with('success', '✅ Tạo phiếu nhập thành công');
    }

    /* =====================================================
        CHI TIẾT PHIẾU NHẬP
    ===================================================== */
    public function show(PurchaseOrder $purchaseOrder)
    {
        $purchaseOrder->load([
            'supplier',
            'creator',
            'details.product'
        ]);

        return view('admin.purchase_orders.show', compact('purchaseOrder'));
    }

    /* =====================================================
        FORM SỬA PHIẾU NHẬP
        - Không cho sửa nếu đã nhập kho
    ===================================================== */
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

    /* =====================================================
        CẬP NHẬT PHIẾU NHẬP
        NGHIỆP VỤ:
        - draft → imported : NHẬP KHO (CHỈ 1 LẦN)
        - draft → cancelled
    ===================================================== */
    public function update(Request $request, PurchaseOrder $purchaseOrder)
    {
        $request->validate([
            'import_date' => 'required|date',
            'status'      => 'required|in:draft,imported,cancelled',
        ]);

        DB::transaction(function () use ($request, $purchaseOrder) {

            $oldStatus = $purchaseOrder->status;

            /* ===== 1️⃣ CẬP NHẬT PHIẾU ===== */
            $purchaseOrder->update([
                'supplier_id' => $request->supplier_id,
                'import_date' => $request->import_date,
                'note'        => $request->note,
                'status'      => $request->status,
            ]);

            /* ===== 2️⃣ NHẬP KHO (CHỈ 1 LẦN DUY NHẤT) ===== */
            if ($oldStatus !== 'imported' && $request->status === 'imported') {

                foreach ($purchaseOrder->details as $detail) {

                    $product = $detail->product;

                    // 🔺 CỘNG TỒN KHO
                    $product->increment('stock', $detail->quantity);

                    // 🧾 GHI LỊCH SỬ KHO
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

    /* =====================================================
        XOÁ PHIẾU NHẬP
        - Không cho xoá phiếu đã nhập kho
    ===================================================== */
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
