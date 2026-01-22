@extends('admin.layouts.admin')
@section('title','Sửa phiếu nhập')

@section('content')

<h1 class="text-2xl font-bold mb-6">
    ✏️ Sửa phiếu nhập
    <span class="text-pink-600">{{ $purchaseOrder->purchase_code }}</span>
</h1>

<form method="POST"
      action="{{ route('admin.purchase-orders.update',$purchaseOrder->id) }}"
      class="bg-white p-6 rounded-xl shadow space-y-6">
@csrf
@method('PUT')

{{-- THÔNG TIN CHUNG --}}
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div>
        <label class="font-semibold">Nhà cung cấp</label>
        <select name="supplier_id"
                class="w-full border rounded-lg px-3 py-2">
            <option value="">-- Chọn nhà cung cấp --</option>
            @foreach($suppliers as $s)
                <option value="{{ $s->id }}"
                    @selected($purchaseOrder->supplier_id == $s->id)>
                    {{ $s->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div>
        <label class="font-semibold">Ngày nhập</label>
        <input type="date"
               name="import_date"
               value="{{ $purchaseOrder->import_date }}"
               class="w-full border rounded-lg px-3 py-2">
    </div>
</div>

{{-- CHI TIẾT SẢN PHẨM --}}
<div>
    <h2 class="text-lg font-bold mb-3">📦 Danh sách sản phẩm nhập</h2>

    <div class="overflow-x-auto">
    <table class="w-full border rounded-lg overflow-hidden">
        <thead class="bg-gray-100">
            <tr>
                <th class="p-3 text-left">Sản phẩm</th>
                <th class="p-3">Số lượng</th>
                <th class="p-3">Giá nhập</th>
                <th class="p-3">Số lô</th>
                <th class="p-3">Hạn sử dụng</th>
            </tr>
        </thead>

        <tbody>
        @foreach($purchaseOrder->details as $i => $item)
            <tr class="border-t">
                <td class="p-3 font-semibold">
                    {{ $item->product->name ?? '—' }}

                    <input type="hidden"
                           name="items[{{ $i }}][id]"
                           value="{{ $item->id }}">

                    <input type="hidden"
                           name="items[{{ $i }}][product_id]"
                           value="{{ $item->product_id }}">
                </td>

                <td class="p-3">
                    <input type="number"
                           name="items[{{ $i }}][quantity]"
                           value="{{ $item->quantity }}"
                           min="0"
                           class="w-full border rounded px-2 py-1">
                </td>

                <td class="p-3">
                    <input type="number"
                           name="items[{{ $i }}][unit_price]"
                           value="{{ $item->unit_price }}"
                           min="0"
                           class="w-full border rounded px-2 py-1">
                </td>

                <td class="p-3">
                    <input type="text"
                           name="items[{{ $i }}][batch_number]"
                           value="{{ $item->batch_number }}"
                           class="w-full border rounded px-2 py-1"
                           placeholder="VD: LOT-2025A">
                </td>

                <td class="p-3">
                    <input type="date"
                           name="items[{{ $i }}][expiry_date]"
                           value="{{ optional($item->expiry_date)->format('Y-m-d') }}"
                           class="w-full border rounded px-2 py-1">
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
    </div>
</div>

{{-- TRẠNG THÁI --}}
<div>
    <label class="font-semibold">Trạng thái phiếu</label>
    <select name="status"
            class="w-full border rounded-lg px-3 py-2">
        <option value="draft" @selected($purchaseOrder->status=='draft')>
            Nháp
        </option>
        <option value="imported" @selected($purchaseOrder->status=='imported')>
            Nhập kho
        </option>
        <option value="cancelled" @selected($purchaseOrder->status=='cancelled')>
            Huỷ
        </option>
    </select>
</div>

{{-- GHI CHÚ --}}
<div>
    <label class="font-semibold">Ghi chú</label>
    <textarea name="note"
              rows="3"
              class="w-full border rounded-lg px-3 py-2">{{ $purchaseOrder->note }}</textarea>
</div>

{{-- ACTION --}}
<div class="flex gap-3 justify-end">
    <a href="{{ route('admin.purchase-orders.show',$purchaseOrder) }}"
       class="px-6 py-2 rounded-lg border hover:bg-gray-100">
        Huỷ
    </a>

    <button type="submit"
            class="bg-blue-600 hover:bg-blue-700
                   text-white px-6 py-2 rounded-lg font-semibold">
        💾 Cập nhật
    </button>
</div>

</form>
@endsection
