@extends('layouts.client')

@section('title', 'Đơn hàng của tôi')

@section('content')
<div class="max-w-6xl mx-auto py-16 px-4">
    <h1 class="text-5xl font-extrabold text-center mb-14 text-gray-800">
        📦 Đơn hàng của tôi
    </h1>

    @if($orders->count())
        <div class="space-y-8">
            @foreach($orders as $order)
                <div class="bg-white rounded-3xl shadow-xl p-8 hover:shadow-2xl transition">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-6">

                        <!-- LEFT -->
                        <div>
                            <p class="text-lg font-semibold">
                                Mã đơn:
                                <span class="text-pink-600 font-extrabold">
                                    {{ $order->order_code }}
                                </span>
                            </p>

                            <p class="text-gray-500 mt-1">
                                Ngày đặt: {{ $order->created_at->format('d/m/Y H:i') }}
                            </p>

                            <p class="mt-2">
                                Thanh toán:
                                <span class="font-bold">
                                    {{ strtoupper($order->payment_method) }}
                                </span>
                            </p>
                        </div>

                        <!-- CENTER -->
                        <div class="text-center">
                            <p class="text-gray-600">Tổng tiền</p>
                            <p class="text-3xl font-extrabold text-pink-600">
                                {{ number_format($order->total_amount) }}₫
                            </p>
                        </div>

                        <!-- RIGHT -->
                        <div class="flex flex-col items-center gap-4">
                            {{-- Trạng thái --}}
                            <span class="px-6 py-2 rounded-full text-white font-bold
                                @if($order->status === 'pending') bg-yellow-500
                                @elseif($order->status === 'confirmed') bg-blue-600
                                @elseif($order->status === 'shipping') bg-purple-600
                                @elseif($order->status === 'completed') bg-green-600
                                @else bg-red-600 @endif">
                                {{ ucfirst($order->status) }}
                            </span>

                            <a href="{{ route('orders.show', $order->id) }}"
                               class="text-pink-600 font-bold hover:underline">
                                Xem chi tiết →
                            </a>
                        </div>

                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="text-center py-24 bg-white rounded-3xl shadow-xl">
            <i class="fas fa-box-open text-9xl text-gray-200 mb-8"></i>
            <p class="text-3xl font-bold text-gray-600 mb-8">
                Bạn chưa có đơn hàng nào
            </p>
            <a href="{{ route('shop') }}"
               class="inline-block bg-pink-600 text-white font-extrabold px-14 py-5 rounded-full text-xl">
                Mua sắm ngay →
            </a>
        </div>
    @endif
</div>
@endsection
