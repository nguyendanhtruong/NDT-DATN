@extends('layouts.client')
@section('title','Trang chủ - BeautyShop')

@section('content')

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

<!-- ===================================================== -->
<!-- ========== SẢN PHẨM NỔI BẬT (CAROUSEL) =============== -->
<!-- ===================================================== -->
<section class="mt-16 mb-24">

    <div class="flex justify-between items-center mb-8">
        <h2 class="text-3xl font-extrabold">
            ⭐ Sản phẩm nổi bật
        </h2>

        <a href="{{ route('shop') }}"
           class="text-pink-600 font-semibold hover:underline">
            Xem tất cả →
        </a>
    </div>

    <div class="relative overflow-hidden">

        <div id="featuredSlider"
             class="flex gap-6 transition-transform duration-700 ease-in-out">

            @foreach($featuredProducts as $product)
                <div class="min-w-[260px]">
                    @include('client.components.product-card', [
                        'product' => $product
                    ])
                </div>
            @endforeach

        </div>

    </div>
</section>

<!-- ===================================================== -->
<!-- ============== SẢN PHẨM BÁN CHẠY ==================== -->
<!-- ===================================================== -->
<section class="mb-24">

    <div class="flex justify-between items-center mb-8">
        <h2 class="text-3xl font-extrabold text-red-600">
            🔥 Sản phẩm bán chạy
        </h2>

        <a href="{{ route('shop') }}"
           class="text-pink-600 font-semibold hover:underline">
            Xem tất cả →
        </a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-8">
        @foreach($bestSellingProducts as $product)
            @include('client.components.product-card', [
                'product' => $product
            ])
        @endforeach
    </div>

</section>

<!-- ===================================================== -->
<!-- ================== JS HOME ONLY ===================== -->
<!-- ===================================================== -->
<script>
/* ===== SLIDER BANNER ===== */
let index = 0;
const slider = document.getElementById('slider');
const total = slider ? slider.children.length : 0;

if (total > 1) {
    setInterval(() => {
        index = (index + 1) % total;
        slider.style.transform = `translateX(-${index * 100}%)`;
    }, 4000);
}

/* ===== CAROUSEL SẢN PHẨM NỔI BẬT ===== */
let featuredIndex = 0;
const featuredSlider = document.getElementById('featuredSlider');

if (featuredSlider) {
    const itemWidth = 280; // 260px + gap
    const visibleItems = 4;
    const maxIndex = featuredSlider.children.length - visibleItems;

    setInterval(() => {
        featuredIndex++;

        if (featuredIndex > maxIndex) {
            featuredIndex = 0;
        }

        featuredSlider.style.transform =
            `translateX(-${featuredIndex * itemWidth}px)`;
    }, 3000);
}
</script>

@endsection
