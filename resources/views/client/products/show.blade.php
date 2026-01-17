@extends('layouts.client')
@section('title', $product->name)

@section('content')
<div class="max-w-7xl mx-auto px-6 py-12">

{{-- ======================================================
1. BREADCRUMB
====================================================== --}}
<div class="text-gray-500 mb-6">
    <a href="{{ route('home') }}" class="hover:text-pink-600">Trang chủ</a> /
    <a href="{{ route('shop') }}" class="hover:text-pink-600">Sản phẩm</a> /
    <span class="text-gray-700 font-medium">{{ $product->name }}</span>
</div>

{{-- ======================================================
2. CHUẨN BỊ DỮ LIỆU
====================================================== --}}
@php
    // Ảnh chính + ảnh phụ
    $slides = collect();
    if ($product->image) {
        $slides->push(asset('uploads/products/main/'.$product->image));
    }
    foreach ($product->images as $img) {
        $slides->push(asset('uploads/products/gallery/'.$img->image));
    }

    // Thống kê đánh giá
    $ratingStats = [1=>0,2=>0,3=>0,4=>0,5=>0];
    foreach($product->approvedReviews as $r){
        $ratingStats[$r->rating]++;
    }
@endphp

{{-- ======================================================
3. ẢNH + THÔNG TIN SẢN PHẨM
====================================================== --}}
<div class="grid grid-cols-1 lg:grid-cols-2 gap-14">

    {{-- ================= SLIDER ẢNH ================= --}}
    <div class="bg-white rounded-2xl shadow p-4 relative">

        <div class="relative h-[420px] overflow-hidden rounded-xl">
            @foreach($slides as $index => $img)
                <img src="{{ $img }}"
                     class="product-slide absolute inset-0 w-full h-full object-cover
                            transition-opacity duration-500
                            {{ $index === 0 ? 'opacity-100' : 'opacity-0' }}"
                     data-index="{{ $index }}">
            @endforeach

            {{-- NÚT TRƯỚC --}}
            <button id="prevSlide"
                class="absolute left-3 top-1/2 -translate-y-1/2
                       bg-white/80 w-10 h-10 rounded-full shadow text-xl font-bold">
                ‹
            </button>

            {{-- NÚT SAU --}}
            <button id="nextSlide"
                class="absolute right-3 top-1/2 -translate-y-1/2
                       bg-white/80 w-10 h-10 rounded-full shadow text-xl font-bold">
                ›
            </button>
        </div>

        {{-- THUMBNAIL --}}
        <div class="flex gap-3 mt-4 justify-center">
            @foreach($slides as $index => $img)
                <img src="{{ $img }}"
                     class="thumb w-20 h-20 object-cover rounded-lg border cursor-pointer
                            {{ $index === 0 ? 'border-pink-500' : '' }}"
                     data-index="{{ $index }}">
            @endforeach
        </div>
    </div>

    {{-- ================= THÔNG TIN ================= --}}
    <div>
        <h1 class="text-4xl font-extrabold mb-2">{{ $product->name }}</h1>

        {{-- ĐÁNH GIÁ --}}
        <div class="flex items-center gap-3 mb-4">
            <div class="text-yellow-500 text-xl">
                @for($i=1;$i<=5;$i++)
                    {{ $i <= round($product->average_rating) ? '★' : '☆' }}
                @endfor
            </div>
            <span class="text-gray-500">
                {{ number_format($product->average_rating,1) }}/5
                ({{ $product->review_count }} đánh giá)
            </span>
        </div>

        {{-- GIÁ --}}
        <div class="mb-6">
            <span class="text-pink-600 text-4xl font-bold">
                {{ number_format($product->display_price) }}₫
            </span>
        </div>

        {{-- THÔNG TIN PHỤ --}}
     <div class="grid grid-cols-2 gap-4 text-sm text-gray-600 mb-6">
    <div>Danh mục: <b>{{ $product->category->name ?? '-' }}</b></div>
    <div>Thương hiệu: <b>{{ $product->brand->name ?? '-' }}</b></div>
    <div>Kho: <b>{{ $product->stock_status }}</b></div>

    {{-- HẠN SỬ DỤNG --}}
    <div class="col-span-2">
        @if($product->expiry_date)
            @php
                $daysLeft = now()->diffInDays($product->expiry_date, false);
            @endphp

            @if($daysLeft < 0)
                <span class="text-red-600 font-bold text-lg">
                    ⛔ Đã hết hạn sử dụng ({{ $product->expiry_date->format('d/m/Y') }})
                </span>
            @elseif($daysLeft <= 30)
                <span class="text-yellow-600 font-bold">
                    ⚠ Sắp hết hạn ({{ $product->expiry_date->format('d/m/Y') }})
                    – còn {{ $daysLeft }} ngày
                </span>
            @else
                <span class="text-green-600 font-semibold">
                    ✔ Hạn sử dụng: {{ $product->expiry_date->format('d/m/Y') }}
                    (còn {{ $daysLeft }} ngày)
                </span>
            @endif
        @else
            <span class="text-gray-400 italic">
                Không áp dụng hạn sử dụng
            </span>
        @endif
    </div>
