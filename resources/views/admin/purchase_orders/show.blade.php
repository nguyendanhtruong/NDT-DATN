@extends('admin.layouts.admin')
@section('title','Chi tiết phiếu nhập')

@section('content')
<div class="bg-white p-6 rounded shadow">
<h1 class="text-2xl font-bold mb-4">
    Phiếu nhập {{ $purchaseOrder->purchase_code }}
</h1>

<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6 text-sm">
    <p><b>Nhà cung cấp:</b> {{ $purchaseOrder->supplier?->name }}</p>
    <p><b>Ngày nhập:</b> {{ $purchaseOrder->import_date }}</p>
    <p><b>Người tạo:</b> {{ $purchaseOrder->creator?->name }}</p>
    <p><b>Trạng thái:</b>
        <span class="px-2 py-1 rounded bg-green-100 text-green-700">
            {{ strtoupper($purchaseOrder->status) }}
        </span>
    </p>
</div>

<table class="w-full border text-sm">
<tr class="bg-gray-100">
    <th class="p-2">Sản phẩm</th>
    <th class="p-2">Số lượng</th>
    <th class="p-2">Giá nhập</th>
    <th class="p-2">Thành tiền</th>
</tr>

@foreach($purchaseOrder->details as $d)
<tr class="border-t">
    <td class="p-2">{{ $d->product?->name }}</td>
    <td class="p-2 text-center">{{ $d->quantity }}</td>
    <td class="p-2 text-right">{{ number_format($d->unit_price) }}</td>
    <td class="p-2 text-right font-semibold">
        {{ number_format($d->subtotal) }}
    </td>
</tr>
@endforeach

<tr class="bg-gray-100 font-bold">
    <td colspan="3" class="p-2 text-right">TỔNG TIỀN</td>
    <td class="p-2 text-right text-blue-600">
        {{ number_format($purchaseOrder->total_amount) }} ₫
    </td>
</tr>
</table>
</div>
@endsection
