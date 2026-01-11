@extends('admin.layouts.admin')
@section('title','Sửa phiếu nhập')

@section('content')
<h1 class="text-2xl font-bold mb-6">
    ✏️ Sửa phiếu nhập {{ $purchaseOrder->purchase_code }}
</h1>

<form method="POST"
      action="{{ route('admin.purchase-orders.update',$purchaseOrder->id) }}"
      class="bg-white p-6 rounded shadow space-y-6">
@csrf
@method('PUT')

{{-- NHÀ CUNG CẤP --}}
<div>
    <label class="font-semibold">Nhà cung cấp</label>
    <select name="supplier_id" class="w-full border p-2 rounded">
        <option value="">-- Chọn nhà cung cấp --</option>
        @foreach($suppliers as $s)
        <option value="{{ $s->id }}"
            {{ $purchaseOrder->supplier_id == $s->id ? 'selected' : '' }}>
            {{ $s->name }}
        </option>
        @endforeach
    </select>
</div>

{{-- NGÀY NHẬP --}}
<div>
    <label class="font-semibold">Ngày nhập</label>
    <input type="date" name="import_date"
           class="w-full border p-2 rounded"
           value="{{ $purchaseOrder->import_date }}">
</div>

{{-- CHI TIẾT SẢN PHẨM --}}
<div>
    <h2 class="text-lg font-bold mb-2">📦 Danh sách sản phẩm nhập</h2>

    <table class="w-full border">
        <thead class="bg-gray-100">
            <tr>
                <th class="p-2">Sản phẩm</th>
                <th>Số lượng</th>
                <th>Giá nhập</th>
            </tr>
        </thead>
        <tbody>
            @foreach($purchaseOrder->details as $i => $item)
            <tr class="border-t">
                <td class="p-2">
                    {{ $item->product->name }}
                    <input type="hidden"
                           name="items[{{ $i }}][product_id]"
                           value="{{ $item->product_id }}">
                </td>
                <td>
                    <input type="number"
                           name="items[{{ $i }}][quantity]"
                           value="{{ $item->quantity }}"
                           class="border p-1 w-full">
                </td>
                <td>
                    <input type="number"
                           name="items[{{ $i }}][price]"
                           value="{{ $item->unit_price }}"
                           class="border p-1 w-full">
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

{{-- TRẠNG THÁI --}}
<div>
    <label class="font-semibold">Trạng thái</label>
    <select name="status" class="w-full border p-2 rounded">
        <option value="draft"
            {{ $purchaseOrder->status == 'draft' ? 'selected' : '' }}>
            Nháp
        </option>
        <option value="imported"
            {{ $purchaseOrder->status == 'imported' ? 'selected' : '' }}>
            Nhập kho
        </option>
        <option value="cancelled"
            {{ $purchaseOrder->status == 'cancelled' ? 'selected' : '' }}>
            Huỷ
        </option>
    </select>
</div>

{{-- GHI CHÚ --}}
<div>
    <label class="font-semibold">Ghi chú</label>
    <textarea name="note"
              class="w-full border p-2 rounded"
              rows="3">{{ $purchaseOrder->note }}</textarea>
</div>

{{-- ACTION --}}
<div class="flex gap-3">
    <button type="submit"
            class="bg-blue-600 text-white px-6 py-2 rounded">
        💾 Cập nhật
    </button>

    <a href="{{ route('admin.purchase-orders.index') }}"
       class="bg-gray-500 text-white px-6 py-2 rounded">
        ⬅ Quay lại
    </a>
</div>

</form>
@endsection
