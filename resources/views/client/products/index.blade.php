@extends('layouts.client')

@section('title','Sản phẩm - BeautyShop')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-10">

<!-- ===================================================== -->
<!-- =============== SLIDER BANNER (DB) ================== -->
<!-- ===================================================== -->
@if($sliders->count())
<div class="relative w-full h-[420px] rounded-3xl overflow-hidden mb-20 shadow-lg">

    <div id="slider" class="flex transition-transform duration-700 ease-in-out">

        @foreach($sliders as $slider)
            <a href="{{ $slider->link ?? '#' }}"
               class="w-full h-[420px] flex-shrink-0 relative">

                <img
                    src="{{ $slider->image_url }}"
                    class="w-full h-[420px] object-cover"
                    alt="{{ $slider->title }}"
                >

                @if($slider->title || $slider->subtitle)
                <div class="absolute inset-0 bg-black/30 flex items-center">
                    <div class="ml-16 text-white">
                        <h1 class="text-5xl font-extrabold mb-4">
                            {{ $slider->title }}
                        </h1>
                        <p class="text-xl mb-6">
                            {{ $slider->subtitle }}
                        </p>
                        <span class="bg-pink-600 px-8 py-4 rounded-full font-bold shadow">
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

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">

        {{-- ================= BỘ LỌC ================= --}}
        <aside>
            <form method="GET"
                  action="{{ route('shop') }}"
                  class="bg-white p-5 rounded-xl shadow space-y-6">

                {{-- SEARCH --}}
                <div>
                    <h3 class="font-bold mb-2">🔍 Tìm kiếm</h3>
                    <input type="text"
                           name="keyword"
                           value="{{ request('keyword') }}"
                           class="w-full border rounded px-3 py-2"
                           placeholder="Tên sản phẩm...">
                </div>

                {{-- BRAND --}}
                <div>
                    <h3 class="font-bold mb-2">🏷️ Thương hiệu</h3>
                    <div class="space-y-1 text-sm max-h-40 overflow-auto">
                        @foreach($brands as $b)
                        <label class="flex items-center gap-2">
                            <input type="checkbox"
                                   name="brand[]"
                                   value="{{ $b->id }}"
                                   {{ in_array($b->id,(array)request('brand'))?'checked':'' }}>
                            {{ $b->name }}
                        </label>
                        @endforeach
                    </div>
                </div>

                {{-- PRICE --}}
                <div>
                    <h3 class="font-bold mb-2">💰 Mức giá</h3>
                    <div class="space-y-1 text-sm">
                        <label><input type="checkbox" name="price[]" value="under_100"
                            {{ in_array('under_100',(array)request('price'))?'checked':'' }}> Dưới 100.000đ</label><br>
                        <label><input type="checkbox" name="price[]" value="100_200"
                            {{ in_array('100_200',(array)request('price'))?'checked':'' }}> 100 – 200k</label><br>
                        <label><input type="checkbox" name="price[]" value="200_300"
                            {{ in_array('200_300',(array)request('price'))?'checked':'' }}> 200 – 300k</label><br>
                        <label><input type="checkbox" name="price[]" value="over_500"
                            {{ in_array('over_500',(array)request('price'))?'checked':'' }}> Trên 500k</label>
                    </div>
                </div>

                <button class="w-full bg-pink-600 hover:bg-pink-700 text-white py-2 rounded font-bold">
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

        {{-- ================= SẢN PHẨM ================= --}}
        <section class="lg:col-span-3">

            {{-- THỐNG KÊ --}}
            @if($products->count())
            <div class="mb-6 text-sm text-gray-500">
                Hiển thị {{ $products->firstItem() }} – {{ $products->lastItem() }}
                / {{ $products->total() }} sản phẩm
            </div>
            @endif

            {{-- GRID --}}
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6 auto-rows-fr">

                @forelse($products as $product)
                <div class="relative">

                    {{-- BADGE --}}
                    @if($product->stock > 0 && $product->stock <= 5)
                        <span class="absolute top-2 left-2 bg-yellow-400 text-black
                                     text-xs font-bold px-2 py-1 rounded z-10">
                            ⚠ Sắp hết hàng
                        </span>
                    @elseif($product->stock > 5)
                        <span class="absolute top-2 left-2 bg-green-600 text-white
                                     text-xs font-bold px-2 py-1 rounded z-10">
                            ✔ Còn hàng
                        </span>
                    @endif

                    {{-- CARD --}}
                    <a href="{{ route('product.show',$product->slug) }}"
                       class="block bg-white rounded-xl shadow hover:shadow-lg transition
                              overflow-hidden h-full flex flex-col">

                        <img src="{{ asset('uploads/products/main/'.$product->image) }}"
                             class="w-full h-44 object-cover">

                        <div class="p-3 text-sm flex flex-col flex-1">

                            {{-- NAME --}}
                            <h3 class="font-semibold line-clamp-2 min-h-[40px]">
                                {{ $product->name }}
                            </h3>

                            {{-- MÔ TẢ 2 DÒNG (LUÔN CHIẾM CHỖ) --}}
                            <div class="min-h-[32px] mt-1">
                                @if($product->short_description)
                                    <p class="text-gray-500 text-xs line-clamp-2">
                                        {{ $product->short_description }}
                                    </p>
                                @else
                                    <span class="invisible text-xs">.</span>
                                @endif
                            </div>

                            {{-- ĐẨY DƯỚI --}}
                            <div class="mt-auto space-y-2">

                                {{-- GIÁ --}}
                                <div class="text-pink-600 font-bold mt-2">
                                    {{ number_format($product->display_price) }}đ
                                </div>

                                {{-- HẠN SỬ DỤNG --}}
                                @if($product->expiry_status === 'Hết hạn')
                                    <div class="text-xs text-red-600 font-semibold">
                                        ❌ Hết hạn sử dụng
                                    </div>
                                @elseif($product->expiry_status === 'Sắp hết hạn')
                                    <div class="text-xs text-yellow-600 font-semibold">
                                        ⚠ HSD còn {{ $product->expiry_days_left }} ngày
                                    </div>
                                @elseif($product->expiry_status === 'Còn hạn')
                                    <div class="text-xs text-gray-500">
                                        HSD: {{ optional($product->nearest_expiry)->format('d/m/Y') }}
                                    </div>
                                @endif
                                {{-- RATING --}}
                                <div class="flex items-center gap-1 text-yellow-400 text-xs">
                                    @for($i=1;$i<=5;$i++)
                                        {{ $i <= round($product->average_rating ?? 0) ? '★' : '☆' }}
                                    @endfor
                                    <span class="text-gray-400">
                                        ({{ $product->review_count ?? 0 }})
                                    </span>
                                </div>

                                {{-- ADD TO CART --}}
                                @auth
                                    @if($product->stock > 0)
                                        <form action="{{ route('cart.add', $product->id) }}"
                                            method="POST">
                                            @csrf
                                            <input type="hidden" name="quantity" value="1">

                                            <button type="submit"
                                                    class="w-full bg-pink-600 hover:bg-pink-700
                                                        text-white text-xs py-2 rounded-lg font-semibold
                                                        transition flex items-center justify-center gap-1">
                                                🛒 Thêm vào giỏ
                                            </button>
                                        </form>
                                    @else
                                        <button disabled
                                                class="w-full bg-gray-300 text-gray-600
                                                    text-xs py-2 rounded-lg cursor-not-allowed">
                                            Hết hàng
                                        </button>
                                    @endif
                                @else
                                    <a href="{{ route('login') }}"
                                    class="block w-full text-center bg-gray-200 hover:bg-gray-300
                                            text-gray-700 text-xs py-2 rounded-lg font-semibold">
                                        Đăng nhập để mua
                                    </a>
                                @endauth
                            </div>

                        </div>
                    </a>
                </div>
                @empty
                <div class="col-span-full text-center py-20 text-gray-500">
                    Không có sản phẩm phù hợp 😔
                </div>
                @endforelse
            </div>

            {{-- PAGINATION --}}
            <div class="mt-10 flex justify-center">
                {{ $products->links('pagination::tailwind') }}
            </div>

        </section>
    </div>
</div>
@endsection
<script>
document.addEventListener('DOMContentLoaded', () => {
    const slider = document.getElementById('slider');
    if (!slider) return;

    const slides = slider.children;
    let index = 0;
    const total = slides.length;

    setInterval(() => {
        index = (index + 1) % total;
        slider.style.transform = `translateX(-${index * 100}%)`;
    }, 5000); // 5 giây
});
</script>
