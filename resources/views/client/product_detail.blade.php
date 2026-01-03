@extends('layouts.client')

@section('content')

<div class="grid grid-cols-2 gap-10">
    <img src="/uploads/products/{{ $product->image }}" class="rounded shadow">

    <div>
        <h1 class="text-3xl font-bold">{{ $product->name }}</h1>
        <p class="text-pink-600 text-xl mt-2">
            {{ number_format($product->price) }}đ
        </p>

        <p class="mt-4 text-gray-700">{{ $product->description }}</p>

        @auth
        <form method="POST" action="{{ route('cart.add',$product->id) }}">
            @csrf
            <button class="mt-6 bg-green-500 text-white px-6 py-2 rounded">
                Thêm giỏ hàng
            </button>
        </form>
        @else
        <a href="/login" class="text-red-500 mt-6 block">
            Đăng nhập để mua hàng
        </a>
        @endauth
    </div>
</div>

@endsection
