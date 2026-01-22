@extends('admin.layouts.admin')

@section('title','Phiếu nhập kho')

@section('content')

{{-- HEADER --}}
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold">📦 Danh sách phiếu nhập kho</h1>

    <a href="{{ route('admin.purchase-orders.create') }}"
       class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg font-semibold">
        + Tạo phiếu nhập
    </a>
</div>

{{-- TABLE --}}
<div class="bg-white rounded-xl shadow overflow-x-auto">
<table class="w-full text-left">
    <thead class="bg-gray-100">
        <tr>
            <th class="p-4">Mã phiếu</th>
            <th class="p-4">Nhà cung cấp</th>
            <th class="p-4">Tổng tiền</th>
            <th class="p-4">Ngày nhập</th>
            <th class="p-4">Trạng thái</th>
            <th class="p-4 text-right">Thao tác</th>
        </tr>
    </thead>

    <tbody>
        @forelse($purchaseOrders as $po)
        <tr class="border-t hover:bg-gray-50">
            <td class="p-4 font-semibold">
                {{ $po->purchase_code }}
            </td>

            <td class="p-4">
                {{ $po->supplier->name ?? '—' }}
            </td>

            <td class="p-4 text-red-600 font-bold">
                {{ number_format($po->total_amount) }}₫
            </td>

            <td class="p-4">
                {{ \Carbon\Carbon::parse($po->import_date)->format('d/m/Y') }}
            </td>

            <td class="p-4">
                <span class="px-3 py-1 text-xs font-semibold rounded-full
                    @if($po->status === 'draft')
                        bg-gray-200 text-gray-700
                    @elseif($po->status === 'imported')
                        bg-green-100 text-green-700
                    @else
                        bg-red-100 text-red-700
                    @endif
                ">
                    @if($po->status === 'draft')
                        Nháp
                    @elseif($po->status === 'imported')
                        Đã nhập kho
                    @else
                        Đã huỷ
                    @endif
                </span>
            </td>

            <td class="p-4 text-right space-x-3">
                <a href="{{ route('admin.purchase-orders.show', $po->id) }}"
                   class="text-blue-600 hover:underline">
                    Xem
                </a>

                @if($po->status === 'draft')
                    <a href="{{ route('admin.purchase-orders.edit', $po->id) }}"
                       class="text-yellow-600 hover:underline">
                        Sửa
                    </a>
                @endif
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="6" class="p-8 text-center text-gray-500">
                Chưa có phiếu nhập nào
            </td>
        </tr>
        @endforelse
    </tbody>
</table>
</div>

@endsection
