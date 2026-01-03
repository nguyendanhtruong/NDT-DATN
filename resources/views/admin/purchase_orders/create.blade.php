@extends('admin.layouts.admin')
@section('title','Tạo phiếu nhập')

@section('content')

<h1 class="text-3xl font-bold mb-6">Tạo phiếu nhập</h1>

<form method="POST"
      action="{{ route('admin.purchase-orders.store') }}"
      class="bg-white p-8 rounded-xl shadow space-y-6">
@csrf

<select name="supplier_id" class="input" required>
    <option value="">-- Nhà cung cấp --</option>
    @foreach($suppliers as $s)
        <option value="{{ $s->id }}">{{ $s->name }}</option>
    @endforeach
</select>

<input type="date" name="import_date" class="input" required>

<hr>

@foreach($products as $i => $p)
<div class="grid grid-cols-4 gap-4">
    <input type="hidden" name="products[]" value="{{ $p->id }}">
    <div class="col-span-2">{{ $p->name }}</div>
    <input name="quantities[]" type="number" min="0" class="input" placeholder="Số lượng">
    <input name="prices[]" type="number" min="0" class="input" placeholder="Giá nhập">
</div>
@endforeach

<textarea name="note" class="input" placeholder="Ghi chú"></textarea>

<button class="bg-pink-600 text-white font-bold px-8 py-3 rounded-lg">
    Nhập kho
</button>
</form>

@endsection
