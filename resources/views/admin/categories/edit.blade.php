@extends('admin.layouts.admin')
@section('title','Cập nhật danh mục')

@section('content')
<h1 class="text-3xl font-extrabold mb-8 text-gray-800">
    ✏️ Cập nhật danh mục
</h1>

<form method="POST"
      action="{{ route('admin.categories.update',$category->id) }}"
      class="max-w-3xl bg-white p-10 rounded-3xl shadow-xl space-y-6">
@csrf
@method('PUT')

<div>
    <label class="block font-bold mb-2">Tên danh mục</label>
    <input name="name"
           value="{{ $category->name }}"
           required
           class="w-full border-2 rounded-xl p-4 focus:border-pink-500">
</div>

<div>
    <label class="block font-bold mb-2">Mô tả</label>
    <textarea name="description"
              rows="4"
              class="w-full border-2 rounded-xl p-4">{{ $category->description }}</textarea>
</div>

<div>
    <label class="block font-bold mb-2">Trạng thái</label>
    <select name="status"
            class="w-full border-2 rounded-xl p-4">
        <option value="1" {{ $category->status ? 'selected' : '' }}>Hiển thị</option>
        <option value="0" {{ !$category->status ? 'selected' : '' }}>Ẩn</option>
    </select>
</div>

<div class="flex gap-4 pt-4">
    <button class="bg-pink-600 hover:bg-pink-700 text-white font-bold px-8 py-4 rounded-xl shadow">
        Cập nhật
    </button>

    <a href="{{ route('admin.categories.index') }}"
       class="bg-gray-200 hover:bg-gray-300 px-8 py-4 rounded-xl font-bold">
        Hủy
    </a>
</div>
</form>
@endsection
