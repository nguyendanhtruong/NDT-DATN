@extends('admin.layouts.admin')
@section('title','Thẻ kho')

@section('content')

<h1 class="text-2xl font-bold mb-4">
    🧾 Thẻ kho:
    <span class="text-pink-600">{{ $product->name }}</span>
</h1>

<a href="{{ route('admin.stock.index') }}"
   class="inline-block mb-6 text-blue-600 hover:underline">
    ← Quay lại
</a>

{{-- TỔNG HỢP --}}
<div class="grid grid-cols-1 md:grid-cols-5 gap-4 mb-8 text-center font-bold">
    <div class="bg-gray-100 p-4 rounded-xl">
        Tồn đầu<br>{{ $openingStock }}
    </div>
    <div class="bg-green-100 text-green-700 p-4 rounded-xl">
        Nhập<br>{{ $summary['import'] ?? 0 }}
    </div>
    <div class="bg-red-100 text-red-700 p-4 rounded-xl">
        Bán<br>{{ abs($summary['sale'] ?? 0) }}
    </div>
    <div class="bg-blue-100 text-blue-700 p-4 rounded-xl">
        Hoàn<br>{{ $summary['return'] ?? 0 }}
    </div>
    <div class="bg-purple-100 text-purple-700 p-4 rounded-xl">
        Tồn cuối<br>{{ $closingStock }}
    </div>
</div>

{{-- BẢNG CHI TIẾT --}}
<div class="bg-white rounded-xl shadow overflow-x-auto">
<table class="w-full text-sm">
<thead class="bg-gray-100">
<tr>
    <th class="p-3">Thời gian</th>
    <th class="p-3">Nghiệp vụ</th>
    <th class="p-3 text-center">SL</th>
    <th class="p-3 text-center">Tồn sau</th>
    <th class="p-3">Ghi chú</th>
    <th class="p-3">Người thao tác</th>
</tr>
</thead>
<tbody>

@forelse($histories as $h)
<tr class="border-t">
    <td class="p-3">{{ $h->created_at->format('d/m/Y H:i:s') }}</td>
    <td class="p-3 font-semibold">{{ $h->reference_type_text }}</td>
    <td class="p-3 text-center font-bold">
        {{ $h->quantity_change }}
    </td>
    <td class="p-3 text-center">{{ $h->quantity_after }}</td>
    <td class="p-3">{{ $h->note ?? '—' }}</td>
    <td class="p-3">{{ $h->creator->name ?? 'Hệ thống' }}</td>
</tr>
@empty
<tr>
    <td colspan="6" class="p-6 text-center text-gray-500">
        Chưa có lịch sử
    </td>
</tr>
@endforelse

</tbody>
</table>
</div>

<div class="mt-6">
    {{ $histories->links() }}
</div>

@endsection
