<div class="bg-white rounded-2xl shadow hover:shadow-2xl transition overflow-hidden group flex flex-col">

    <!-- IMAGE -->
    <a href="{{ route('product.show',$product->slug) }}" class="overflow-hidden">
        <img
            src="{{ $product->image
                ? asset('uploads/products/main/'.$product->image)
                : 'https://via.placeholder.com/400x400?text=No+Image' }}"
            class="w-full h-64 object-cover group-hover:scale-110 transition duration-300">
    </a>

    <!-- CONTENT -->
    <div class="p-6 flex flex-col flex-1">

        <!-- NAME -->
        <h3 class="font-bold text-lg mb-3 line-clamp-2">
            <a href="{{ route('product.show',$product->slug) }}"
               class="hover:text-pink-600 transition">
                {{ $product->name }}
            </a>
        </h3>

        <!-- PRICE -->
        <div class="mb-5">
            @if($product->sale_price)
                <span class="text-pink-600 font-extrabold text-xl">
                    {{ number_format($product->sale_price) }}₫
                </span>
                <span class="line-through text-gray-400 ml-2">
                    {{ number_format($product->price) }}₫
                </span>
            @else
                <span class="text-pink-600 font-extrabold text-xl">
                    {{ number_format($product->price) }}₫
                </span>
            @endif
        </div>

        <!-- ACTIONS -->
        <div class="mt-auto flex justify-between items-center border-t pt-4">

            <!-- VIEW DETAIL -->
            <a href="{{ route('product.show',$product->slug) }}"
               class="text-pink-600 font-semibold hover:underline">
                Xem chi tiết →
            </a>

            <!-- ICON CART -->
            @auth
            <form method="POST" action="{{ route('cart.add',$product->id) }}">
                @csrf
                <button
                    title="Thêm vào giỏ hàng"
                    class="w-11 h-11 rounded-full bg-pink-600 hover:bg-pink-700
                           text-white flex items-center justify-center shadow-lg transition">
                    <i class="fas fa-cart-plus text-lg"></i>
                </button>
            </form>
            @else
            <a href="{{ route('login') }}"
               title="Đăng nhập để mua"
               class="w-11 h-11 rounded-full bg-gray-300
                      text-gray-700 flex items-center justify-center">
                <i class="fas fa-cart-shopping"></i>
            </a>
            @endauth

        </div>
    </div>
</div>
