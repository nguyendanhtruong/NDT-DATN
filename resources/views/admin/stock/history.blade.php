@extends('admin.layouts.admin')

@section('title','Lịch sử kho')

@section('content')
<h1 class="text-2xl font-bold mb-4">
🕘 Lịch sử kho: {{ $product->name }}
</h1>

<a href="{{ route('admin.stock.index') }}"
   class="inline-block mb-4 text-blue-600 hover:underline">
← Quay lại tồn kho
</a>

<table class="table-auto w-full border border-gray-300">
    <thead class="bg-gray-100">
        <tr>
            <th class="border px-3 py-2">Thời gian</th>
            <th class="border px-3 py-2">Loại</th>
            <th class="border px-3 py-2 text-center">SL thay đổi</th>
            <th class="border px-3 py-2 text-center">Tồn sau</th>
            <th class="border px-3 py-2">Ghi chú</th>
            <th class="border px-3 py-2">Người thao tác</th>
        </tr>
    </thead>
    <tbody>
        @forelse($histories as $h)
        <tr>
            <td class="border px-3 py-2">
                {{ $h->created_at->format('d/m/Y H:i') }}
            </td>

            <td class="border px-3 py-2">
                @switch($h->reference_type)
                    @case('import') <span class="text-green-600 font-semibold">Nhập kho</span> @break
                    @case('sale') <span class="text-red-600 font-semibold">Xuất kho</span> @break
                    @case('adjustment') <span class="text-yellow-600 font-semibold">Điều chỉnh</span> @break
                    @default <span class="text-gray-600">Khác</span>
                @endswitch
            </td>

            <td class="border px-3 py-2 text-center">
                @if($h->quantity_change > 0)
                    <span class="text-green-600">+{{ $h->quantity_change }}</span>
                @else
                    <span class="text-red-600">{{ $h->quantity_change }}</span>
                @endif
            </td>

            <td class="border px-3 py-2 text-center font-semibold">
                {{ $h->quantity_after }}
            </td>

            <td class="border px-3 py-2">
                {{ $h->note ?? '-' }}
            </td>

            <td class="border px-3 py-2">
                {{ $h->creator->name ?? 'Hệ thống' }}
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="6" class="text-center py-6 text-gray-500">
                Chưa có lịch sử kho
            </td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection
