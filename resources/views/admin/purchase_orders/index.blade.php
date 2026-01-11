@extends('admin.layouts.admin')

@section('title','Phiếu nhập kho')

@section('content')
<h1 class="text-2xl font-bold mb-6">📦 Danh sách phiếu nhập</h1>

<a href="{{ route('admin.purchase-orders.create') }}"
   class="bg-green-600 text-white px-4 py-2 rounded mb-4 inline-block">
   + Tạo phiếu nhập
</a>

<table class="w-full bg-white rounded shadow">
    <thead class="bg-gray-100">
        <tr>
            <th class="p-3">Mã</th>
            <th>Nhà cung cấp</th>
            <th>Tổng tiền</th>
            <th>Ngày nhập</th>
            <th>Trạng thái</th>
            <th>Thao tác</th>
        </tr>
    </thead>
    <tbody>
        @foreach($purchaseOrders as $po)
        <tr class="border-t">
            <td class="p-3 font-semibold">{{ $po->purchase_code }}</td>
            <td>{{ $po->supplier->name ?? '—' }}</td>
            <td class="text-red-600 font-bold">{{ number_format($po->total_amount) }}₫</td>
            <td>{{ $po->import_date }}</td>
            <td>
                <span class="px-2 py-1 rounded text-white
                    {{ $po->status == 'draft' ? 'bg-gray-500' :
                       ($po->status == 'imported' ? 'bg-green-600' : 'bg-red-600') }}">
                    {{ strtoupper($po->status) }}
                </span>
            </td>
            <td class="space-x-2">
                <a href="{{ route('admin.purchase-orders.show',$po->id) }}"
                   class="text-blue-600">Xem</a>

                @if($po->status === 'draft')
                    <a href="{{ route('admin.purchase-orders.edit',$po->id) }}"
                       class="text-yellow-600">Sửa</a>
                @endif
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