</div>


        {{-- MÔ TẢ NGẮN --}}
        @if($product->short_description)
        <div class="p-4 bg-gray-50 rounded-xl border mb-6">
            {{ $product->short_description }}
        </div>
        @endif

        {{-- GIỎ HÀNG --}}
       @auth
    @if($product->expiry_date && now()->gt($product->expiry_date))
        <button
            disabled
            class="bg-gray-400 text-white px-10 py-4 rounded-xl text-lg cursor-not-allowed">
            ⛔ Sản phẩm đã hết hạn
        </button>
    @else
        <form method="POST" action="{{ route('cart.add',$product->id) }}">
            @csrf
            <button
                class="bg-pink-600 hover:bg-pink-700 text-white px-10 py-4 rounded-xl text-lg">
                🛒 Thêm vào giỏ
            </button>
        </form>
    @endif
@else
    <a href="{{ route('login') }}"
       class="bg-gray-300 px-10 py-4 rounded-xl inline-block">
        Đăng nhập để mua
    </a>
@endauth

    </div>
</div>

{{-- ======================================================
4. TỔNG HỢP ĐÁNH GIÁ
====================================================== --}}
<div class="mt-16 bg-white rounded-2xl shadow p-10">
<h2 class="text-2xl font-bold mb-6">Đánh giá sản phẩm</h2>

<div class="grid grid-cols-1 md:grid-cols-3 gap-10">

    {{-- ĐIỂM --}}
    <div class="text-center">
        <div class="text-6xl font-extrabold text-pink-600">
            {{ number_format($product->average_rating,1) }}
        </div>
        <div class="text-yellow-500 text-2xl">
            @for($i=1;$i<=5;$i++)
                {{ $i <= round($product->average_rating) ? '★':'☆' }}
            @endfor
        </div>
        <p class="text-gray-500 mt-2">{{ $product->review_count }} đánh giá</p>
    </div>

    {{-- THANH % --}}
    <div class="md:col-span-2 space-y-2">
    @for($i=5;$i>=1;$i--)
        @php
            $count = $ratingStats[$i] ?? 0;
            $percent = $product->review_count
                ? ($count / $product->review_count) * 100
                : 0;
        @endphp

        <div class="flex items-center gap-3 text-sm">
            <span class="w-8">{{ $i }}★</span>
            <div class="flex-1 bg-gray-200 h-2 rounded">
                <div class="bg-yellow-400 h-2 rounded rating-bar"
                     data-percent="{{ $percent }}"></div>
            </div>
            <span class="w-10 text-gray-500">{{ $count }}</span>
        </div>
    @endfor
    </div>

</div>
</div>

{{-- ======================================================
5. TAB: MÔ TẢ – ĐÁNH GIÁ – VIẾT ĐÁNH GIÁ
====================================================== --}}
<div class="mt-16 bg-white rounded-2xl shadow p-10">

<div class="flex gap-8 border-b mb-6">
    <button class="tab-btn active" data-tab="desc">Mô tả chi tiết</button>
    <button class="tab-btn" data-tab="reviews">Đánh giá</button>
    <button class="tab-btn" data-tab="write">Viết đánh giá</button>
</div>

