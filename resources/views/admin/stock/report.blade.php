@extends('admin.layouts.admin')
@section('title','Báo cáo kho')

@section('content')

<h1 class="text-2xl font-bold mb-6">📊 Báo cáo kho theo ngày / giờ</h1>

<form class="flex gap-4 mb-6">
    <input type="date" name="date" value="{{ $date }}" class="border px-3 py-2">
    <button class="bg-blue-600 text-white px-4 py-2 rounded">Xem</button>
</form>

<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
    <div class="bg-green-100 p-4 font-bold">Nhập: {{ $daily['import'] ?? 0 }}</div>
    <div class="bg-red-100 p-4 font-bold">Bán: {{ abs($daily['sale'] ?? 0) }}</div>
    <div class="bg-blue-100 p-4 font-bold">Hoàn: {{ $daily['return'] ?? 0 }}</div>
</div>

<div class="bg-white shadow rounded overflow-x-auto">
<table class="w-full text-sm">
<thead class="bg-gray-100">
<tr>
    <th class="p-3">Giờ</th>
    <th class="p-3">Loại</th>
    <th class="p-3 text-center">SL</th>
</tr>
</thead>
<tbody>
@foreach($hourly as $r)
<tr class="border-t">
    <td class="p-3">{{ str_pad($r->hour,2,'0',STR_PAD_LEFT) }}:00</td>
    <td class="p-3 font-semibold">{{ $r->reference_type }}</td>
    <td class="p-3 text-center">{{ $r->total }}</td>
</tr>
@endforeach
</tbody>
</table>
</div>

@endsection
