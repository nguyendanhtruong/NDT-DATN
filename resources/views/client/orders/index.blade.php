@extends('layouts.client')

@section('title', 'Đơn hàng của tôi')

@section('content')
<div class="max-w-6xl mx-auto py-14 px-4">

    <!-- TITLE -->
    <h1 class="text-4xl md:text-5xl font-extrabold text-center mb-12 text-gray-800">
        🛒 Đơn hàng của tôi
    </h1>

    @if($orders->count())
        <div class="space-y-6">
            @foreach($orders as $order)
                <div class="bg-white rounded-2xl shadow-md hover:shadow-xl transition-all p-6 md:p-8">

                    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 items-center">

                        <!-- MÃ + NGÀY -->
                        <div>
                            <p class="text-sm text-gray-500">Mã đơn hàng</p>
                            <p class="text-lg font-extrabold text-pink-600">
                                #{{ $order->order_code }}
                            </p>
                            <p class="text-sm text-gray-400 mt-1">
                                {{ $order->created_at->format('d/m/Y H:i') }}
                            </p>
                        </div>

                        <!-- THANH TOÁN -->
                        <div>
                            <p class="text-sm text-gray-500">Thanh toán</p>
                            <p class="font-semibold uppercase">
                                {{ $order->payment_method }}
                            </p>
                        </div>

                        <!-- TỔNG TIỀN -->
                        <div class="md:text-center">
                            <p class="text-sm text-gray-500">Tổng tiền</p>
                            <p class="text-2xl font-extrabold text-pink-600">
                                {{ number_format($order->total_amount) }}₫
                            </p>
                        </div>

                        <!-- TRẠNG THÁI + ACTION -->
                        <div class="flex md:flex-col md:items-end justify-between gap-4">

                            <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full text-sm font-bold text-white
                                @if($order->status === 'pending') bg-yellow-500
                                @elseif($order->status === 'confirmed') bg-blue-600
                                @elseif($order->status === 'shipping') bg-purple-600
                                @elseif($order->status === 'completed') bg-green-600
                                @else bg-red-600 @endif">
                                
                                @if($order->status === 'pending') ⏳
                                @elseif($order->status === 'confirmed') ✔️
                                @elseif($order->status === 'shipping') 🚚
                                @elseif($order->status === 'completed') 🎉
                                @else ❌ @endif

                                {{ ucfirst($order->status) }}
                            </span>

                            <a href="{{ route('orders.show', $order->id) }}"
                               class="text-pink-600 font-bold hover:underline text-sm">
                                Xem chi tiết →
                            </a>
                        </div>

                    </div>
                </div>
            @endforeach
        </div>

    @else
        <!-- EMPTY -->
        <div class="bg-white rounded-2xl shadow-lg py-20 text-center">
            <i class="fas fa-box-open text-8xl text-gray-200 mb-6"></i>
            <p class="text-2xl font-bold text-gray-600 mb-6">
                Bạn chưa có đơn hàng nào
            </p>
            <a href="{{ route('shop') }}"
               class="inline-flex items-center gap-2 bg-pink-600 hover:bg-pink-700 text-white font-bold px-10 py-4 rounded-full text-lg transition">
                🛍️ Mua sắm ngay
            </a>
        </div>
    @endif

</div>
@endsection
