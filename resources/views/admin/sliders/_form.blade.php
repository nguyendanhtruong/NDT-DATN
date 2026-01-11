@if ($errors->any())
<div class="bg-red-100 text-red-700 p-4 rounded mb-4">
    <ul class="list-disc pl-5">
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<form method="POST"
      action="{{ $action }}"
      enctype="multipart/form-data"
      class="bg-white p-6 rounded shadow space-y-4">
    @csrf
    @if($method === 'PUT')
        @method('PUT')
    @endif

    <input type="text" name="title"
           value="{{ old('title', $slider->title ?? '') }}"
           placeholder="Tiêu đề"
           class="w-full border px-3 py-2 rounded">

    <input type="text" name="subtitle"
           value="{{ old('subtitle', $slider->subtitle ?? '') }}"
           placeholder="Phụ đề"
           class="w-full border px-3 py-2 rounded">

    @if(isset($slider))
        <img src="{{ asset('storage/'.$slider->image) }}"
             class="w-64 rounded">
    @endif

    <input type="file" name="image">

    <input type="text" name="link"
           value="{{ old('link', $slider->link ?? '') }}"
           placeholder="Link"
           class="w-full border px-3 py-2 rounded">

    <input type="number" name="sort_order"
           value="{{ old('sort_order', $slider->sort_order ?? 0) }}"
           class="w-full border px-3 py-2 rounded">

    <select name="status" class="border px-3 py-2 rounded">
        <option value="1" {{ old('status', $slider->status ?? 1) == 1 ? 'selected' : '' }}>
            Hiển thị
        </option>
        <option value="0" {{ old('status', $slider->status ?? 1) == 0 ? 'selected' : '' }}>
            Ẩn
        </option>
    </select>

    <button class="bg-pink-600 text-white px-6 py-2 rounded">
        Lưu
    </button>
</form>
