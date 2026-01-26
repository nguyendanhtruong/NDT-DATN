@extends('layouts.client')

@section('title','Thanh toán MoMo')

@section('content')
<div class="max-w-xl mx-auto py-16 px-4">
    <div class="bg-white rounded-3xl shadow-2xl p-10 text-center">

        <h1 class="text-4xl font-extrabold text-pink-600 mb-6">
            Thanh toán MoMo
        </h1>

        <p class="text-lg text-gray-600 mb-8">
            Vui lòng quét mã QR MoMo bên dưới để thanh toán đơn hàng
        </p>

        <!-- QR MOMO -->
        <div class="flex justify-center mb-6">
            <img src="{{ asset('uploads/products/main/momo.png') }}"
                 alt="QR MoMo"
                 class="w-72 h-72 object-contain rounded-2xl shadow-lg">
        </div>

        <!-- THÔNG TIN ĐƠN -->
        <div class="bg-pink-50 border border-pink-200 rounded-2xl p-6 mb-8 text-left">
            <p class="mb-2">
                <b>Mã đơn hàng:</b>
                <span class="text-pink-600 font-bold">{{ $order->order_code }}</span>
            </p>
            <p class="mb-2">
                <b>Số tiền:</b>
                <span class="text-pink-600 font-bold">
                    {{ number_format($order->total_amount) }}₫
                </span>
            </p>
            <p class="mb-2">
                <b>Người nhận:</b> Nguyễn Danh Trường
            </p>
            <p class="text-red-600 font-semibold">
                ⚠️ Nội dung chuyển tiền: {{ $order->order_code }}
            </p>
        </div>

        <!-- FORM XÁC NHẬN -->
        <form method="POST" action="{{ route('momo.confirm', $order->id) }}">
            @csrf
            <button
                class="w-full bg-gradient-to-r from-pink-600 to-purple-700
                       text-white font-extrabold text-xl py-5 rounded-2xl
                       hover:scale-105 transition">
                Tôi đã thanh toán
            </button>
        </form>

        <a href="{{ route('orders.index') }}"
           class="block mt-6 text-gray-500 hover:text-pink-600">
            ← Quay lại đơn hàng
        </a>
    </div>
</div>
@endsection
