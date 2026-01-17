@extends('admin.layouts.admin')
@section('title','Thêm trang')

@section('content')
<h1 class="text-2xl font-bold mb-6">➕ Thêm trang tĩnh</h1>

<form method="POST" action="{{ route('admin.pages.store') }}"
      enctype="multipart/form-data"
      class="bg-white p-8 rounded-xl shadow space-y-6">
@csrf

<div>
    <label class="font-semibold">Tiêu đề trang</label>
    <input name="title" class="w-full border p-3 rounded">
</div>

<div>
    <label class="font-semibold">Ảnh banner</label>
    <input type="file" name="image" class="w-full border p-3 rounded">
</div>

<hr>

<h2 class="font-bold text-lg">Nội dung hiển thị</h2>

<div>
    <label class="font-semibold">Nhãn nhỏ</label>
    <input name="subtitle" placeholder="VỀ CHÚNG TÔI"
           class="w-full border p-3 rounded">
</div>

<div>
    <label class="font-semibold">Tiêu đề lớn</label>
    <input name="heading"
           class="w-full border p-3 rounded">
</div>

<div>
    <label class="font-semibold">Mô tả chính</label>
    <textarea name="description" rows="5"
              class="w-full border p-3 rounded"></textarea>
</div>

<hr>
<h2 class="font-bold text-lg">Điểm nổi bật</h2>

@for($i=0;$i<3;$i++)
<div class="border p-4 rounded">
    <input name="features[{{$i}}][icon]"
           placeholder="icon (heart, shield...)"
           class="w-full border p-2 rounded mb-2">

    <input name="features[{{$i}}][title]"
           placeholder="Tiêu đề"
           class="w-full border p-2 rounded mb-2">

    <textarea name="features[{{$i}}][desc]"
              placeholder="Mô tả"
              class="w-full border p-2 rounded"></textarea>
</div>
@endfor

<div>
    <label class="font-semibold">Trạng thái</label>
    <select name="status" class="border p-3 rounded">
        <option value="1">Hiển thị</option>
        <option value="0">Ẩn</option>
    </select>
</div>

<button class="bg-pink-600 text-white px-6 py-3 rounded">
    Lưu trang
</button>

</form>
@endsection
