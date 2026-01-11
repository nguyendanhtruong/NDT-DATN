@extends('admin.layouts.admin')

@section('title','Quản lý tồn kho')

@section('content')
<h1 class="text-2xl font-bold mb-6">📦 Quản lý tồn kho</h1>

<table class="table-auto w-full border border-gray-300">
    <thead class="bg-gray-100">
        <tr>
            <th class="border px-4 py-2">#</th>
            <th class="border px-4 py-2">Sản phẩm</th>
            <th class="border px-4 py-2 text-center">Tồn kho</th>
            <th class="border px-4 py-2 text-center">Đã bán</th>
            <th class="border px-4 py-2 text-center">Thao tác</th>
        </tr>
    </thead>
    <tbody>
        @foreach($products as $item)
        <tr>
            <td class="border px-4 py-2">{{ $item->id }}</td>
            <td class="border px-4 py-2 font-semibold">
                {{ $item->name }}
            </td>
            <td class="border px-4 py-2 text-center">
                <span class="px-2 py-1 rounded bg-green-100 text-green-700">
                    {{ $item->stock }}
                </span>
            </td>
            <td class="border px-4 py-2 text-center">
                {{ $item->sold }}
            </td>
            <td class="border px-4 py-2 text-center">
                <a href="{{ route('admin.stock.history',$item->id) }}"
                   class="text-blue-600 hover:underline">
                   Xem lịch sử
                </a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
