@extends('admin.layouts.admin')

@section('title','Lịch sử kho')

@section('content')

<h1 class="text-2xl font-bold mb-4">
    🕘 Lịch sử kho:
    <span class="text-pink-600">{{ $product->name }}</span>
</h1>

<a href="{{ route('admin.stock.index') }}"
   class="inline-block mb-6 text-blue-600 hover:underline font-semibold">
    ← Quay lại quản lý tồn kho
</a>

<div class="bg-white rounded-2xl shadow overflow-x-auto">

<table class="w-full text-sm">
    <thead class="bg-gray-100">
        <tr>
            <th class="p-3 text-left">Thời gian</th>
            <th class="p-3 text-left">Loại</th>
            <th class="p-3 text-center">SL thay đổi</th>
            <th class="p-3 text-center">Tồn sau</th>
            <th class="p-3 text-center">Hạn sử dụng</th>
            <th class="p-3 text-left">Ghi chú</th>
            <th class="p-3 text-left">Người thao tác</th>
        </tr>
    </thead>

    <tbody>
        @forelse($histories as $h)
            <tr class="border-t hover:bg-gray-50">

                {{-- THỜI GIAN --}}
                <td class="p-3">
                    {{ $h->created_at->format('d/m/Y H:i') }}
                </td>

                {{-- LOẠI --}}
                <td class="p-3 font-semibold">
                    @switch($h->reference_type)
                        @case('import')
                            <span class="text-green-600">Nhập kho</span>
                            @break
                        @case('sale')
                            <span class="text-red-600">Xuất kho</span>
                            @break
                        @case('return')
                            <span class="text-blue-600">Hoàn kho</span>
                            @break
                        @case('adjustment')
                            <span class="text-yellow-600">Điều chỉnh</span>
                            @break
                        @default
                            <span class="text-gray-600">Khác</span>
                    @endswitch
                </td>

                {{-- SỐ LƯỢNG --}}
                <td class="p-3 text-center font-bold">
                    @if($h->quantity_change > 0)
                        <span class="text-green-600">
                            +{{ $h->quantity_change }}
                        </span>
                    @else
                        <span class="text-red-600">
                            {{ $h->quantity_change }}
                        </span>
                    @endif
                </td>

                {{-- TỒN SAU --}}
                <td class="p-3 text-center font-semibold">
                    {{ $h->quantity_after }}
                </td>

                {{-- HẠN SỬ DỤNG --}}
                <td class="p-3 text-center">
                    @if($h->expiry_date)
                        @php
                            $expired = $h->expiry_date->isPast();
                        @endphp

                        <span class="px-2 py-1 rounded text-xs font-semibold
                            {{ $expired ? 'bg-red-100 text-red-700' : 'bg-green-100 text-green-700' }}">
                            {{ $h->expiry_date->format('d/m/Y') }}
                        </span>
                    @else
                        —
                    @endif
                </td>

                {{-- GHI CHÚ --}}
                <td class="p-3">
                    {{ $h->note ?? '—' }}
                </td>

                {{-- NGƯỜI TẠO --}}
                <td class="p-3">
                    {{ $h->creator->name ?? 'Hệ thống' }}
                </td>

            </tr>
        @empty
            <tr>
                <td colspan="7"
                    class="p-8 text-center text-gray-500 italic">
                    Chưa có lịch sử kho cho sản phẩm này
                </td>
            </tr>
        @endforelse
    </tbody>
</table>

</div>

{{-- PAGINATION --}}
<div class="mt-6">
    {{ $histories->links() }}
</div>

@endsection
