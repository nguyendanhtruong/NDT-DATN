@extends('admin.layouts.admin')
@section('title','Hóa đơn')

@section('content')
<h1 class="text-3xl font-bold mb-6">Danh sách hóa đơn</h1>

<div class="bg-white rounded shadow">
<table class="w-full">
<thead class="bg-gray-100">
<tr>
    <th class="p-4">Mã HĐ</th>
    <th>Đơn hàng</th>
    <th>Tổng tiền</th>
    <th>Ngày</th>
    <th></th>
</tr>
</thead>
<tbody>
@foreach($invoices as $i)
<tr class="border-t">
    <td class="p-4 font-bold text-pink-600">{{ $i->invoice_code }}</td>
    <td>{{ $i->order->order_code }}</td>
    <td>{{ number_format($i->total_amount) }}₫</td>
    <td>{{ $i->invoice_date }}</td>
    <td>
        <a href="{{ route('admin.invoices.show',$i->id) }}"
           class="text-blue-600 hover:underline">Xem</a>
    </td>
</tr>
@endforeach
</tbody>
</table>
</div>

<div class="mt-4">{{ $invoices->links() }}</div>
@endsection
