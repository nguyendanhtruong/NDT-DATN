@extends('admin.layouts.admin')
@section('title','Phiếu nhập')

@section('content')

<div class="flex justify-between mb-6">
    <h1 class="text-3xl font-bold">Phiếu nhập hàng</h1>
    <a href="{{ route('admin.purchase-orders.create') }}"
       class="bg-pink-600 text-white px-6 py-3 rounded-lg font-bold">
        + Tạo phiếu nhập
    </a>
</div>

<table class="w-full bg-white rounded-xl shadow">
    <thead class="bg-gray-100">
        <tr>
            <th class="p-4">Mã</th>
            <th>Nhà cung cấp</th>
            <th>Ngày nhập</th>
            <th>Tổng tiền</th>
            <th></th>
        </tr>
    </thead>
    <tbody>
        @foreach($orders as $o)
        <tr class="border-t">
            <td class="p-4 font-bold">{{ $o->purchase_code }}</td>
            <td>{{ $o->supplier->name ?? '' }}</td>
            <td>{{ $o->import_date }}</td>
            <td class="text-pink-600 font-bold">
                {{ number_format($o->total_amount) }}₫
            </td>
            <td>
                <a href="{{ route('admin.purchase-orders.show',$o) }}"
                   class="text-blue-600 font-bold">Xem</a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

<div class="mt-6">{{ $orders->links() }}</div>
@endsection
