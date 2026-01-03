@extends('layouts.client')
@section('title', $product->name)

@section('content')
<div class="max-w-7xl mx-auto px-6 py-12">

    <!-- ===== BREADCRUMB ===== -->
    <div class="text-gray-500 mb-6">
        <a href="{{ route('home') }}" class="hover:text-pink-600">Trang chủ</a> /
        <a href="{{ route('shop') }}" class="hover:text-pink-600">Sản phẩm</a> /
        <span class="text-gray-700 font-medium">{{ $product->name }}</span>
    </div>

    @php
        $slides = collect();
        if ($product->image) {
            $slides->push(asset('uploads/products/main/'.$product->image));
        }
        foreach ($product->images as $img) {
            $slides->push(asset('uploads/products/gallery/'.$img->image));
        }
    @endphp

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-14">

        <!-- ================= SLIDER ================= -->
        <div class="relative bg-white rounded-2xl shadow-xl overflow-hidden">

            <div class="relative h-[480px]">
                @foreach($slides as $i => $img)
                    <img src="{{ $img }}"
                         data-slide="{{ $i }}"
                         class="absolute inset-0 w-full h-full object-cover transition-opacity duration-500
                                {{ $i === 0 ? 'opacity-100' : 'opacity-0' }}">
                @endforeach
            </div>

            <!-- PREV / NEXT -->
            <button onclick="prevSlide()"
                class="absolute left-4 top-1/2 -translate-y-1/2 bg-white w-12 h-12 rounded-full shadow flex items-center justify-center">
                <i class="fas fa-chevron-left"></i>
            </button>

            <button onclick="nextSlide()"
                class="absolute right-4 top-1/2 -translate-y-1/2 bg-white w-12 h-12 rounded-full shadow flex items-center justify-center">
                <i class="fas fa-chevron-right"></i>
            </button>

            <!-- THUMBNAILS -->
          <div class="flex gap-3 justify-center py-4 bg-gray-50">
    @foreach($slides as $i => $img)
        <img src="{{ $img }}"
             data-thumb="{{ $i }}"
             class="thumb w-20 h-20 object-cover rounded-lg cursor-pointer border hover:border-pink-500">
    @endforeach
</div>
        </div>

        <!-- ================= INFO ================= -->
        <div>
            <h1 class="text-4xl font-extrabold mb-4">{{ $product->name }}</h1>

            <div class="flex gap-6 text-sm text-gray-500 mb-4">
                <span>Danh mục:
                    <strong class="text-gray-700">{{ $product->category->name ?? '-' }}</strong>
                </span>
                <span>Thương hiệu:
                    <strong class="text-gray-700">{{ $product->brand->name ?? '-' }}</strong>
                </span>
            </div>

            <!-- PRICE -->
            <div class="mb-6">
                @if($product->sale_price)
                    <span class="text-pink-600 text-3xl font-bold">
                        {{ number_format($product->sale_price) }}₫
                    </span>
                    <span class="line-through text-gray-400 ml-4 text-xl">
                        {{ number_format($product->price) }}₫
                    </span>
                @else
                    <span class="text-pink-600 text-3xl font-bold">
                        {{ number_format($product->price) }}₫
                    </span>
                @endif
            </div>

            <!-- STOCK -->
            <div class="mb-6">
                @if($product->stock > 0)
                    <span class="text-green-600 font-semibold">
                        <i class="fas fa-check-circle"></i> Còn hàng ({{ $product->stock }})
                    </span>
                @else
                    <span class="text-red-600 font-semibold">
                        <i class="fas fa-times-circle"></i> Hết hàng
                    </span>
                @endif
            </div>

            <!-- SHORT DESC -->
            <p class="text-gray-700 leading-relaxed mb-8">
                {{ $product->short_description }}
            </p>

            <!-- ACTION -->
            <div class="flex items-center gap-6">
                @auth
                <form method="POST" action="{{ route('cart.add', $product->id) }}">
                    @csrf
                    <button class="bg-pink-600 hover:bg-pink-700 text-white px-8 py-4 rounded-xl shadow text-lg">
                        <i class="fas fa-shopping-cart"></i>
                    </button>
                </form>
                @else
                <a href="{{ route('login') }}" class="bg-gray-300 px-8 py-4 rounded-xl">
                    Đăng nhập để mua
                </a>
                @endauth
            </div>
        </div>
    </div>

    <!-- ================= DESCRIPTION ================= -->
    <div class="mt-16 bg-white rounded-2xl shadow p-10">
        <h2 class="text-2xl font-bold mb-6">Mô tả chi tiết</h2>
        <div class="prose max-w-none">
            {!! $product->description !!}
        </div>
    </div>

    <!-- ================= RELATED PRODUCTS ================= -->
    <div class="mt-20">
        <h2 class="text-3xl font-extrabold mb-8">Sản phẩm liên quan</h2>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
            @foreach(
                \App\Models\Product::where('category_id',$product->category_id)
                    ->where('id','!=',$product->id)
                    ->where('status',1)
                    ->limit(4)->get() as $item
            )
                @include('client.components.product-card',['product'=>$item])
            @endforeach
        </div>
    </div>

</div>

<!-- ================= SLIDER SCRIPT ================= -->
<script>
document.addEventListener('DOMContentLoaded', () => {
    let current = 0;
    const slides = document.querySelectorAll('[data-slide]');
    const total = slides.length;

    window.showSlide = (index) => {
        slides.forEach((img, i) => {
            img.classList.toggle('opacity-100', i === index);
            img.classList.toggle('opacity-0', i !== index);
        });
    };

    window.nextSlide = () => {
        current = (current + 1) % total;
        showSlide(current);
    };

    window.prevSlide = () => {
        current = (current - 1 + total) % total;
        showSlide(current);
    };

    window.goSlide = (index) => {
        current = index;
        showSlide(current);
    };
});
</script>
@endsection
