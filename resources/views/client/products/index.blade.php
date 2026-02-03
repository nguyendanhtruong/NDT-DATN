@extends('layouts.client')

@section('title','Sản phẩm - Truongcosmetics')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-10">

{{-- ===================================================== --}}
{{-- ================= SLIDER TRANG CHỦ ================= --}}
{{-- ===================================================== --}}
@if($sliders->count())
<div class="relative w-full h-[420px] rounded-3xl overflow-hidden mb-20 shadow-lg">
    <div id="slider" class="flex transition-transform duration-700 ease-in-out">
        @foreach($sliders as $slider)
            <a href="{{ $slider->link ?? '#' }}"
               class="w-full h-[420px] flex-shrink-0 relative">
                <img src="{{ $slider->image_url }}"
                     class="w-full h-full object-cover"
                     alt="{{ $slider->title }}">

                @if($slider->title || $slider->subtitle)
                <div class="absolute inset-0 bg-black/40 flex items-center">
                    <div class="ml-16 text-white max-w-xl">
                        <h1 class="text-5xl font-extrabold mb-4">
                            {{ $slider->title }}
                        </h1>
                        <p class="text-xl mb-6">
                            {{ $slider->subtitle }}
                        </p>
                        <span class="inline-block bg-pink-600 px-8 py-4
                                     rounded-full font-bold shadow">
                            Mua ngay →
                        </span>
                    </div>
                </div>
                @endif
            </a>
        @endforeach
    </div>
</div>
@endif

{{-- ===================================================== --}}
{{-- ================= LAYOUT CHÍNH ====================== --}}
{{-- ===================================================== --}}
<div class="grid grid-cols-1 lg:grid-cols-4 gap-8">

{{-- ===================================================== --}}
{{-- ================= FILTER SIDEBAR ==================== --}}
{{-- ===================================================== --}}
<aside
    x-data="{
        openBox:
            {{ request('category') ? "'category'" :
               (request('brand') ? "'brand'" : 'null') }}
    }"
>
<form method="GET" action="{{ route('shop') }}"
      class="bg-white p-6 rounded-2xl shadow space-y-6 sticky top-6">

    {{-- 🔍 TÌM KIẾM --}}
    <div>
    
        <div class="flex items-center border rounded-full overflow-hidden">
            <input type="text"
                   name="keyword"
                   value="{{ request('keyword') }}"
                   placeholder="Hôm nay bạn muốn tìm gì?"
                   class="flex-1 px-5 py-3 text-sm focus:outline-none">
            <button class="px-6 py-3 bg-emerald-600 text-white font-semibold">
                Tìm
            </button>
        </div>
    </div>

    {{-- 📂 DANH MỤC --}}
    <div class="space-y-2">
        <button type="button"
                @click="openBox = openBox === 'category' ? null : 'category'"
                class="w-full flex justify-between font-bold">
             Danh mục
            <span :class="openBox === 'category' ? 'rotate-180' : ''"
                  class="transition-transform">⌄</span>
        </button>

        <div x-show="openBox === 'category'" x-transition x-cloak
             class="pl-2 space-y-2">
            @foreach($categories as $cat)
            <label class="flex items-center gap-2 text-sm cursor-pointer">
                <input type="radio"
                       name="category"
                       value="{{ $cat->id }}"
                       {{ request('category') == $cat->id ? 'checked' : '' }}>
                {{ $cat->name }}
            </label>
            @endforeach
        </div>
    </div>

    {{-- 🏷️ THƯƠNG HIỆU --}}
    <div class="space-y-2">
        <button type="button"
                @click="openBox = openBox === 'brand' ? null : 'brand'"
                class="w-full flex justify-between font-bold">
             Thương hiệu
            <span :class="openBox === 'brand' ? 'rotate-180' : ''"
                  class="transition-transform">⌄</span>
        </button>

        <div x-show="openBox === 'brand'" x-transition x-cloak
             class="pl-2 space-y-2">
            @foreach($brands as $b)
            <label class="flex items-center gap-2 text-sm cursor-pointer">
                <input type="checkbox"
                       name="brand[]"
                       value="{{ $b->id }}"
                       {{ in_array($b->id,(array)request('brand')) ? 'checked' : '' }}>
                {{ $b->name }}
            </label>
            @endforeach
        </div>
    </div>

{{-- 💰 MỨC GIÁ --}}
<div>
    <h3 class="font-bold mb-3">💰 Mức giá</h3>

    {{-- THANH KÉO 1 DÒNG --}}
    <input type="range"
           id="price_range"
           min="0"
           max="10000000"
           step="50000"
           value="{{ request('max_price',5000000) }}"
           class="w-full accent-pink-600 cursor-pointer">

    {{-- HIỂN THỊ GIÁ --}}
    <div class="flex justify-between text-xs text-gray-500 mt-2">
        <span>0đ</span>
        <span id="price_display"
              class="font-semibold text-pink-600">
            {{ number_format(request('max_price',5000000)) }}đ
        </span>
    </div>

    {{-- INPUT ẨN GỬI BACKEND --}}
    <input type="hidden" name="min_price" value="0">
    <input type="hidden"
           name="max_price"
           id="max_price_input"
           value="{{ request('max_price',5000000) }}">
