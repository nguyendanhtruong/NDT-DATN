@extends('admin.layouts.admin')
@section('title','Hóa đơn')

@section('content')

<div class="max-w-4xl mx-auto bg-white p-10 shadow">

<h1 class="text-3xl font-bold text-center mb-6">HÓA ĐƠN BÁN HÀNG</h1>

<p><b>Mã hóa đơn:</b> {{ $invoice->invoice_code }}</p>
<p><b>Khách hàng:</b> {{ $invoice->customer_name }}</p>
<p><b>Điện thoại:</b> {{ $invoice->customer_phone }}</p>
<p><b>Địa chỉ:</b> {{ $invoice->customer_address }}</p>

<hr class="my-4">

<table class="w-full">
<thead>
<tr class="border-b">
    <th class="text-left">Sản phẩm</th>
    <th>SL</th>
    <th>Giá</th>
    <th>Tạm tính</th>
</tr>
</thead>
<tbody>
@foreach($invoice->details as $item)
<tr class="border-b">
    <td>{{ $item->product_name }}</td>
    <td class="text-center">{{ $item->quantity }}</td>
    <td>{{ number_format($item->unit_price) }}₫</td>
    <td>{{ number_format($item->subtotal) }}₫</td>
</tr>
@endforeach
</tbody>
</table>

<div class="text-right mt-6 text-xl font-bold">
    Tổng tiền: {{ number_format($invoice->total_amount) }}₫
</div>

<div class="mt-8 text-center">
    <button onclick="window.print()"
        class="bg-pink-600 text-white px-6 py-3 rounded">
        In hóa đơn
    </button>
</div>

</div>
@endsection