{{-- MÔ TẢ --}}
<div id="desc" class="tab-content">
    @if($product->description)
        <div class="leading-relaxed text-gray-800 space-y-4">
            {!! html_entity_decode($product->description) !!}
        </div>
    @else
        <p class="text-gray-500 italic">Sản phẩm chưa có mô tả chi tiết.</p>
    @endif
</div>

{{-- DANH SÁCH ĐÁNH GIÁ --}}
<div id="reviews" class="tab-content hidden">
@forelse($product->approvedReviews as $r)
    <div class="border-b py-4">
        <strong>{{ $r->user->name }}</strong>
        <div class="text-yellow-500">
            {{ str_repeat('★',$r->rating) }}{{ str_repeat('☆',5-$r->rating) }}
        </div>
        <p class="text-gray-600">{{ $r->comment }}</p>
    </div>
@empty
    <p class="text-gray-500 italic">Chưa có đánh giá.</p>
@endforelse
</div>

{{-- VIẾT ĐÁNH GIÁ --}}
<div id="write" class="tab-content hidden">
@auth
<form method="POST" action="{{ route('product.review',$product->id) }}">
@csrf
    <div class="mb-4">
        <label class="block font-semibold mb-2">Chọn số sao</label>
        <div class="flex gap-2 text-3xl cursor-pointer text-gray-300" id="starRating">
            @for($i=1;$i<=5;$i++) <span>★</span> @endfor
        </div>
        <input type="hidden" name="rating" id="ratingInput" required>
    </div>

    <textarea name="comment" class="border rounded w-full p-3 mb-4"
        placeholder="Nhận xét của bạn..."></textarea>

    <button class="bg-pink-600 text-white px-8 py-3 rounded-xl">
        Gửi đánh giá
    </button>
</form>
@else
<p class="text-gray-500">Vui lòng đăng nhập để đánh giá.</p>
@endauth
</div>

</div>
</div>

{{-- ======================================================
6. SCRIPT
====================================================== --}}
<script>
document.addEventListener('DOMContentLoaded', () => {

    // SLIDER
    let current = 0;
    const slides = document.querySelectorAll('.product-slide');
    const thumbs = document.querySelectorAll('.thumb');
    const total = slides.length;

    function showSlide(index){
        slides.forEach((s,i)=>{
            s.classList.toggle('opacity-100', i===index);
            s.classList.toggle('opacity-0', i!==index);
        });
        thumbs.forEach((t,i)=>{
            t.classList.toggle('border-pink-500', i===index);
        });
    }

    thumbs.forEach(t=>{
        t.onclick=()=>{ current=parseInt(t.dataset.index); showSlide(current); };
    });

    document.getElementById('nextSlide').onclick=()=>{
        current=(current+1)%total; showSlide(current);
    };
    document.getElementById('prevSlide').onclick=()=>{
        current=(current-1+total)%total; showSlide(current);
    };

    setInterval(()=>{ current=(current+1)%total; showSlide(current); },5000);

    // TAB
    document.querySelectorAll('.tab-btn').forEach(btn=>{
        btn.onclick=()=>{
            document.querySelectorAll('.tab-btn').forEach(b=>b.classList.remove('active'));
            document.querySelectorAll('.tab-content').forEach(c=>c.classList.add('hidden'));
            btn.classList.add('active');
            document.getElementById(btn.dataset.tab).classList.remove('hidden');
        };
    });

    // SAO
    const stars=document.querySelectorAll('#starRating span');
    const input=document.getElementById('ratingInput');
    stars.forEach((s,i)=>{
        s.onclick=()=>{
            input.value=i+1;
            stars.forEach((x,idx)=>{
                x.classList.toggle('text-yellow-400',idx<=i);
                x.classList.toggle('text-gray-300',idx>i);
            });
        };
    });

    // THANH %
    document.querySelectorAll('.rating-bar').forEach(bar=>{
        bar.style.width = bar.dataset.percent + '%';
    });
});
</script>

<style>
.tab-btn{padding:12px 0;font-weight:600;color:#6b7280}
.tab-btn.active{color:#ec4899;border-bottom:3px solid #ec4899}
</style>

@endsection
