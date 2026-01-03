@extends('layouts.client')

@section('title', 'Đặt hàng thành công')

@section('content')

@if(!session('order_code'))
    <script>
        window.location.href = "{{ route('home') }}";
    </script>
@endif

<div class="max-w-3xl mx-auto py-24 px-4 text-center">
    <!-- ICON -->
    <div class="flex justify-center mb-8">
        <div class="w-24 h-24 bg-green-100 rounded-full flex items-center justify-center">
            <i class="fas fa-check text-green-600 text-5xl"></i>
        </div>
    </div>

    <!-- TITLE -->
    <h1 class="text-5xl font-extrabold text-green-600 mb-6">
        Đặt hàng thành công!
    </h1>

    <p class="text-xl text-gray-600 mb-4">
        Cảm ơn bạn đã mua sắm tại <b>BeautyShop</b> 💖
    </p>

    <!-- ORDER CODE -->
    <div class="bg-gray-50 border border-dashed border-pink-300 rounded-2xl py-6 px-4 mb-10">
        <p class="text-lg mb-2 text-gray-600">Mã đơn hàng của bạn</p>
        <p class="text-4xl font-extrabold text-pink-600 tracking-widest">
            {{ session('order_code') }}
        </p>
    </div>

    <!-- NOTE -->
    <p class="text-gray-500 mb-12">
        Chúng tôi sẽ sớm liên hệ xác nhận và giao hàng cho bạn trong thời gian sớm nhất.
    </p>

    <!-- ACTIONS -->
    <div class="flex flex-col sm:flex-row justify-center gap-6">
        <a href="{{ route('orders.index') }}"
           class="px-10 py-4 bg-gray-800 hover:bg-gray-900 text-white rounded-2xl text-lg font-bold transition shadow-lg">
            <i class="fas fa-receipt mr-2"></i>
            Xem đơn hàng
        </a>

        <a href="{{ route('shop') }}"
           class="px-10 py-4 bg-pink-600 hover:bg-pink-700 text-white rounded-2xl text-lg font-bold transition shadow-lg">
            <i class="fas fa-shopping-bag mr-2"></i>
            Tiếp tục mua sắm
        </a>
    </div>
</div>

@endsection
