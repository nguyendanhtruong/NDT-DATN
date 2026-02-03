@extends('admin.layouts.admin')
@section('title','Lịch sử kho')

@section('content')

<h1 class="text-2xl font-bold mb-6">📚 Lịch sử kho toàn hệ thống</h1>

<div class="bg-white rounded-xl shadow overflow-x-auto">
<table class="w-full text-sm">
<thead class="bg-gray-100">
<tr>
    <th class="p-3">Thời gian</th>
    <th class="p-3">Sản phẩm</th>
    <th class="p-3">Nghiệp vụ</th>
    <th class="p-3 text-center">SL</th>
    <th class="p-3 text-center">Tồn sau</th>
    <th class="p-3">Người thao tác</th>
</tr>
</thead>
<tbody>

@forelse($histories as $h)
<tr class="border-t">
    <td class="p-3">{{ $h->created_at->format('d/m/Y H:i:s') }}</td>
    <td class="p-3">{{ $h->product->name ?? '—' }}</td>
    <td class="p-3 font-semibold">{{ $h->reference_type_text }}</td>
    <td class="p-3 text-center font-bold">{{ $h->quantity_change }}</td>
    <td class="p-3 text-center">{{ $h->quantity_after }}</td>
    <td class="p-3">{{ $h->creator->name ?? 'Hệ thống' }}</td>
</tr>
@empty
<tr>
    <td colspan="6" class="p-6 text-center text-gray-500">
        Không có dữ liệu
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
