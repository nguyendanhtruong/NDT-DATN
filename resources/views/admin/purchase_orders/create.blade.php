@extends('admin.layouts.admin')
@section('title','Tạo phiếu nhập')

@section('content')
<h1 class="text-2xl font-bold mb-6">📝 Tạo phiếu nhập kho</h1>

<form method="POST"
      action="{{ route('admin.purchase-orders.store') }}"
      class="bg-white p-6 rounded shadow space-y-6">
@csrf

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <div>
        <label class="font-semibold">Mã phiếu</label>
        <input name="purchase_code"
               class="w-full border rounded px-3 py-2"
               required>
    </div>

    <div>
        <label class="font-semibold">Nhà cung cấp</label>
        <select name="supplier_id"
                class="w-full border rounded px-3 py-2">
            <option value="">-- Chọn --</option>
            @foreach($suppliers as $s)
                <option value="{{ $s->id }}">{{ $s->name }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label class="font-semibold">Ngày nhập</label>
        <input type="date" name="import_date"
               class="w-full border rounded px-3 py-2" required>
    </div>
</div>

<div>
    <label class="font-semibold">Ghi chú</label>
    <textarea name="note"
              class="w-full border rounded px-3 py-2"></textarea>
</div>

<hr>

<h3 class="text-lg font-bold">📦 Sản phẩm nhập</h3>

<div class="overflow-x-auto">
<table class="w-full border">
<tr class="bg-gray-100">
    <th class="p-2">Sản phẩm</th>
    <th class="p-2">Số lượng</th>
    <th class="p-2">Giá nhập</th>
</tr>

@foreach($products as $product)
<tr class="border-t">
    <td class="p-2">{{ $product->name }}</td>
    <td class="p-2">
        <input type="number"
               name="products[{{ $product->id }}][quantity]"
               class="w-full border rounded px-2 py-1">
        <input type="hidden"
               name="products[{{ $product->id }}][product_id]"
               value="{{ $product->id }}">
    </td>
    <td class="p-2">
        <input type="number"
               name="products[{{ $product->id }}][unit_price]"
               class="w-full border rounded px-2 py-1">
    </td>
</tr>
@endforeach
</table>
</div>

<div class="flex justify-end">
    <button class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">
        Lưu phiếu nhập
    </button>
</div>
</form>
@endsection
