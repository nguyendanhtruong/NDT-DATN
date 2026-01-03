@extends('admin.layouts.admin')
@section('title','Nhà cung cấp')

@section('content')

<h1 class="text-3xl font-bold mb-6">
    {{ isset($supplier) ? 'Cập nhật' : 'Thêm' }} nhà cung cấp
</h1>

<form method="POST"
      action="{{ isset($supplier)
        ? route('admin.suppliers.update',$supplier)
        : route('admin.suppliers.store') }}"
      class="bg-white p-8 rounded-xl shadow space-y-6">

    @csrf
    @if(isset($supplier)) @method('PUT') @endif

    <input name="name" class="input"
           placeholder="Tên nhà cung cấp"
           value="{{ old('name',$supplier->name ?? '') }}" required>

    <input name="code" class="input"
           placeholder="Mã NCC"
           value="{{ old('code',$supplier->code ?? '') }}">

    <input name="contact_person" class="input"
           placeholder="Người liên hệ"
           value="{{ old('contact_person',$supplier->contact_person ?? '') }}">

    <input name="phone" class="input"
           placeholder="Điện thoại"
           value="{{ old('phone',$supplier->phone ?? '') }}">

    <input name="email" class="input"
           placeholder="Email"
           value="{{ old('email',$supplier->email ?? '') }}">

    <textarea name="address" class="input"
              placeholder="Địa chỉ">{{ old('address',$supplier->address ?? '') }}</textarea>

    <textarea name="note" class="input"
              placeholder="Ghi chú">{{ old('note',$supplier->note ?? '') }}</textarea>

    <select name="status" class="input">
        <option value="1" {{ old('status',$supplier->status ?? 1)==1?'selected':'' }}>
            Hoạt động
        </option>
        <option value="0" {{ old('status',$supplier->status ?? 1)==0?'selected':'' }}>
            Ẩn
        </option>
    </select>

    <button class="bg-pink-600 text-white font-bold px-8 py-3 rounded-lg">
        Lưu
    </button>
</form>

@endsection

