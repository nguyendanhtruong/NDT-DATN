@extends('layouts.client')
@section('title','Trang chủ - Nguyễn Danh Trường')

@section('content')

{{-- ================= SLIDER BANNER ================= --}}
@if($sliders->count())
<div class="relative w-full h-[420px] rounded-3xl overflow-hidden mb-24 shadow-xl">

    <div id="slider" class="flex h-full transition-transform duration-700 ease-in-out">

        @foreach($sliders as $slider)
            <a href="{{ $slider->link ?? '#' }}"
               class="w-full h-full flex-shrink-0 relative group">

                <img
                    src="{{ $slider->image_url }}"
                    class="w-full h-full object-cover group-hover:scale-105 transition duration-700"
                    alt="{{ $slider->title }}"
                >

                <div class="absolute inset-0 bg-gradient-to-r from-black/60 to-black/10 flex items-center">
                    <div class="ml-16 max-w-xl text-white">
                        @if($slider->title)
                        <h1 class="text-5xl font-extrabold mb-4 leading-tight drop-shadow">
                            {{ $slider->title }}
                        </h1>
                        @endif

                        @if($slider->subtitle)
                        <p class="text-xl mb-8 opacity-90">
                            {{ $slider->subtitle }}
                        </p>
                        @endif

                        <span class="inline-block bg-pink-600 hover:bg-pink-700
                                     px-8 py-4 rounded-full font-bold shadow-lg transition">
                            Mua ngay →
                        </span>
                    </div>
                </div>
            </a>
        @endforeach

    </div>
</div>
@endif

{{-- ================= SẢN PHẨM NỔI BẬT ================= --}}
<section class="mb-28">

    <div class="flex justify-between items-center mb-10">
        <h2 class="text-3xl font-extrabold flex items-center gap-2">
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
                <div class="min-w-[260px] h-full">
                    {{-- CARD LUÔN BẰNG NHAU --}}
                    @include('client.components.product-card', [
                        'product' => $product
                    ])
                </div>
            @endforeach

        </div>
    </div>
</section>

{{-- ================= SẢN PHẨM BÁN CHẠY ================= --}}
<section class="mb-32">

    <div class="flex justify-between items-center mb-10">
        <h2 class="text-3xl font-extrabold text-red-600 flex items-center gap-2">
            🔥 Sản phẩm bán chạy
        </h2>

        <a href="{{ route('shop') }}"
           class="text-pink-600 font-semibold hover:underline">
            Xem tất cả →
        </a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-8 auto-rows-fr">
        @foreach($bestSellingProducts as $product)
            @include('client.components.product-card', [
                'product' => $product
            ])
        @endforeach
    </div>

</section>

{{-- ================= CAM KẾT SHOP ================= --}}
<section class="bg-white rounded-3xl shadow p-12 mb-32">

    <div class="grid grid-cols-1 md:grid-cols-3 gap-10 text-center">

        <div>
            <div class="text-pink-600 text-5xl mb-4">✔</div>
            <h3 class="font-bold text-xl mb-2">Hàng chính hãng</h3>
            <p class="text-gray-600">
                Cam kết 100% mỹ phẩm chính hãng – hoàn tiền nếu phát hiện hàng giả
            </p>
        </div>

        <div>
            <div class="text-pink-600 text-5xl mb-4">🚚</div>
            <h3 class="font-bold text-xl mb-2">Giao hàng nhanh</h3>
            <p class="text-gray-600">
                Giao hàng toàn quốc – kiểm tra hàng trước khi thanh toán
            </p>
        </div>

        <div>
            <div class="text-pink-600 text-5xl mb-4">💖</div>
            <h3 class="font-bold text-xl mb-2">Nguyễn Danh Trường</h3>
            <p class="text-gray-600">
                Uy tín – tận tâm – chất lượng tạo nên thương hiệu
            </p>
        </div>

    </div>
</section>

{{-- ================= JS HOME ================= --}}
<script>
/* SLIDER BANNER */
let index = 0;
const slider = document.getElementById('slider');
const total = slider ? slider.children.length : 0;

if (total > 1) {
    setInterval(() => {
        index = (index + 1) % total;
        slider.style.transform = `translateX(-${index * 100}%)`;
    }, 4500);
}

/* CAROUSEL SẢN PHẨM NỔI BẬT */
let featuredIndex = 0;
const featuredSlider = document.getElementById('featuredSlider');

if (featuredSlider) {
    const itemWidth = 286; // card + gap
    const visible = 4;
    const maxIndex = featuredSlider.children.length - visible;

    setInterval(() => {
        featuredIndex = featuredIndex >= maxIndex ? 0 : featuredIndex + 1;
        featuredSlider.style.transform =
            `translateX(-${featuredIndex * itemWidth}px)`;
    }, 3200);
}
</script>

@endsection
