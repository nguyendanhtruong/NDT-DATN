@extends('admin.layouts.admin')
@section('title','Chi tiết phiếu nhập')

@section('content')

<h1 class="text-3xl font-bold mb-6">
    Phiếu nhập {{ $purchaseOrder->purchase_code }}
</h1>

<p><b>Nhà cung cấp:</b> {{ $purchaseOrder->supplier->name }}</p>
<p><b>Ngày nhập:</b> {{ $purchaseOrder->import_date }}</p>

<table class="w-full bg-white mt-6 rounded-xl shadow">
<thead class="bg-gray-100">
<tr>
    <th class="p-4">Sản phẩm</th>
    <th>SL</th>
    <th>Giá</th>
    <th>Thành tiền</th>
</tr>
</thead>
<tbody>
@foreach($purchaseOrder->details as $d)
<tr class="border-t">
    <td class="p-4">{{ $d->product->name }}</td>
    <td>{{ $d->quantity }}</td>
    <td>{{ number_format($d->unit_price) }}₫</td>
    <td class="font-bold text-pink-600">
        {{ number_format($d->subtotal) }}₫
    </td>
</tr>
@endforeach
</tbody>
</table>

@endsection
