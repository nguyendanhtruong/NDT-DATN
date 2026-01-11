@extends('admin.layouts.admin')

@section('title','Thêm trang')

@section('content')
<h1 class="text-2xl font-bold mb-6">➕ Thêm trang mới</h1>

<form action="{{ route('admin.pages.store') }}"
      method="POST"
      enctype="multipart/form-data"
      class="bg-white p-6 rounded-xl shadow space-y-6">
    @csrf

    <div>
        <label class="font-semibold">Tiêu đề</label>
        <input type="text" name="title"
               class="w-full border p-3 rounded"
               required>
    </div>

    <div>
        <label class="font-semibold">Ảnh đại diện</label>
        <input type="file" name="image"
               class="w-full border p-2 rounded">
    </div>

    <div>
        <label class="font-semibold">Nội dung</label>
        <textarea name="content" rows="8"
                  class="w-full border p-3 rounded"
                  required></textarea>
    </div>

    <div>
        <label class="font-semibold">Trạng thái</label>
        <select name="status" class="border p-3 rounded">
            <option value="1">Hiển thị</option>
            <option value="0">Ẩn</option>
        </select>
    </div>

    <div class="text-right">
        <button class="bg-pink-600 text-white px-6 py-3 rounded-lg">
            💾 Lưu trang
        </button>
    </div>
</form>
@endsection