</div>


    {{-- SUBMIT --}}
    <button class="w-full bg-pink-600 hover:bg-pink-700
                   text-white py-3 rounded-xl
                   font-bold transition">
        Áp dụng lọc
    </button>

    @if(request()->query())
    <a href="{{ route('shop') }}"
       class="block text-center text-sm text-gray-500 hover:underline">
        Xóa bộ lọc
    </a>
    @endif
</form>
</aside>

{{-- ===================================================== --}}
{{-- ================= DANH SÁCH SẢN PHẨM ================= --}}
{{-- ===================================================== --}}
<section class="lg:col-span-3">

@if($products->count())
<div class="mb-6 text-sm text-gray-500">
    Hiển thị
    <span class="font-semibold text-gray-700">
        {{ $products->firstItem() }} – {{ $products->lastItem() }}
    </span>
    / {{ $products->total() }} sản phẩm
</div>
@endif

<div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6 items-stretch">

@foreach($products as $product)
<div class="relative bg-white rounded-2xl shadow
            hover:shadow-2xl transition
            overflow-hidden
            group flex flex-col h-full">

    {{-- BADGE --}}
    @if($product->stock == 0)
        <span class="absolute top-3 left-3 z-10
                     bg-gray-500 text-white text-xs font-bold
                     px-2 py-1 rounded">
            ⛔ Hết hàng
        </span>
    @elseif($product->stock <= 5)
        <span class="absolute top-3 left-3 z-10
                     bg-yellow-400 text-black text-xs font-bold
                     px-2 py-1 rounded">
            ⚠ Sắp hết
        </span>
    @else
        <span class="absolute top-3 left-3 z-10
                     bg-green-600 text-white text-xs font-bold
                     px-2 py-1 rounded">
            ✔ Còn hàng
        </span>
    @endif

    {{-- IMAGE --}}
    <a href="{{ route('product.show',$product->slug) }}"
       class="block aspect-square bg-gray-50 overflow-hidden">
        <img src="{{ asset('uploads/products/main/'.$product->image) }}"
             alt="{{ $product->name }}"
             class="w-full h-full object-cover
                    group-hover:scale-105 transition duration-500">
    </a>

    {{-- CONTENT --}}
    <div class="p-4 flex flex-col flex-1 text-sm">

        <a href="{{ route('product.show',$product->slug) }}">
            <h3 class="font-semibold line-clamp-2 min-h-[40px]">
                {{ $product->name }}
            </h3>
        </a>

        <div class="text-pink-600 font-extrabold text-base mt-2">
            {{ number_format($product->display_price) }}đ
        </div>

        <div class="flex items-center gap-1 mt-1 text-yellow-400 text-xs">
            @for($i=1;$i<=5;$i++)
                {{ $i <= round($product->average_rating ?? 0) ? '★' : '☆' }}
            @endfor
            <span class="text-gray-400">
                ({{ $product->review_count ?? 0 }})
            </span>
        </div>

        {{-- ADD TO CART --}}
        <div class="mt-auto pt-4">
        @auth
            @if($product->stock > 0)
            <form action="{{ route('cart.add',$product->id) }}"
                  method="POST" class="space-y-2">
                @csrf
                <input type="hidden" name="quantity" value="1">
{{-- 
   <input type="number"
       name="quantity"
       value="1"
       min="1"
       max="{{ $product->stock }}"
       class="w-full border rounded-lg px-3 py-1 text-xs">
--}}
                <button type="submit"
                        class="w-full bg-pink-600 hover:bg-pink-700
                               text-white py-2 rounded-lg
                               text-xs font-bold transition">
                    🛒 Thêm vào giỏ
                </button>
            </form>
            @else
                <button disabled
                        class="w-full bg-gray-300 text-gray-600
                               py-2 rounded-lg text-xs">
                    Hết hàng
                </button>
            @endif
        @else
            <a href="{{ route('login') }}"
               class="block text-center bg-gray-200
                      py-2 rounded-lg text-xs">
                Đăng nhập để mua
            </a>
        @endauth
        </div>
    </div>
</div>
@endforeach
</div>

{{-- PAGINATION --}}
<div class="mt-12 flex justify-center">
    {{ $products->links('pagination::tailwind') }}
</div>

</section>
</div>
</div>
@endsection
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const range   = document.getElementById('price_range');
    const display = document.getElementById('price_display');
    const input   = document.getElementById('max_price_input');

    if (!range) return;

    const format = (v) =>
        Number(v).toLocaleString('vi-VN') + 'đ';

    range.addEventListener('input', () => {
        display.textContent = format(range.value);
        input.value = range.value;
    });
});
</script>
@endpush

