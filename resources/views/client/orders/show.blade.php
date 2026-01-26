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

    <!-- ================= THÔNG TIN ================= -->
    <div class="grid md:grid-cols-2 gap-8 mb-12">

        <!-- THÔNG TIN NHẬN HÀNG -->
        <div class="bg-white p-8 rounded-2xl shadow">
            <h2 class="font-bold text-pink-600 mb-4">
                Thông tin nhận hàng
            </h2>
            <p><b>Họ tên:</b> {{ $order->customer_name }}</p>
            <p><b>SĐT:</b> {{ $order->customer_phone }}</p>
            <p><b>Email:</b> {{ $order->customer_email ?? '—' }}</p>
            <p><b>Địa chỉ:</b> {{ $order->customer_address }}</p>
        </div>

        <!-- TRẠNG THÁI -->
        <div class="bg-white p-8 rounded-2xl shadow space-y-2">
            <h2 class="font-bold text-pink-600 mb-4">
                Trạng thái đơn hàng
            </h2>

            <p>
                <b>Thanh toán:</b>
                {{ strtoupper($order->payment_method) }}
                (
                <span class="{{ $order->payment_status === 'paid' ? 'text-green-600' : 'text-red-600' }}">
                    {{ $order->payment_status === 'paid' ? 'Đã thanh toán' : 'Chưa thanh toán' }}
                </span>
                )
            </p>

            <p>
                <b>Trạng thái đơn:</b>
                <span class="font-semibold">
                    {{ $order->status_text }}
                </span>
            </p>

            <p>
                <b>Ngày đặt:</b>
                {{ $order->created_at->format('d/m/Y H:i') }}
            </p>

            {{-- HUỶ ĐƠN --}}
            @if($order->status === 'pending')
            <form method="POST"
                  action="{{ route('orders.cancel', $order) }}"
                  class="mt-6"
                  onsubmit="return confirm('Bạn chắc chắn muốn huỷ đơn hàng này?')">
                @csrf
                @method('PATCH')

                <button
                    class="bg-red-600 hover:bg-red-700
                           text-white px-6 py-3 rounded-xl font-semibold w-full">
                    ❌ Huỷ đơn hàng
                </button>
            </form>
            @endif

            {{-- XÁC NHẬN ĐÃ NHẬN --}}
            @if($order->status === 'shipping')
            <form method="POST"
                  action="{{ route('orders.received', $order) }}"
                  class="mt-4"
                  onsubmit="return confirm('Xác nhận bạn đã nhận được hàng?')">
                @csrf
                @method('PATCH')

                <button
                    class="bg-green-600 hover:bg-green-700
                           text-white px-6 py-3 rounded-xl font-semibold w-full">
                    ✅ Tôi đã nhận hàng
                </button>
            </form>
            @endif
        </div>
    </div>

    <!-- ================= VẬN CHUYỂN ================= -->
    @if($order->shipping)
    <div class="bg-blue-50 p-8 rounded-2xl shadow mb-12">
        <h2 class="text-xl font-bold mb-4 text-blue-700">
            🚚 Thông tin vận chuyển
        </h2>

        <p><b>Đơn vị vận chuyển:</b> {{ $order->shipping->carrier }}</p>
        <p><b>Mã vận đơn:</b> {{ $order->shipping->tracking_code }}</p>

        <p>
            <b>Trạng thái giao hàng:</b>
            <span class="font-semibold">
                {{ $order->shipping->status_text }}
            </span>
        </p>

        @if($order->shipping->shipped_at)
            <p><b>Ngày gửi:</b>
                {{ $order->shipping->shipped_at->format('d/m/Y H:i') }}
            </p>
        @endif

        @if($order->shipping->delivered_at)
            <p><b>Ngày giao:</b>
                {{ $order->shipping->delivered_at->format('d/m/Y H:i') }}
            </p>
        @endif
    </div>
    @endif

    <!-- ================= SẢN PHẨM ================= -->
    <div class="bg-white p-8 rounded-2xl shadow mb-12">
        <h2 class="text-2xl font-bold mb-6 text-pink-600">
            🛍 Sản phẩm đã mua
        </h2>

        @foreach($order->details as $item)
        <div class="flex gap-6 items-center border-b py-6 last:border-0">
          <img
    src="{{ $item->product_image
            ? asset('uploads/products/main/'.$item->product_image)
            : asset('uploads/products/main/no-image.png') }}"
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

    <!-- ================= TỔNG TIỀN ================= -->
    <div class="bg-pink-50 p-8 rounded-2xl text-right shadow">
        <p>Tạm tính: {{ number_format($order->subtotal) }}₫</p>
        <p>Phí ship: {{ number_format($order->shipping_fee) }}₫</p>
        <p class="text-3xl font-bold text-pink-600 mt-4">
            Tổng: {{ number_format($order->total_amount) }}₫
        </p>
    </div>

    <div class="text-center mt-10">
        <a href="{{ route('orders.index') }}"
           class="inline-block bg-gray-800 text-white
                  px-10 py-4 rounded-full hover:bg-gray-900">
            ← Quay lại đơn hàng
        </a>
    </div>

</div>
@endsection
