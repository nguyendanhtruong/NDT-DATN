@extends('layouts.client')
@section('title', $product->name)

@section('content')
<div class="max-w-7xl mx-auto px-6 py-12">

    {{-- BREADCRUMB --}}
    <div class="text-gray-500 mb-6 text-sm">
        <a href="{{ route('home') }}" class="hover:text-pink-600 transition">Trang chủ</a> /
        <a href="{{ route('shop') }}" class="hover:text-pink-600 transition">Sản phẩm</a> /
        <span class="text-gray-700 font-medium">{{ $product->name }}</span>
    </div>

    {{-- CHUẨN BỊ DỮ LIỆU --}}
    @php
        // Slides: ảnh chính + gallery
        $slides = collect();
        if ($product->image) $slides->push(asset('uploads/products/main/' . $product->image));
        foreach ($product->images as $img) $slides->push(asset('uploads/products/gallery/' . $img->image));

        // Rating stats
        $ratingStats = [1 => 0, 2 => 0, 3 => 0, 4 => 0, 5 => 0];
        foreach ($product->approvedReviews as $r) {
            $ratingStats[$r->rating] = ($ratingStats[$r->rating] ?? 0) + 1;
        }

        // Expiry logic
        $expiryDate   = $product->expiry_date ?? null;
        $expiryStatus = null;
        $expiryText   = '';
        if ($expiryDate) {
            $expiryDateObj = \Carbon\Carbon::parse($expiryDate);
            $daysLeft = now()->diffInDays($expiryDateObj, false);
            if ($daysLeft < 0) {
                $expiryStatus = 'expired';
                $expiryText = 'Đã hết hạn (' . $expiryDateObj->format('d/m/Y') . ')';
            } elseif ($daysLeft <= 30) {
                $expiryStatus = 'warning';
                $expiryText = 'Sắp hết hạn: ' . $expiryDateObj->format('d/m/Y');
            } else {
                $expiryStatus = 'valid';
                $expiryText = 'Đến: ' . $expiryDateObj->format('d/m/Y');
            }
        }
    @endphp

    {{-- MAIN GRID: Ảnh + Info --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-14">

        {{-- IMAGE SECTION --}}
        <div class="bg-white rounded-2xl shadow p-4">

            <div class="relative h-[400px] md:h-[420px] lg:h-[480px] overflow-hidden rounded-xl">
                @forelse($slides as $index => $img)
                    <img src="{{ $img }}"
                         class="product-slide absolute inset-0 w-full h-full object-cover transition-opacity duration-700 {{ $index === 0 ? 'opacity-100' : 'opacity-0' }}"
                         data-index="{{ $index }}"
                         loading="lazy"
                         alt="{{ $product->name }} - {{ $index + 1 }}">
                @empty
                    <div class="w-full h-full bg-gray-50 flex items-center justify-center text-gray-400 text-xl font-medium">
                        Chưa có ảnh sản phẩm
                    </div>
                @endforelse

                <button id="prevSlide" aria-label="Ảnh trước" class="absolute left-4 top-1/2 -translate-y-1/2 bg-white/90 hover:bg-white w-11 h-11 rounded-full shadow-lg text-2xl font-bold transition flex items-center justify-center">‹</button>
                <button id="nextSlide" aria-label="Ảnh sau"  class="absolute right-4 top-1/2 -translate-y-1/2 bg-white/90 hover:bg-white w-11 h-11 rounded-full shadow-lg text-2xl font-bold transition flex items-center justify-center">›</button>
            </div>

            @if($slides->isNotEmpty())
            <div class="flex gap-3 mt-5 justify-center flex-wrap">
                @foreach($slides as $index => $img)
                    <img src="{{ $img }}"
                         class="thumb w-16 h-16 sm:w-20 sm:h-20 object-cover rounded-lg border-2 cursor-pointer transition-all duration-300 {{ $index === 0 ? 'border-pink-500 scale-105 shadow-sm' : 'border-gray-200 hover:border-pink-300 hover:scale-105' }}"
                         data-index="{{ $index }}"
                         loading="lazy"
                         alt="Thumbnail {{ $index + 1 }}">
                @endforeach
            </div>
            @endif
        </div>

        {{-- PRODUCT INFO --}}
        <div>
            <h1 class="text-3xl md:text-4xl font-extrabold mb-3 leading-tight">{{ $product->name }}</h1>

            {{-- Rating summary --}}
            <div class="flex items-center gap-3 mb-5">
                <div class="text-yellow-500 text-2xl">
                    @for($i = 1; $i <= 5; $i++)
                        {{ $i <= round($product->average_rating ?? 0) ? '★' : '☆' }}
                    @endfor
                </div>
                <span class="text-gray-600 font-medium">
                    {{ number_format($product->average_rating ?? 0, 1) }}/5
                    ({{ $product->review_count ?? 0 }} đánh giá)
                </span>
            </div>

            {{-- Price --}}
            <div class="mb-6 flex items-baseline gap-4 flex-wrap">
                <span class="text-pink-600 text-4xl md:text-5xl font-bold">
                    {{ number_format($product->display_price) }}₫
                </span>
                @if($product->original_price && $product->original_price > $product->display_price)
                    <span class="text-gray-400 line-through text-2xl md:text-3xl">
                        {{ number_format($product->original_price) }}₫
                    </span>
                    <span class="text-green-600 font-semibold text-xl md:text-2xl">
                        -{{ round(100 - ($product->display_price / $product->original_price * 100)) }}%
                    </span>
                @endif
            </div>

            {{-- Meta info --}}
            <div class="grid grid-cols-2 gap-x-6 gap-y-3 text-sm text-gray-700 mb-8">
                <div>Danh mục: <span class="font-medium">{{ $product->category->name ?? '—' }}</span></div>
                <div>Thương hiệu: <span class="font-medium">{{ $product->brand->name ?? '—' }}</span></div>
                <div>Kho: <span class="font-medium">
                    @if($product->stock > 20) Còn nhiều
                    @elseif($product->stock > 0) Còn {{ $product->stock }}
                    @else Hết hàng
                    @endif
                </span></div>
               <div class="col-span-2">
                    @if(!$product->nearest_expiry)
                        <span class="text-gray-400 italic">
                            ⛔ Chưa cập nhật hạn sử dụng
                        </span>

                    @elseif($product->expiry_status === 'Hết hạn')
                        <span class="text-red-600 font-semibold">
                            ⛔ Hết hạn ({{ $product->nearest_expiry->format('d/m/Y') }})
                        </span>

                    @elseif($product->expiry_status === 'Sắp hết hạn')
                        <span class="text-orange-500 font-semibold">
                            ⚠ Sắp hết hạn — còn {{ $product->expiry_days_left }} ngày
                            ({{ $product->nearest_expiry->format('d/m/Y') }})
                        </span>

                    @else
                        <span class="text-green-600 font-semibold">
                            ✔ Còn hạn đến {{ $product->nearest_expiry->format('d/m/Y') }}
                        </span>
                    @endif
               </div>

            </div>

            @if($product->short_description)
            <div class="p-5 bg-gray-50 rounded-xl border border-gray-100 mb-8 text-gray-700 leading-relaxed">
                {{ $product->short_description }}
            </div>
            @endif

            {{-- ADD TO CART --}}
            @auth
                @if($product->stock <= 0)
                    <button disabled class="w-full bg-gray-400 text-white py-4 rounded-xl text-lg font-medium cursor-not-allowed">
                        ⛔ Hết hàng
                    </button>
                @else
                    <form method="POST" action="{{ route('cart.add', $product->id) }}" class="flex flex-col sm:flex-row gap-4">
                        @csrf
                        <div class="flex border border-gray-300 rounded-lg overflow-hidden">
                            <button type="button" class="quantity-decrease px-5 py-3 bg-gray-100 hover:bg-gray-200 transition text-lg">-</button>
                            <input type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}"
                                   class="w-20 text-center py-3 border-x focus:outline-none focus:ring-1 focus:ring-pink-500">
                            <button type="button" class="quantity-increase px-5 py-3 bg-gray-100 hover:bg-gray-200 transition text-lg">+</button>
                        </div>
                        <button type="submit" class="flex-1 bg-pink-600 hover:bg-pink-700 text-white py-4 rounded-xl text-lg font-medium transition">
                            🛒 Thêm vào giỏ hàng
                        </button>
                    </form>
                @endif
            @else
                <a href="{{ route('login') }}" class="block w-full text-center bg-gray-200 hover:bg-gray-300 text-gray-800 py-4 rounded-xl text-lg font-medium transition">
                    Đăng nhập để mua hàng
                </a>
            @endauth
        </div>
    </div>

    {{-- RELATED PRODUCTS --}}
    @if(isset($relatedProducts) && $relatedProducts->count())
    <section class="mt-20">
        <h2 class="text-2xl md:text-3xl font-extrabold mb-8">💖 Sản phẩm tương tự</h2>
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-6">
            @foreach($relatedProducts as $item)
            <a href="{{ route('product.show', $item->slug) }}" class="group bg-white rounded-2xl shadow hover:shadow-xl transition-all duration-300 overflow-hidden">
                <div class="relative overflow-hidden">
                    <img src="{{ asset('uploads/products/main/' . $item->image) }}"
                         alt="{{ $item->name }}"
                         class="w-full h-48 object-cover group-hover:scale-105 transition-transform duration-500"
                         loading="lazy">
                </div>
                <div class="p-4">
                    <h3 class="font-semibold text-sm md:text-base line-clamp-2 min-h-[2.5rem]">{{ $item->name }}</h3>
                    <div class="mt-2 text-pink-600 font-bold">
                        {{ number_format($item->display_price) }}₫
                    </div>
                    <div class="flex items-center gap-1 text-yellow-400 text-sm mt-1">
                        @for($i = 1; $i <= 5; $i++)
                            {{ $i <= round($item->average_rating ?? 0) ? '★' : '☆' }}
                        @endfor
                        <span class="text-gray-400 text-xs ml-1">({{ $item->review_count ?? 0 }})</span>
                    </div>
                </div>
            </a>
            @endforeach
        </div>
    </section>
    @endif

    {{-- REVIEWS & TABS --}}
    <section class="mt-16 bg-white rounded-2xl shadow p-6 md:p-10">

        <h2 class="text-2xl md:text-3xl font-bold mb-8">Đánh giá sản phẩm</h2>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-10 mb-12">
            <div class="text-center">
                <div class="text-6xl md:text-7xl font-extrabold text-pink-600">
                    {{ number_format($product->average_rating ?? 0, 1) }}
                </div>
                <div class="text-yellow-500 text-4xl mt-3">
                    @for($i = 1; $i <= 5; $i++)
                        {{ $i <= round($product->average_rating ?? 0) ? '★' : '☆' }}
                    @endfor
                </div>
                <p class="text-gray-500 mt-4 text-lg">{{ $product->review_count ?? 0 }} đánh giá</p>
            </div>

            <div class="md:col-span-2 space-y-4">
                @for($i = 5; $i >= 1; $i--)
                    @php
                        $count = $ratingStats[$i] ?? 0;
                        $percent = $product->review_count ? round(($count / $product->review_count) * 100, 1) : 0;
                    @endphp
                    <div class="flex items-center gap-4 text-sm">
                        <span class="w-8 font-medium text-right">{{ $i }}★</span>
                        <div class="flex-1 bg-gray-200 h-3 rounded-full overflow-hidden">
                            <div class="bg-yellow-400 h-full rounded-full transition-all duration-1000 ease-out w-[{{ $percent }}%]"></div>
                        </div>
                        <span class="w-12 text-gray-600 text-right font-medium">{{ $count }}</span>
                    </div>
                @endfor
            </div>
        </div>

        {{-- TABS --}}
        <div class="flex flex-wrap gap-6 md:gap-10 border-b mb-8 pb-2">
            <button class="tab-btn active pb-3 border-b-4 border-pink-500 font-semibold text-pink-600 text-lg transition" data-tab="desc">Mô tả chi tiết</button>
            <button class="tab-btn pb-3 font-semibold text-gray-600 hover:text-pink-600 text-lg transition" data-tab="reviews">Đánh giá</button>
            <button class="tab-btn pb-3 font-semibold text-gray-600 hover:text-pink-600 text-lg transition" data-tab="write">Viết đánh giá</button>
        </div>

        <div id="desc" class="tab-content prose max-w-none leading-relaxed">
            @if($product->description)
                {!! html_entity_decode($product->description) !!}
            @else
                <p class="text-gray-500 italic">Chưa có mô tả chi tiết.</p>
            @endif
        </div>

        <div id="reviews" class="tab-content hidden space-y-8">
            @forelse($product->approvedReviews as $r)
            <div class="border-b pb-8 last:border-b-0 last:pb-0">
                <div class="flex justify-between items-start mb-2">
                    <strong class="text-lg">{{ $r->user->name }}</strong>
                    <span class="text-sm text-gray-500">{{ $r->created_at->diffForHumans() }}</span>
                </div>
                <div class="text-yellow-500 text-2xl">
                    {{ str_repeat('★', $r->rating) }}{{ str_repeat('☆', 5 - $r->rating) }}
                </div>
                <p class="mt-3 text-gray-700">{{ $r->comment }}</p>
            </div>
            @empty
                <p class="text-center text-gray-500 italic py-12">Chưa có đánh giá nào.</p>
            @endforelse
        </div>

        <div id="write" class="tab-content hidden">
            @auth
            <form method="POST" action="{{ route('product.review', $product->id) }}" class="max-w-3xl">
                @csrf
                <div class="mb-6">
                    <label class="block font-semibold text-lg mb-3">Đánh giá của bạn</label>
                    <div class="flex gap-2 text-5xl cursor-pointer text-gray-300 transition-all" id="starRating">
                        @for($i = 1; $i <= 5; $i++) 
                            <span data-value="{{ $i }}" class="hover:scale-110 transition">★</span> 
                        @endfor
                    </div>
                    <input type="hidden" name="rating" id="ratingInput" required>
                </div>

                <div class="mb-6">
                    <textarea name="comment" rows="6"
                              class="w-full border border-gray-300 rounded-xl p-5 focus:outline-none focus:ring-2 focus:ring-pink-500 focus:border-transparent"
                              placeholder="Chia sẻ trải nghiệm của bạn..." required></textarea>
                </div>

                <button type="submit" class="bg-pink-600 hover:bg-pink-700 text-white px-10 py-4 rounded-xl font-medium text-lg transition">
                    Gửi đánh giá
                </button>
            </form>
            @else
            <p class="text-center py-10 text-gray-600">
                Vui lòng <a href="{{ route('login') }}" class="text-pink-600 hover:underline font-medium">đăng nhập</a> để viết đánh giá.
            </p>
            @endauth
        </div>
    </section>

</div>

{{-- JAVASCRIPT --}}
<script>
document.addEventListener('DOMContentLoaded', () => {
    // === SLIDER ===
    const slides = document.querySelectorAll('.product-slide');
    const thumbs = document.querySelectorAll('.thumb');
    let current = 0;
    const total = slides.length;

    if (total > 0) {
        function showSlide(idx) {
            slides.forEach((s, i) => {
                s.classList.toggle('opacity-100', i === idx);
                s.classList.toggle('opacity-0', i !== idx);
            });
            thumbs.forEach((t, i) => {
                t.classList.toggle('border-pink-500', i === idx);
                t.classList.toggle('scale-105', i === idx);
            });
        }

        thumbs.forEach(t => t.onclick = () => { current = +t.dataset.index; showSlide(current); });
        document.getElementById('nextSlide').onclick = () => { current = (current + 1) % total; showSlide(current); };
        document.getElementById('prevSlide').onclick = () => { current = (current - 1 + total) % total; showSlide(current); };

        if (total > 1) setInterval(() => { current = (current + 1) % total; showSlide(current); }, 6000);
    }

    // === TABS ===
    document.querySelectorAll('.tab-btn').forEach(btn => {
        btn.onclick = () => {
            document.querySelectorAll('.tab-btn').forEach(b => {
                b.classList.remove('active', 'border-b-4', 'border-pink-500', 'text-pink-600');
                b.classList.add('text-gray-600');
            });
            document.querySelectorAll('.tab-content').forEach(c => c.classList.add('hidden'));
            btn.classList.add('active', 'border-b-4', 'border-pink-500', 'text-pink-600');
            document.getElementById(btn.dataset.tab).classList.remove('hidden');
        };
    });

    // === STAR RATING (FIXED & ENHANCED) ===
    const stars = document.querySelectorAll('#starRating span');
    const ratingInput = document.getElementById('ratingInput');

    // Initial state: all gray
    stars.forEach(s => {
        s.classList.add('text-gray-300');
        s.classList.remove('text-yellow-400');
    });

    if (stars.length && ratingInput) {
        // Click to select
        stars.forEach((star, idx) => {
            star.addEventListener('click', () => {
                ratingInput.value = idx + 1;
                updateStars(idx + 1);
            });
        });

        // Hover preview
        stars.forEach((star, idx) => {
            star.addEventListener('mouseenter', () => updateStars(idx + 1));
            star.addEventListener('mouseleave', () => updateStars(ratingInput.value || 0));
        });

        function updateStars(rating) {
            stars.forEach((s, i) => {
                if (i < rating) {
                    s.classList.add('text-yellow-400');
                    s.classList.remove('text-gray-300');
                } else {
                    s.classList.add('text-gray-300');
                    s.classList.remove('text-yellow-400');
                }
            });
        }
    }

    // === QUANTITY BUTTONS ===
    const qtyInput = document.querySelector('input[name="quantity"]');
    if (qtyInput) {
        document.querySelector('.quantity-decrease')?.addEventListener('click', () => {
            if (qtyInput.value > 1) qtyInput.value = parseInt(qtyInput.value) - 1;
        });
        document.querySelector('.quantity-increase')?.addEventListener('click', () => {
            if (qtyInput.value < parseInt(qtyInput.max)) qtyInput.value = parseInt(qtyInput.value) + 1;
        });
    }
});
</script>

<style>
    .tab-btn { transition: all 0.25s ease; }
    .rating-bar { transition: width 1s ease-out; }
    .scrollbar-hide { scrollbar-width: none; -ms-overflow-style: none; }
    .scrollbar-hide::-webkit-scrollbar { display: none; }
</style>

@endsection