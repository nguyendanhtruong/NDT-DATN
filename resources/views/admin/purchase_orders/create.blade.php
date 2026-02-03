@extends('admin.layouts.admin')
@section('title','Tạo phiếu nhập')

@section('content')

<h1 class="text-2xl font-bold mb-6">📝 Tạo phiếu nhập kho</h1>

<form method="POST"
      action="{{ route('admin.purchase-orders.store') }}"
      class="bg-white p-6 rounded-xl shadow space-y-6">
@csrf

{{-- =====================================================
    THÔNG TIN CHUNG
===================================================== --}}
<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <div>
        <label class="font-semibold">Mã phiếu</label>
        <input name="purchase_code"
               class="w-full border rounded-lg px-3 py-2"
               placeholder="VD: PN001"
               required>
    </div>

    <div>
        <label class="font-semibold">Nhà cung cấp</label>
        <select name="supplier_id"
                class="w-full border rounded-lg px-3 py-2">
            <option value="">-- Chọn nhà cung cấp --</option>
            @foreach($suppliers as $s)
                <option value="{{ $s->id }}">{{ $s->name }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label class="font-semibold">Ngày nhập</label>
        <input type="date"
               name="import_date"
               class="w-full border rounded-lg px-3 py-2"
               required>
    </div>
</div>

<div>
    <label class="font-semibold">Ghi chú</label>
    <textarea name="note"
              rows="2"
              class="w-full border rounded-lg px-3 py-2"
              placeholder="Ghi chú phiếu nhập..."></textarea>
</div>

<hr>

{{-- =====================================================
    CHI TIẾT SẢN PHẨM
    GHI CHÚ:
    - Chỉ nhập sản phẩm có SỐ LƯỢNG > 0
    - Các dòng bỏ trống sẽ KHÔNG được xử lý
===================================================== --}}
<h3 class="text-lg font-bold">📦 Danh sách sản phẩm nhập</h3>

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
@foreach($products as $index => $product)
<tr class="border-t">
    <td class="p-3 font-semibold">
        {{ $product->name }}

        {{-- ID sản phẩm (ẩn) --}}
        <input type="hidden"
               name="products[{{ $index }}][product_id]"
               value="{{ $product->id }}">
    </td>

    <td class="p-3">
        <input type="number"
               name="products[{{ $index }}][quantity]"
               min="0"
               class="w-full border rounded px-2 py-1"
               placeholder="0">
    </td>

    <td class="p-3">
        <input type="number"
               name="products[{{ $index }}][unit_price]"
               min="0"
               class="w-full border rounded px-2 py-1"
               placeholder="0">
    </td>

    <td class="p-3">
        <input type="text"
               name="products[{{ $index }}][batch_number]"
               class="w-full border rounded px-2 py-1"
               placeholder="VD: LOT-2025A">
    </td>

    <td class="p-3">
        <input type="date"
               name="products[{{ $index }}][expiry_date]"
               class="w-full border rounded px-2 py-1">
    </td>
</tr>
@endforeach
</tbody>
</table>
</div>

{{-- =====================================================
    ACTION
===================================================== --}}
<div class="flex justify-end gap-3">
    <a href="{{ route('admin.purchase-orders.index') }}"
       class="px-6 py-2 rounded-lg border hover:bg-gray-100">
        Huỷ
    </a>

    <button
        class="bg-blue-600 hover:bg-blue-700
               text-white px-6 py-2 rounded-lg font-semibold">
        💾 Lưu phiếu nhập
    </button>
</div>

</form>
@endsection
