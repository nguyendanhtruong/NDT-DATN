@extends('admin.layouts.admin')

@section('title','Sửa trang')

@section('content')

<h1 class="text-2xl font-bold mb-6">✏️ Sửa trang</h1>

@if(session('success'))
    <div class="bg-green-100 text-green-700 p-4 rounded mb-6">
        {{ session('success') }}
    </div>
@endif

<form method="POST"
      action="{{ route('admin.pages.update',$page) }}"
      enctype="multipart/form-data"
      class="bg-white p-6 rounded-xl shadow space-y-6">
@csrf
@method('PUT')

{{-- TIÊU ĐỀ --}}
<div>
    <label class="font-semibold">Tiêu đề</label>
    <input type="text"
           name="title"
           value="{{ old('title',$page->title) }}"
           class="w-full border rounded px-4 py-2">
</div>

{{-- ẢNH CHÍNH --}}
<div>
    <label class="font-semibold">Ảnh banner</label>

    @if($page->image)
        <img src="{{ asset('storage/'.$page->image) }}"
             class="w-48 rounded-xl mb-3">
    @endif

    <input type="file" name="image"
           class="w-full border rounded px-4 py-2">
</div>

{{-- NỘI DUNG GỐC (KHÔNG GALLERY) --}}
<div>
    <label class="font-semibold">Nội dung</label>
    <textarea name="content" rows="8"
              class="w-full border rounded px-4 py-2">
{{ old('content', preg_replace('/<hr>.*$/s', '', $page->content)) }}
    </textarea>
</div>

{{-- ẢNH PHỤ --}}
<div>
    <label class="font-semibold">Ảnh phụ (chọn nhiều)</label>
    <input type="file" name="images[]" multiple
           class="w-full border rounded px-4 py-2">
</div>

{{-- TRẠNG THÁI --}}
<div>
    <label class="font-semibold">Trạng thái</label>
    <select name="status" class="border rounded px-4 py-2">
        <option value="1" {{ $page->status==1?'selected':'' }}>Hiển thị</option>
        <option value="0" {{ $page->status==0?'selected':'' }}>Ẩn</option>
    </select>
</div>

<button class="px-6 py-2 bg-pink-600 text-white rounded">
    💾 Lưu thay đổi
</button>

</form>

@endsection
