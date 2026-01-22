@extends('admin.layouts.admin')

@section('title','Cập nhật sản phẩm')

@section('content')

<h1 class="text-3xl font-extrabold mb-8 text-pink-600">
    ✏️ Cập nhật sản phẩm
</h1>

{{-- ================= THÔNG BÁO ================= --}}
@if(session('success'))
    <div class="bg-green-100 text-green-700 p-4 rounded-xl mb-6">
        {{ session('success') }}
    </div>
@endif

@if ($errors->any())
    <div class="bg-red-100 border border-red-400 text-red-700 p-4 rounded-xl mb-6">
        <ul class="list-disc pl-5">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST"
      action="{{ route('admin.products.update', $product->id) }}"
      enctype="multipart/form-data"
      class="bg-white p-8 rounded-3xl shadow-xl space-y-8">

    @csrf
    @method('PUT')

    {{-- ================= THÔNG TIN CƠ BẢN ================= --}}
    <div>
        <label class="block font-bold mb-2">Tên sản phẩm *</label>
        <input type="text"
               name="name"
               value="{{ old('name', $product->name) }}"
               class="w-full border rounded-xl p-4"
               required>
    </div>

    {{-- GIÁ --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <label class="block font-bold mb-2">Giá gốc *</label>
            <input type="number"
                   name="price"
                   value="{{ old('price', $product->price) }}"
                   min="0"
                   class="w-full border rounded-xl p-4"
                   required>
        </div>

        <div>
            <label class="block font-bold mb-2">Giá khuyến mãi</label>
            <input type="number"
                   name="sale_price"
                   value="{{ old('sale_price', $product->sale_price) }}"
                   min="0"
                   class="w-full border rounded-xl p-4">
        </div>
    </div>

    {{-- KHO --}}
    <div>
        <label class="block font-bold mb-2">Tồn kho hiện tại</label>
        <input type="number"
               value="{{ $product->stock }}"
               disabled
               class="w-full border rounded-xl p-4 bg-gray-100">
        <p class="text-sm text-gray-500 mt-1">
            Tồn kho được cập nhật tự động từ nhập kho & bán hàng
        </p>
    </div>

    {{-- DANH MỤC + THƯƠNG HIỆU --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <label class="block font-bold mb-2">Danh mục *</label>
            <select name="category_id"
                    class="w-full border rounded-xl p-4"
                    required>
                @foreach($categories as $c)
                    <option value="{{ $c->id }}"
                        {{ old('category_id', $product->category_id) == $c->id ? 'selected' : '' }}>
                        {{ $c->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block font-bold mb-2">Thương hiệu</label>
            <select name="brand_id"
                    class="w-full border rounded-xl p-4">
                <option value="">-- Không --</option>
                @foreach($brands as $b)
                    <option value="{{ $b->id }}"
                        {{ old('brand_id', $product->brand_id) == $b->id ? 'selected' : '' }}>
                        {{ $b->name }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>

    {{-- ================= HẠN SỬ DỤNG (READ ONLY) ================= --}}
    <div class="bg-blue-50 p-6 rounded-xl">
        <h3 class="font-bold mb-3 text-blue-700">
            ⏳ Thông tin hạn sử dụng (theo lô nhập)
        </h3>

        @if($product->expiry_status === 'Hết hạn')
            <span class="px-3 py-2 bg-red-100 text-red-700 rounded font-semibold">
                ❌ Sản phẩm đã hết hạn
            </span>
        @elseif($product->expiry_status === 'Sắp hết hạn')
            <span class="px-3 py-2 bg-yellow-100 text-yellow-700 rounded font-semibold">
                ⚠️ Còn {{ $product->expiry_days_left }} ngày
            </span>
        @elseif($product->expiry_status === 'Còn hạn')
            <span class="px-3 py-2 bg-green-100 text-green-700 rounded font-semibold">
                ✔ Hạn gần nhất: {{ optional($product->nearest_expiry)->format('d/m/Y') }}
            </span>
        @else
            <span class="text-gray-500 italic">
                Chưa có dữ liệu hạn sử dụng
            </span>
        @endif

        <p class="text-sm text-gray-600 mt-2">
            Hạn sử dụng được quản lý theo từng lô nhập kho (FIFO)
        </p>
    </div>

    {{-- ================= ẢNH ================= --}}
    <div>
        <label class="block font-bold mb-2">Ảnh chính</label>
        <div class="flex items-center gap-6">
            <img src="{{ $product->image_url }}"
                 class="w-32 h-32 object-cover rounded-xl border">
            <input type="file" name="image" accept="image/*">
        </div>
    </div>

    <div>
        <label class="block font-bold mb-2">Thêm ảnh phụ</label>
        <input type="file" name="gallery[]" multiple accept="image/*">
    </div>

    {{-- MÔ TẢ --}}
    <div>
        <label class="block font-bold mb-2">Mô tả ngắn</label>
        <textarea name="short_description"
                  rows="3"
                  class="w-full border rounded-xl p-4">{{ old('short_description', $product->short_description) }}</textarea>
    </div>

    <div>
        <label class="block font-bold mb-2">Mô tả chi tiết</label>
        <textarea name="description"
                  rows="6"
                  class="w-full border rounded-xl p-4">{{ old('description', $product->description) }}</textarea>
    </div>

    {{-- TRẠNG THÁI --}}
    <div class="flex items-center gap-3">
        <input type="hidden" name="status" value="0">
        <label class="flex items-center gap-2 font-bold">
            <input type="checkbox"
                   name="status"
                   value="1"
                   {{ old('status', $product->status) == 1 ? 'checked' : '' }}>
            Hiển thị sản phẩm
        </label>
    </div>

    {{-- BUTTON --}}
    <div class="flex gap-4">
        <button type="submit"
                class="bg-pink-600 text-white px-8 py-3 rounded-xl font-bold hover:bg-pink-700">
            💾 Lưu thay đổi
        </button>

        <a href="{{ route('admin.products.index') }}"
           class="px-8 py-3 rounded-xl border font-bold">
            Quay lại
        </a>
    </div>

</form>

{{-- ================= ẢNH PHỤ HIỆN TẠI ================= --}}
<div class="bg-white p-8 rounded-3xl shadow-xl mt-10">
    <h2 class="text-xl font-bold mb-4">Ảnh phụ hiện tại</h2>

    <div class="flex flex-wrap gap-4">
        @foreach($product->images as $img)
            <div class="relative">
                <img src="{{ asset('uploads/products/gallery/'.$img->image) }}"
                     class="w-24 h-24 object-cover rounded border">

                <form method="POST"
                      action="{{ route('admin.products.images.destroy', $img->id) }}"
                      class="absolute -top-2 -right-2">
                    @csrf
                    @method('DELETE')
                    <button onclick="return confirm('Xóa ảnh này?')"
                            class="bg-red-600 text-white text-xs px-2 py-1 rounded-full">
                        ✕
                    </button>
                </form>
            </div>
        @endforeach
    </div>
</div>

@endsection
