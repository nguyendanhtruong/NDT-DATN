@extends('layouts.client')

@section('title', 'Sản phẩm - BeautyShop')

@section('content')

<!-- TIÊU ĐỀ TRANG SHOP -->
<div class="text-center mb-12">
    <h1 class="text-5xl font-extrabold text-gray-800 mb-4">
        Tất cả sản phẩm
    </h1>
    <p class="text-xl text-gray-600">
        Mỹ phẩm chính hãng – chỉ bán sản phẩm còn hạn sử dụng
    </p>
</div>

<!-- FORM TÌM KIẾM & LỌC -->
<form method="GET" action="{{ route('shop') }}"
      class="bg-white rounded-2xl shadow-lg p-8 mb-12">

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

        <!-- TÌM KIẾM -->
        <div>
            <label class="block text-sm font-bold text-gray-700 mb-2">
                Tìm kiếm sản phẩm
            </label>
            <input type="text"
                   name="keyword"
                   value="{{ request('keyword') }}"
                   placeholder="Nhập tên sản phẩm..."
                   class="w-full border rounded-lg px-4 py-3 focus:ring-2 focus:ring-pink-500">
        </div>

        <!-- DANH MỤC -->
        <div>
            <label class="block text-sm font-bold text-gray-700 mb-2">
                Danh mục
            </label>
            <select name="category"
                    class="w-full border rounded-lg px-4 py-3 focus:ring-2 focus:ring-pink-500">
                <option value="">Tất cả danh mục</option>
                @foreach($categories as $c)
                    <option value="{{ $c->id }}"
                        {{ request('category') == $c->id ? 'selected' : '' }}>
                        {{ $c->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- THƯƠNG HIỆU -->
        <div>
            <label class="block text-sm font-bold text-gray-700 mb-2">
                Thương hiệu
            </label>
            <select name="brand"
                    class="w-full border rounded-lg px-4 py-3 focus:ring-2 focus:ring-pink-500">
                <option value="">Tất cả thương hiệu</option>
                @foreach($brands as $b)
                    <option value="{{ $b->id }}"
                        {{ request('brand') == $b->id ? 'selected' : '' }}>
                        {{ $b->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- NÚT LỌC -->
        <div class="flex items-end">
            <button type="submit"
                    class="w-full bg-pink-600 hover:bg-pink-700 text-white font-bold py-3 rounded-lg shadow">
                🔍 Tìm kiếm & Lọc
            </button>
        </div>
    </div>

    @if(request()->hasAny(['keyword', 'category', 'brand']))
        <div class="mt-6 text-center">
            <a href="{{ route('shop') }}"
               class="text-pink-600 hover:underline font-medium">
                ✖ Xóa bộ lọc
            </a>
        </div>
    @endif
</form>

<!-- THỐNG KÊ -->
@if($products->count())
    <div class="mb-8 text-right text-gray-600">
        Hiển thị {{ $products->firstItem() }} – {{ $products->lastItem() }}
        / {{ $products->total() }} sản phẩm
    </div>
@endif

<!-- GRID SẢN PHẨM -->
<div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8 mb-16">

    @forelse($products as $product)

        <div class="relative">
            {{-- CARD SẢN PHẨM --}}
            @include('client.components.product-card', [
                'product' => $product
            ])

            {{-- BADGE HẠN SỬ DỤNG --}}
            @if($product->expiry_status === 'Sắp hết hạn')
                <span class="absolute top-3 left-3
                             bg-yellow-400 text-black
                             text-xs font-bold px-2 py-1 rounded">
                    ⏰ Sắp hết hạn
                </span>
            @elseif($product->expiry_status === 'Còn hạn')
                <span class="absolute top-3 left-3
                             bg-green-600 text-white
                             text-xs font-bold px-2 py-1 rounded">
                    ✔ Còn hạn
                </span>
            @endif
        </div>

    @empty
        <div class="col-span-full text-center py-20">
            <p class="text-2xl text-gray-600 mb-6">
                Không có sản phẩm còn hạn phù hợp 😔
            </p>
            <a href="{{ route('shop') }}"
               class="bg-pink-600 hover:bg-pink-700 text-white font-bold px-8 py-4 rounded-full shadow">
                Xem tất cả sản phẩm
            </a>
        </div>
    @endforelse

</div>

<!-- PHÂN TRANG -->
<div class="flex justify-center">
    {{ $products->appends(request()->query())->links('pagination::tailwind') }}
</div>

@endsection
