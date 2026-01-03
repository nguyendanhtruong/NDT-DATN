@extends('admin.layouts.admin')
@section('title','Cập nhật thương hiệu')

@section('content')
<h1 class="text-3xl font-extrabold mb-8 text-gray-800">
    ✏️ Cập nhật thương hiệu
</h1>

<form method="POST"
      action="{{ route('admin.brands.update',$brand->id) }}"
      class="max-w-3xl bg-white p-10 rounded-3xl shadow-xl space-y-6">
@csrf
@method('PUT')

<div>
    <label class="block font-bold mb-2">Tên thương hiệu</label>
    <input name="name"
           value="{{ $brand->name }}"
           required
           class="w-full border-2 rounded-xl p-4 focus:border-pink-500">
</div>

<div>
    <label class="block font-bold mb-2">Xuất xứ</label>
    <input name="origin"
           value="{{ $brand->origin }}"
           class="w-full border-2 rounded-xl p-4">
</div>

<div>
    <label class="block font-bold mb-2">Website</label>
    <input name="website"
           value="{{ $brand->website }}"
           class="w-full border-2 rounded-xl p-4">
</div>

<div>
    <label class="block font-bold mb-2">Mô tả</label>
    <textarea name="description"
              rows="4"
              class="w-full border-2 rounded-xl p-4">{{ $brand->description }}</textarea>
</div>

<div>
    <label class="block font-bold mb-2">Trạng thái</label>
    <select name="status"
            class="w-full border-2 rounded-xl p-4">
        <option value="1" {{ $brand->status ? 'selected' : '' }}>Hiển thị</option>
        <option value="0" {{ !$brand->status ? 'selected' : '' }}>Ẩn</option>
    </select>
</div>

<div class="flex gap-4 pt-4">
    <button class="bg-pink-600 hover:bg-pink-700 text-white font-bold px-8 py-4 rounded-xl shadow">
        Cập nhật
    </button>

    <a href="{{ route('admin.brands.index') }}"
       class="bg-gray-200 hover:bg-gray-300 px-8 py-4 rounded-xl font-bold">
        Hủy
    </a>
</div>
</form>
@endsection
