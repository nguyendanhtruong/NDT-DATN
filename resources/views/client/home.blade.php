@extends('layouts.client')
@section('title','Trang chủ - Nguyễn Danh Trường')

@section('content')

{{-- ================= SLIDER BANNER ================= --}}
@if($sliders->count())
<div class="relative w-full h-[450px] rounded-3xl overflow-hidden mb-20 shadow-2xl">
    <div id="slider" class="flex h-full transition-transform duration-700 ease-in-out">
        @foreach($sliders as $slider)
            <a href="{{ $slider->link ?? '#' }}" class="w-full h-full flex-shrink-0 relative group">
                <img src="{{ $slider->image_url }}" 
                     class="w-full h-full object-cover group-hover:scale-105 transition duration-1000" 
                     alt="{{ $slider->title }}">
                
                <div class="absolute inset-0 bg-gradient-to-r from-black/70 via-black/20 to-transparent flex items-center">
                    <div class="ml-16 max-w-xl text-white">
                        @if($slider->title)
                            <h1 class="text-5xl font-extrabold mb-4 leading-tight drop-shadow-lg transform translate-y-0 transition">
                                {{ $slider->title }}
                            </h1>
                        @endif
                        @if($slider->subtitle)
                            <p class="text-xl mb-8 opacity-90 drop-shadow">
                                {{ $slider->subtitle }}
                            </p>
                        @endif
                        <span class="inline-block bg-pink-600 hover:bg-pink-700 px-8 py-4 rounded-full font-bold shadow-lg transition transform hover:-translate-y-1">
                            Mua ngay ngay →
                        </span>
                    </div>
                </div>
            </a>
        @endforeach
    </div>
</div>
@endif

{{-- ================= SẢN PHẨM NỔI BẬT ================= --}}
<section class="mb-28 container mx-auto px-4">
    <div class="flex justify-between items-end mb-8">
        <div>
            <h2 class="text-3xl font-extrabold text-gray-900 flex items-center gap-2">
                ⭐ Sản phẩm nổi bật
            </h2>
            <div class="h-1.5 w-20 bg-pink-500 mt-2 rounded-full"></div>
        </div>
        <a href="{{ route('shop') }}" class="text-pink-600 font-bold hover:text-pink-700 transition flex items-center gap-1">
            Xem tất cả <span class="text-xl">→</span>
        </a>
    </div>

    <div class="relative overflow-hidden py-4"> {{-- Padding nhẹ để không bị cắt shadow của card --}}
        <div id="featuredSlider" class="flex gap-6 transition-transform duration-700 ease-out">
            @foreach($featuredProducts as $product)
                <div class="w-[280px] flex-shrink-0 flex">
                    @include('client.components.product-card', ['product' => $product])
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ================= SẢN PHẨM BÁN CHẠY ================= --}}
<section class="mb-32 container mx-auto px-4">
    <div class="flex justify-between items-end mb-10">
        <div>
            <h2 class="text-3xl font-extrabold text-red-600 flex items-center gap-2">
                🔥 Bán chạy nhất
            </h2>
            <div class="h-1.5 w-20 bg-red-500 mt-2 rounded-full"></div>
        </div>
        <a href="{{ route('shop') }}" class="text-pink-600 font-bold hover:underline">
            Tất cả sản phẩm
        </a>
    </div>

    {{-- Dùng items-stretch để các card cùng hàng luôn cao bằng nhau --}}
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8 items-stretch">
        @foreach($bestSellingProducts as $product)
            <div class="flex">
                @include('client.components.product-card', ['product' => $product])
            </div>
        @endforeach
    </div>
</section>

{{-- ================= CAM KẾT SHOP ================= --}}
<section class="bg-gradient-to-br from-white to-pink-50 rounded-[3rem] shadow-sm border border-pink-100 p-12 mb-32 container mx-auto">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-12 text-center">
        <div class="flex flex-col items-center">
            <div class="w-16 h-16 bg-pink-100 text-pink-600 rounded-full flex items-center justify-center text-3xl mb-4 shadow-inner">✔</div>
            <h3 class="font-bold text-xl mb-2 text-gray-800">Hàng chính hãng</h3>
            <p class="text-gray-500 leading-relaxed">
                Cam kết 100% mỹ phẩm chính hãng – hoàn tiền nếu phát hiện hàng giả.
            </p>
        </div>
        <div class="flex flex-col items-center">
            <div class="w-16 h-16 bg-pink-100 text-pink-600 rounded-full flex items-center justify-center text-3xl mb-4 shadow-inner">🚚</div>
            <h3 class="font-bold text-xl mb-2 text-gray-800">Giao hàng nhanh</h3>
            <p class="text-gray-500 leading-relaxed">
                Giao hàng toàn quốc siêu tốc – kiểm tra hàng trước khi thanh toán.
            </p>
        </div>
        <div class="flex flex-col items-center">
            <div class="w-16 h-16 bg-pink-100 text-pink-600 rounded-full flex items-center justify-center text-3xl mb-4 shadow-inner">💖</div>
            <h3 class="font-bold text-xl mb-2 text-gray-800">Tư vấn tận tâm</h3>
            <p class="text-gray-500 leading-relaxed">
                Đội ngũ chuyên nghiệp hỗ trợ bạn lựa chọn sản phẩm phù hợp nhất.
            </p>
        </div>
    </div>
</section>

{{-- ================= JS HOME ================= --}}
<script>
document.addEventListener('DOMContentLoaded', function() {
    /* SLIDER BANNER */
    let index = 0;
    const slider = document.getElementById('slider');
    const total = slider ? slider.children.length : 0;

    if (total > 1) {
        setInterval(() => {
            index = (index + 1) % total;
            slider.style.transform = `translateX(-${index * 100}%)`;
        }, 5000);
    }

    /* CAROUSEL SẢN PHẨM NỔI BẬT */
    let featuredIndex = 0;
    const featuredSlider = document.getElementById('featuredSlider');
    
    if (featuredSlider && featuredSlider.children.length > 0) {
        // Cập nhật đúng thông số: 280px (width) + 24px (gap-6)
        const itemWidth = 280 + 24; 
        
        // Tính số lượng card hiển thị thực tế dựa trên chiều rộng màn hình
        function getVisibleCards() {
            if (window.innerWidth >= 1024) return 4;
            if (window.innerWidth >= 768) return 2;
            return 1;
        }

        setInterval(() => {
            const visible = getVisibleCards();
            const maxIndex = featuredSlider.children.length - visible;
            
            if (maxIndex > 0) {
                featuredIndex = (featuredIndex >= maxIndex) ? 0 : featuredIndex + 1;
                featuredSlider.style.transform = `translateX(-${featuredIndex * itemWidth}px)`;
            }
        }, 3500);
    }
});
</script>

@endsection