@extends('layouts.client')

@section('title', 'Giỏ hàng - Truongcosmetics')

@section('content')
<div class="min-h-screen bg-gradient-to-b from-pink-50/70 via-purple-50/50 to-white py-12 px-4">
    <div class="max-w-7xl mx-auto">

        {{-- TITLE --}}
        <div class="text-center mb-16">
            <h1 class="text-5xl md:text-6xl font-extrabold bg-gradient-to-r from-pink-600 to-purple-600 bg-clip-text text-transparent">
                🛒 Giỏ hàng của bạn
            </h1>
            <p class="mt-4 text-lg text-gray-600">
                Kiểm tra lại sản phẩm trước khi thanh toán nhé ✨
            </p>
        </div>

        @if($carts->count())

        <div class="bg-white/90 backdrop-blur rounded-3xl shadow-2xl border border-pink-100 overflow-hidden">

            {{-- HEADER --}}
            <div class="hidden lg:grid grid-cols-12 px-10 py-5 bg-pink-50 text-sm font-semibold text-gray-600 border-b">
                <div class="col-span-6">Sản phẩm</div>
                <div class="col-span-2 text-center">Đơn giá</div>
                <div class="col-span-2 text-center">Số lượng</div>
                <div class="col-span-2 text-right">Thành tiền</div>
            </div>

            {{-- ITEMS --}}
            <div class="divide-y divide-pink-100">
                @foreach($carts as $item)
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-center px-6 lg:px-10 py-8 hover:bg-pink-50/40 transition">

                    {{-- PRODUCT --}}
                    <div class="lg:col-span-6 flex gap-6 items-center">
                        <img
                            src="{{ asset('uploads/products/main/'.$item->product->image) }}"
                            class="w-28 h-28 object-cover rounded-2xl shadow"
                        >
                        <div>
                            <h3 class="text-xl font-bold text-gray-800">
                                {{ $item->product->name }}
                            </h3>
                            <p class="text-sm text-gray-500 mt-1">
                                Còn {{ $item->product->stock }} sản phẩm
                            </p>

                            <form action="{{ route('cart.remove', $item->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Xóa sản phẩm này khỏi giỏ hàng?')"
                                  class="mt-2">
                                @csrf
                                @method('DELETE')
                                <button class="text-sm text-red-500 hover:underline">
                                    Xóa
                                </button>
                            </form>
                        </div>
                    </div>

                    {{-- PRICE --}}
                    <div class="lg:col-span-2 text-center font-semibold text-gray-700">
                        {{ number_format($item->price_at_cart) }}₫
                    </div>

                    {{-- QUANTITY --}}
                    <div class="lg:col-span-2 flex justify-center">
                        <form action="{{ route('cart.update', $item->id) }}"
                              method="POST"
                              class="cart-form flex items-center border rounded-full overflow-hidden bg-white shadow-sm">
                            @csrf
                            @method('PATCH')

                            <button type="button"
                                    class="qty-btn w-10 h-10 bg-pink-50 hover:bg-pink-100 text-pink-600"
                                    data-type="minus">−</button>

                            <input type="number"
                                   name="quantity"
                                   value="{{ $item->quantity }}"
                                   min="1"
                                   max="{{ $item->product->stock }}"
                                   class="qty-input w-16 text-center font-bold focus:outline-none">

                            <button type="button"
                                    class="qty-btn w-10 h-10 bg-pink-50 hover:bg-pink-100 text-pink-600"
                                    data-type="plus">+</button>
                        </form>
                    </div>

                    {{-- TOTAL --}}
                    <div class="lg:col-span-2 text-right font-extrabold text-xl text-pink-600">
                        {{ number_format($item->price_at_cart * $item->quantity) }}₫
                    </div>
                </div>
                @endforeach
            </div>

            {{-- SUMMARY --}}
            <div class="bg-gradient-to-r from-pink-50 to-purple-50 px-8 py-10 flex flex-col lg:flex-row justify-between items-center gap-8 border-t">

                <a href="{{ route('shop') }}"
                   class="text-gray-600 hover:text-pink-600 font-semibold">
                    ← Tiếp tục mua sắm
                </a>

                <div class="text-center lg:text-right">
                    <p class="text-gray-600 mb-1">
                        Tổng thanh toán ({{ $carts->count() }} sản phẩm)
                    </p>
                    <p class="text-5xl font-black text-pink-600">
                        {{ number_format($total) }}₫
                    </p>
                </div>

                <a href="{{ route('checkout') }}"
                   class="bg-gradient-to-r from-pink-600 to-purple-700
                          hover:from-pink-700 hover:to-purple-800
                          text-white font-bold text-xl
                          px-14 py-6 rounded-full shadow-xl transition">
                    Thanh toán →
                </a>
            </div>

        </div>

        @else

        {{-- EMPTY --}}
        <div class="bg-white rounded-3xl shadow-xl py-24 text-center">
            <p class="text-4xl font-bold text-gray-600 mb-6">
                Giỏ hàng trống 😔
            </p>
            <a href="{{ route('shop') }}"
               class="inline-block bg-pink-600 hover:bg-pink-700
                      text-white font-bold text-xl
                      px-14 py-6 rounded-full shadow">
                Mua sắm ngay →
            </a>
        </div>

        @endif

    </div>
</div>

{{-- JS QUANTITY --}}
<script>
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.cart-form').forEach(form => {
        const input = form.querySelector('.qty-input');
        const max = parseInt(input.max);

        form.querySelectorAll('.qty-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                let qty = parseInt(input.value);

                if (btn.dataset.type === 'plus') {
                    qty = Math.min(max, qty + 1);
                } else {
                    qty = Math.max(1, qty - 1);
                }

                input.value = qty;
                form.submit();
            });
        });
    });
});
</script>
@endsection
