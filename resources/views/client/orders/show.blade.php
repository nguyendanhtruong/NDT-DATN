@extends('layouts.client')

@section('title','Chi tiết đơn hàng')

@section('content')
<div class="max-w-6xl mx-auto py-16 px-4">

    <h1 class="text-4xl font-extrabold mb-6">
        🧾 Chi tiết đơn hàng
    </h1>

    <p class="mb-10 text-xl">
        Mã đơn:
        <span class="text-pink-600 font-bold">
            {{ $order->order_code }}
        </span>
    </p>

    <!-- THÔNG TIN -->
    <div class="grid md:grid-cols-2 gap-8 mb-12">
        <div class="bg-white p-8 rounded-2xl shadow">
            <h2 class="font-bold text-pink-600 mb-4">Thông tin nhận hàng</h2>
            <p><b>Họ tên:</b> {{ $order->customer_name }}</p>
            <p><b>SĐT:</b> {{ $order->customer_phone }}</p>
            <p><b>Email:</b> {{ $order->customer_email ?? '—' }}</p>
            <p><b>Địa chỉ:</b> {{ $order->customer_address }}</p>
        </div>

        <div class="bg-white p-8 rounded-2xl shadow">
            <h2 class="font-bold text-pink-600 mb-4">Trạng thái</h2>
            <p><b>Thanh toán:</b> {{ strtoupper($order->payment_method) }}</p>
            <p><b>Trạng thái:</b> {{ ucfirst($order->status) }}</p>
            <p><b>Ngày đặt:</b> {{ $order->created_at->format('d/m/Y H:i') }}</p>
        </div>
    </div>

    <!-- SẢN PHẨM -->
    <div class="bg-white p-8 rounded-2xl shadow mb-12">
        <h2 class="text-2xl font-bold mb-6 text-pink-600">
            🛍 Sản phẩm đã mua
        </h2>

        @foreach($order->details as $item)
        <div class="flex gap-6 items-center border-b py-6 last:border-0">

            <!-- ẢNH SẢN PHẨM (ĐÃ CHUẨN HÓA) -->
            <img
                src="{{ $item->product?->image_url }}"
                alt="{{ $item->product_name }}"
                class="w-28 h-28 object-cover rounded-xl border"
            >

            <div class="flex-1">
                <h3 class="font-bold text-lg">
                    {{ $item->product_name }}
                </h3>
                <p>Số lượng: {{ $item->quantity }}</p>
            </div>

            <div class="text-right">
                <p class="text-gray-500">
                    {{ number_format($item->price) }}₫
                </p>
                <p class="text-pink-600 font-bold text-xl">
                    {{ number_format($item->subtotal) }}₫
                </p>
            </div>
        </div>
        @endforeach
    </div>

    <!-- TỔNG TIỀN -->
    <div class="bg-pink-50 p-8 rounded-2xl text-right shadow">
        <p>Tạm tính: {{ number_format($order->total_amount - $order->shipping_fee) }}₫</p>
        <p>Phí ship: {{ number_format($order->shipping_fee) }}₫</p>
        <p class="text-3xl font-bold text-pink-600 mt-4">
            Tổng: {{ number_format($order->total_amount) }}₫
        </p>
    </div>

    <div class="text-center mt-10">
        <a href="{{ route('orders.index') }}"
           class="inline-block bg-gray-800 text-white px-10 py-4 rounded-full">
            ← Quay lại đơn hàng
        </a>
    </div>

</div>
@endsection
