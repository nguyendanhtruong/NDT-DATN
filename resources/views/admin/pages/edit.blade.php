@extends('admin.layouts.admin')

@section('title','Sửa trang')

@section('content')
<h1 class="text-2xl font-bold mb-6">✏️ Sửa trang</h1>

@if(session('success'))
    <div class="mb-4 bg-green-100 text-green-700 p-3 rounded">
        {{ session('success') }}
    </div>
@endif

<form action="{{ route('admin.pages.update', $page) }}"
      method="POST"
      enctype="multipart/form-data"
      class="bg-white p-6 rounded-xl shadow space-y-6">
    @csrf
    @method('PUT')

    <div>
        <label class="font-semibold">Tiêu đề</label>
        <input type="text" name="title"
               value="{{ $page->title }}"
               class="w-full border p-3 rounded"
               required>
    </div>

    <div>
        <label class="font-semibold">Ảnh đại diện</label>
        @if($page->image)
            <img src="{{ asset('storage/'.$page->image) }}"
                 class="w-40 mb-3 rounded">
        @endif
        <input type="file" name="image"
               class="w-full border p-2 rounded">
    </div>

    <div>
        <label class="font-semibold">Nội dung</label>
        <textarea name="content" rows="8"
                  class="w-full border p-3 rounded"
                  required>{{ $page->content }}</textarea>
    </div>

    <div>
        <label class="font-semibold">Trạng thái</label>
        <select name="status" class="border p-3 rounded">
            <option value="1" @selected($page->status==1)>Hiển thị</option>
            <option value="0" @selected($page->status==0)>Ẩn</option>
        </select>
    </div>

    <div class="text-right">
        <button class="bg-pink-600 text-white px-6 py-3 rounded-lg">
            💾 Cập nhật
        </button>
    </div>
</form>
@endsection
