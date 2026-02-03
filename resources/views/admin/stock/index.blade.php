@extends('admin.layouts.admin')
@section('title','Quản lý tồn kho')

@section('content')

<h1 class="text-2xl font-bold mb-6">📦 Quản lý tồn kho</h1>

<div class="bg-white rounded-xl shadow overflow-x-auto">
<table class="w-full text-sm">
<thead class="bg-gray-100">
<tr>
    <th class="p-3">#</th>
    <th class="p-3">Sản phẩm</th>
    <th class="p-3 text-center">Tồn kho</th>
    <th class="p-3 text-center">Đã bán</th>
    <th class="p-3 text-center">Trạng thái</th>
    <th class="p-3 text-center">Thao tác</th>
</tr>
</thead>
<tbody>

@foreach($products as $item)
@php
    if ($item->stock <= 0) {
        $label = 'Hết hàng';
        $class = 'bg-red-100 text-red-700';
    } elseif ($item->stock <= 10) {
        $label = 'Sắp hết';
        $class = 'bg-yellow-100 text-yellow-700';
    } else {
        $label = 'Còn hàng';
        $class = 'bg-green-100 text-green-700';
    }
@endphp

<tr class="border-t hover:bg-gray-50">
    <td class="p-3">{{ $item->id }}</td>
    <td class="p-3 font-semibold">{{ $item->name }}</td>
    <td class="p-3 text-center">{{ $item->stock }}</td>
    <td class="p-3 text-center">{{ $item->sold }}</td>
    <td class="p-3 text-center">
        <span class="px-3 py-1 rounded-full text-xs font-bold {{ $class }}">
            {{ $label }}
        </span>
    </td>
    <td class="p-3 text-center">
        <a href="{{ route('admin.stock.history', $item->id) }}"
           class="text-blue-600 hover:underline font-semibold">
            📄 Thẻ kho
        </a>
    </td>
</tr>
@endforeach

</tbody>
</table>
</div>

@endsection
