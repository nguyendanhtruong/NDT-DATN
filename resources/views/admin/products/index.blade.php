@extends('admin.layouts.admin')
@section('title','Danh sách sản phẩm')

@section('content')

{{-- TIÊU ĐỀ --}}
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold">Sản phẩm</h1>

    <a href="{{ route('admin.products.create') }}"
       class="bg-pink-600 text-white px-4 py-2 rounded-lg">
        + Thêm sản phẩm
    </a>
</div>

{{-- FORM TÌM KIẾM + LỌC --}}
<form method="GET"
      class="bg-white p-4 rounded-xl shadow mb-6 grid grid-cols-1 md:grid-cols-6 gap-4">

    <input type="text"
           name="keyword"
           value="{{ request('keyword') }}"
           placeholder="Tên sản phẩm..."
           class="border rounded px-3 py-2">

    <select name="category_id" class="border rounded px-3 py-2">
        <option value="">-- Danh mục --</option>
        @foreach($categories as $cat)
            <option value="{{ $cat->id }}" @selected(request('category_id')==$cat->id)>
                {{ $cat->name }}
            </option>
        @endforeach
    </select>

    <select name="brand_id" class="border rounded px-3 py-2">
        <option value="">-- Thương hiệu --</option>
        @foreach($brands as $brand)
            <option value="{{ $brand->id }}" @selected(request('brand_id')==$brand->id)>
                {{ $brand->name }}
            </option>
        @endforeach
    </select>

    <select name="status" class="border rounded px-3 py-2">
        <option value="">-- Trạng thái --</option>
        <option value="1" @selected(request('status')==='1')>Hiển thị</option>
        <option value="0" @selected(request('status')==='0')>Ẩn</option>
    </select>

    <div class="flex gap-2 col-span-2">
        <button class="bg-pink-600 text-white px-4 py-2 rounded">
            Lọc
        </button>

        <a href="{{ route('admin.products.index') }}"
           class="px-4 py-2 border rounded">
            Reset
        </a>
    </div>
</form>

{{-- BẢNG --}}
<table class="w-full bg-white rounded-xl overflow-hidden shadow">
    <thead class="bg-gray-100">
    <tr class="text-left">
        <th class="p-3">Ảnh</th>
        <th class="p-3">Tên</th>
        <th class="p-3">Danh mục</th>
        <th class="p-3">Giá</th>
        <th class="p-3 text-center">Kho</th>
        <th class="p-3 text-center">Hạn SD</th>
        <th class="p-3 text-center">Trạng thái</th>
        <th class="p-3 text-right">Hành động</th>
    </tr>
    </thead>

    <tbody>
    @forelse($products as $product)
        <tr class="border-t hover:bg-gray-50">

            {{-- ẢNH --}}
            <td class="p-3">
                <img src="{{ $product->image_url }}"
                     class="w-20 h-20 object-cover rounded">
            </td>

            {{-- TÊN --}}
            <td class="p-3 font-semibold">
                {{ $product->name }}

                @if($product->images->count())
                    <div class="flex gap-1 mt-2">
                        @foreach($product->images as $img)
                            <img src="{{ asset('uploads/products/gallery/'.$img->image) }}"
                                 class="w-9 h-9 object-cover rounded border">
                        @endforeach
                    </div>
                @endif
            </td>

            {{-- DANH MỤC --}}
            <td class="p-3">
                {{ $product->category->name ?? '-' }}
            </td>

            {{-- GIÁ --}}
            <td class="p-3">
                <span class="font-bold text-pink-600">
                    {{ number_format($product->display_price) }} ₫
                </span>
            </td>

            {{-- KHO --}}
            <td class="p-3 text-center">
                @if($product->stock <= 0)
                    <span class="text-red-600 font-semibold">Hết hàng</span>
                @elseif($product->stock <= 5)
                    <span class="text-yellow-600 font-semibold">
                        {{ $product->stock }}
                    </span>
                @else
                    {{ $product->stock }}
                @endif
            </td>

            {{-- HẠN SỬ DỤNG --}}
            <td class="p-3 text-center">
                @if($product->expiry_status === 'Hết hạn')
                    <span class="px-2 py-1 text-xs bg-red-100 text-red-700 rounded">
                        ❌ Hết hạn
                    </span>
                @elseif($product->expiry_status === 'Sắp hết hạn')
                    <span class="px-2 py-1 text-xs bg-yellow-100 text-yellow-700 rounded">
                        ⚠️ {{ $product->expiry_days_left }} ngày
                    </span>
                @elseif($product->expiry_status === 'Còn hạn')
                    <span class="px-2 py-1 text-xs bg-green-100 text-green-700 rounded">
                        ✔ {{ optional($product->nearest_expiry)->format('d/m/Y') }}
                    </span>
                @else
                    <span class="text-gray-500 text-xs">—</span>
                @endif
            </td>

            {{-- TRẠNG THÁI --}}
            <td class="p-3 text-center">
                @if($product->status)
                    <span class="px-2 py-1 text-xs bg-green-100 text-green-700 rounded">
                        Hiển thị
                    </span>
                @else
                    <span class="px-2 py-1 text-xs bg-red-100 text-red-700 rounded">
                        Ẩn
                    </span>
                @endif
            </td>

            {{-- HÀNH ĐỘNG --}}
            <td class="p-3 text-right whitespace-nowrap">
                <a href="{{ route('admin.products.edit',$product) }}"
                   class="text-blue-600 hover:underline mr-3">
                    Sửa
                </a>

                <form method="POST"
                      action="{{ route('admin.products.destroy',$product) }}"
                      class="inline">
                    @csrf
                    @method('DELETE')
                    <button onclick="return confirm('Xóa sản phẩm này?')"
                            class="text-red-600 hover:underline">
                        Xóa
                    </button>
                </form>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="8" class="p-6 text-center text-gray-500">
                Không có sản phẩm nào
            </td>
        </tr>
    @endforelse
    </tbody>
</table>

{{-- PHÂN TRANG --}}
<div class="mt-6">
    {{ $products->links() }}
</div>

@endsection
