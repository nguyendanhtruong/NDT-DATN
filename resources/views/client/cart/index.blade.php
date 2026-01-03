@extends('layouts.client')

@section('title', 'Giỏ hàng - BeautyShop')

@section('content')
<div class="max-w-6xl mx-auto py-12 px-4">
    <h1 class="text-5xl font-extrabold text-center mb-12 text-gray-800">
        Giỏ hàng của bạn
    </h1>

    @if($carts->count() > 0)
        <div class="bg-white rounded-3xl shadow-2xl overflow-hidden">
            <div class="p-8 space-y-10">

                @foreach($carts as $item)
                    <div class="flex flex-col md:flex-row items-center gap-8 border-b pb-10 last:border-0 last:pb-0">

                        <!-- ẢNH SẢN PHẨM -->
                        <div class="w-40 h-40 flex-shrink-0">
                            <img
                                src="{{ asset('uploads/products/main/' . $item->product->image) }}"
                                alt="{{ $item->product->name }}"
                                class="w-full h-full object-cover rounded-2xl shadow-lg"
                            >
                        </div>

                        <!-- TÊN + GIÁ -->
                        <div class="flex-1 text-center md:text-left">
                            <h3 class="text-2xl font-bold text-gray-800 mb-3">
                                {{ $item->product->name }}
                            </h3>

                            <p class="text-pink-600 font-extrabold text-3xl">
                                {{ number_format($item->price_at_cart) }}₫
                            </p>
                        </div>

                        <!-- SỐ LƯỢNG -->
                        <div class="flex items-center gap-4">
                            <form
                                action="{{ route('cart.update', $item->id) }}"
                                method="POST"
                                class="flex items-center bg-gray-50 rounded-full shadow-inner"
                            >
                                @csrf
                                @method('PATCH')

                                <button
                                    type="button"
                                    onclick="this.parentNode.querySelector('input').stepDown()"
                                    class="bg-gray-200 hover:bg-gray-300 w-12 h-12 rounded-l-full text-xl font-bold"
                                >−</button>

                                <input
                                    type="number"
                                    name="quantity"
                                    value="{{ $item->quantity }}"
                                    min="1"
                                    class="w-24 text-center text-xl font-bold py-3 focus:outline-none"
                                >

                                <button
                                    type="button"
                                    onclick="this.parentNode.querySelector('input').stepUp()"
                                    class="bg-gray-200 hover:bg-gray-300 w-12 h-12 rounded-r-full text-xl font-bold"
                                >+</button>

                                <button
                                    type="submit"
                                    class="ml-4 bg-pink-600 hover:bg-pink-700 text-white font-bold px-6 py-3 rounded-full shadow-md"
                                >
                                    Cập nhật
                                </button>
                            </form>
                        </div>

                        <!-- THÀNH TIỀN -->
                        <div class="text-center md:text-right">
                            <p class="text-3xl font-extrabold text-pink-600">
                                {{ number_format($item->price_at_cart * $item->quantity) }}₫
                            </p>
                        </div>

                        <!-- XOÁ -->
                        <div>
                            <form
                                action="{{ route('cart.remove', $item->id) }}"
                                method="POST"
                                onsubmit="return confirm('Xóa sản phẩm này?')"
                            >
                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    class="text-red-600 hover:text-red-800 text-3xl"
                                >
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- TỔNG TIỀN -->
            <div class="bg-gradient-to-r from-pink-50 to-purple-50 p-10 text-center md:text-right">
                <p class="text-4xl font-extrabold text-pink-600 mb-8">
                    Tổng tiền:
                    <span class="text-5xl">
                        {{ number_format($total) }}₫
                    </span>
                </p>

                <a
                    href="{{ route('checkout') }}"
                    class="inline-block bg-gradient-to-r from-pink-600 to-purple-700 hover:from-pink-700 hover:to-purple-800 text-white font-extrabold text-2xl px-16 py-6 rounded-full shadow-2xl"
                >
                    Thanh toán ngay →
                </a>
            </div>
        </div>
    @else
        <div class="text-center py-32 bg-white rounded-3xl shadow-2xl">
            <i class="fas fa-shopping-cart text-9xl text-gray-200 mb-10"></i>
            <p class="text-4xl font-bold text-gray-600 mb-10">
                Giỏ hàng trống
            </p>

            <a
                href="{{ route('shop') }}"
                class="inline-block bg-gradient-to-r from-pink-600 to-purple-700 text-white font-extrabold text-2xl px-16 py-6 rounded-full shadow-2xl"
            >
                Mua sắm ngay →
            </a>
        </div>
    @endif
</div>
@endsection
