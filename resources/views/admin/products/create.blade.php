@extends('admin.layouts.admin')

@section('title','Thêm sản phẩm')

@section('content')
<div class="max-w-6xl mx-auto">

    <h1 class="text-3xl font-extrabold mb-8 text-pink-600">
        ➕ Thêm sản phẩm mới
    </h1>

    {{-- ================= LỖI ================= --}}
    @if ($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 p-4 rounded-xl mb-6">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.products.store') }}"
          method="POST"
          enctype="multipart/form-data"
          class="bg-white p-8 rounded-3xl shadow-xl space-y-8">

        @csrf

        {{-- ================= THÔNG TIN CƠ BẢN ================= --}}
        <div>
            <label class="block font-bold mb-2">Tên sản phẩm *</label>
            <input type="text"
                   name="name"
                   value="{{ old('name') }}"
                   class="w-full border rounded-xl p-4"
                   required>
        </div>

        {{-- GIÁ --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block font-bold mb-2">Giá gốc *</label>
                <input type="number"
                       name="price"
                       value="{{ old('price') }}"
                       min="0"
                       class="w-full border rounded-xl p-4"
                       required>
            </div>

            <div>
                <label class="block font-bold mb-2">Giá khuyến mãi</label>
                <input type="number"
                       name="sale_price"
                       value="{{ old('sale_price') }}"
                       min="0"
                       class="w-full border rounded-xl p-4">
            </div>
        </div>

        {{-- DANH MỤC + THƯƠNG HIỆU --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block font-bold mb-2">Danh mục *</label>
                <select name="category_id"
                        class="w-full border rounded-xl p-4"
                        required>
                    <option value="">-- Chọn danh mục --</option>
                    @foreach($categories as $c)
                        <option value="{{ $c->id }}"
                            {{ old('category_id') == $c->id ? 'selected' : '' }}>
                            {{ $c->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block font-bold mb-2">Thương hiệu</label>
                <select name="brand_id"
                        class="w-full border rounded-xl p-4">
                    <option value="">-- Không chọn --</option>
                    @foreach($brands as $b)
                        <option value="{{ $b->id }}"
                            {{ old('brand_id') == $b->id ? 'selected' : '' }}>
                            {{ $b->name }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        {{-- ================= TỒN KHO ================= --}}
        <div>
            <label class="block font-bold mb-2">Tồn kho ban đầu</label>
            <input type="number"
                   name="stock"
                   value="{{ old('stock', 0) }}"
                   min="0"
                   class="w-full border rounded-xl p-4">
            <p class="text-sm text-gray-500 mt-1">
                Tồn kho thực tế sẽ được cập nhật qua phiếu nhập kho
            </p>
        </div>

        {{-- ================= HẠN SỬ DỤNG ================= --}}
        <div class="bg-blue-50 p-5 rounded-xl">
            <p class="font-semibold text-blue-700 mb-1">
                ⏳ Hạn sử dụng
            </p>
            <p class="text-sm text-gray-700">
                Hạn sử dụng không nhập tại đây.  
                Hệ thống quản lý hạn sử dụng theo từng lô nhập kho (FIFO).
            </p>
        </div>

        {{-- ================= ẢNH ================= --}}
        <div>
            <label class="block font-bold mb-2">Ảnh chính *</label>
            <input type="file"
                   name="image"
                   accept="image/*"
                   class="block w-full"
                   required>
        </div>

        <div>
            <label class="block font-bold mb-2">
                Ảnh phụ (có thể chọn nhiều)
            </label>
            <input type="file"
                   name="gallery[]"
                   accept="image/*"
                   multiple
                   class="block w-full">
        </div>

        {{-- ================= MÔ TẢ ================= --}}
        <div>
            <label class="block font-bold mb-2">Mô tả ngắn</label>
            <textarea name="short_description"
                      rows="3"
                      class="w-full border rounded-xl p-4">{{ old('short_description') }}</textarea>
        </div>

        <div>
            <label class="block font-bold mb-2">Mô tả chi tiết</label>
            <textarea name="description"
                      rows="6"
                      class="w-full border rounded-xl p-4">{{ old('description') }}</textarea>
        </div>

        {{-- ================= TRẠNG THÁI ================= --}}
        <div class="flex items-center gap-3">
            <input type="hidden" name="status" value="0">
            <input type="checkbox"
                   name="status"
                   value="1"
                   {{ old('status',1) == 1 ? 'checked' : '' }}>
            <label class="font-bold">Hiển thị sản phẩm</label>
        </div>

        {{-- ================= ACTION ================= --}}
        <div class="flex justify-end gap-4">
            <a href="{{ route('admin.products.index') }}"
               class="px-6 py-3 rounded-xl bg-gray-300 font-bold">
                Hủy
            </a>

            <button type="submit"
                    class="px-8 py-3 rounded-xl bg-pink-600 text-white font-extrabold hover:bg-pink-700">
                💾 Lưu sản phẩm
            </button>
        </div>

    </form>
</div>
@endsection
