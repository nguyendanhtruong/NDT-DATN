@extends('admin.layouts.admin')

@section('title', 'Thêm bài viết')

@section('content')
<div class="max-w-5xl mx-auto py-8">

    {{-- TIÊU ĐỀ --}}
    <h1 class="text-3xl font-extrabold text-gray-800 mb-8">
        ✍️ Thêm bài viết mới
    </h1>

    {{-- THÔNG BÁO --}}
    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-4 rounded-xl mb-6">
            {{ session('success') }}
        </div>
    @endif

    {{-- LỖI --}}
    @if ($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 p-4 rounded-xl mb-6">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- FORM --}}
    <form method="POST"
          action="{{ route('admin.blogs.store') }}"
          enctype="multipart/form-data"
          class="bg-white p-8 rounded-3xl shadow space-y-8">

        @csrf

        {{-- TIÊU ĐỀ --}}
        <div>
            <label class="block font-semibold mb-2">
                Tiêu đề bài viết <span class="text-red-500">*</span>
            </label>
            <input type="text"
                   name="title"
                   value="{{ old('title') }}"
                   placeholder="Nhập tiêu đề bài viết"
                   class="w-full border rounded-xl px-4 py-2 focus:ring focus:ring-pink-200">
        </div>

        {{-- MÔ TẢ NGẮN --}}
        <div>
            <label class="block font-semibold mb-2">Mô tả ngắn</label>
            <textarea name="short_description"
                      rows="3"
                      placeholder="Mô tả ngắn cho bài viết"
                      class="w-full border rounded-xl px-4 py-2 focus:ring focus:ring-pink-200">{{ old('short_description') }}</textarea>
        </div>

        {{-- ẢNH --}}
        <div>
            <label class="block font-semibold mb-2">Ảnh đại diện</label>
            <input type="file"
                   name="image"
                   class="block w-full text-sm text-gray-600">
        </div>

        {{-- NỘI DUNG --}}
        <div>
            <label class="block font-semibold mb-2">
                Nội dung <span class="text-red-500">*</span>
            </label>
            <textarea name="content"
                      rows="10"
                      placeholder="Nhập nội dung bài viết..."
                      class="w-full border rounded-xl px-4 py-2 focus:ring focus:ring-pink-200">{{ old('content') }}</textarea>
        </div>

        {{-- TRẠNG THÁI --}}
        <div>
            <label class="block font-semibold mb-2">Trạng thái</label>
            <select name="status"
                    class="border rounded-xl px-4 py-2">
                <option value="1" {{ old('status',1) == 1 ? 'selected' : '' }}>
                    Hiển thị
                </option>
                <option value="0" {{ old('status') == 0 ? 'selected' : '' }}>
                    Ẩn
                </option>
            </select>
        </div>

        {{-- NÚT --}}
        <div class="flex gap-4">
            <button type="submit"
                    class="bg-pink-600 hover:bg-pink-700 text-white px-8 py-3 rounded-xl">
                💾 Lưu bài viết
            </button>

            <a href="{{ route('admin.blogs.index') }}"
               class="bg-gray-200 hover:bg-gray-300 px-8 py-3 rounded-xl">
                ⬅ Quay lại
            </a>
        </div>

    </form>
</div>
@endsection
