<div class="relative bg-white rounded-2xl shadow
            hover:shadow-2xl transition overflow-hidden
            group flex flex-col h-full w-full">

    {{-- ================= BADGE TRẠNG THÁI ================= --}}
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
            ⚠ Sắp hết hàng
        </span>
    @else
        <span class="absolute top-3 left-3 z-10
                     bg-green-600 text-white text-xs font-bold
                     px-2 py-1 rounded">
            ✔ Còn hàng
        </span>
    @endif

    {{-- ================= IMAGE ================= --}}
    <a href="{{ route('product.show',$product->slug) }}"
       class="block h-[224px] bg-white
              flex items-center justify-center
              overflow-hidden">
        <img
            src="{{ $product->image
                ? asset('uploads/products/main/'.$product->image)
                : 'https://via.placeholder.com/400x400?text=No+Image' }}"
            alt="{{ $product->name }}"
            class="max-w-full max-h-full
                   object-contain
                   transition duration-300
                   group-hover:scale-105">
    </a>

    {{-- ================= CONTENT ================= --}}
    <div class="p-5 flex flex-col flex-1">

        {{-- NAME --}}
        <h3 class="font-bold text-base mb-1
                   line-clamp-2 min-h-[40px]">
            <a href="{{ route('product.show',$product->slug) }}"
               class="hover:text-pink-600 transition">
                {{ $product->name }}
            </a>
        </h3>

        {{-- SHORT DESCRIPTION --}}
        @if($product->short_description)
        <p class="text-gray-500 text-sm
                  line-clamp-2 min-h-[36px] mb-2">
            {{ $product->short_description }}
        </p>
        @endif

        {{-- RATING --}}
        <div class="flex items-center gap-1
                    text-yellow-400 text-sm mb-2">
            @for($i=1;$i<=5;$i++)
                {{ $i <= round($product->average_rating ?? 0) ? '★' : '☆' }}
            @endfor
            <span class="text-gray-400 text-xs ml-1">
                ({{ $product->review_count ?? 0 }})
            </span>
        </div>

        {{-- PRICE --}}
        <div class="mb-4">
            @if($product->sale_price)
                <span class="text-pink-600 font-extrabold text-lg">
                    {{ number_format($product->sale_price) }}₫
                </span>
                <span class="line-through text-gray-400 text-sm ml-1">
                    {{ number_format($product->price) }}₫
                </span>
            @else
                <span class="text-pink-600 font-extrabold text-lg">
                    {{ number_format($product->price) }}₫
                </span>
            @endif
        </div>

        {{-- ================= ACTION ================= --}}
        <div class="mt-auto flex justify-between
                    items-center border-t pt-3">

            <a href="{{ route('product.show',$product->slug) }}"
               class="text-pink-600 font-semibold
                      text-sm hover:underline">
                Xem chi tiết →
            </a>

            {{-- CART --}}
            @auth
                @if($product->stock > 0)
                <form method="POST"
                      action="{{ route('cart.add',$product->id) }}">
                    @csrf
                    <button
                        title="Thêm vào giỏ"
                        class="w-10 h-10 rounded-full
                               bg-pink-600 hover:bg-pink-700
                               text-white flex items-center
                               justify-center shadow transition">
                        <i class="fas fa-cart-plus"></i>
                    </button>
                </form>
                @else
                <button disabled
                        class="w-10 h-10 rounded-full
                               bg-gray-300 text-gray-500
                               flex items-center justify-center">
                    <i class="fas fa-cart-shopping"></i>
                </button>
                @endif
            @else
                <a href="{{ route('login') }}"
                   title="Đăng nhập để mua"
                   class="w-10 h-10 rounded-full
                          bg-gray-300 text-gray-700
                          flex items-center justify-center">
                    <i class="fas fa-cart-shopping"></i>
                </a>
            @endauth

        </div>
    </div>
</div>
