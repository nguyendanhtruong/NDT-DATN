@extends('layouts.client')

@section('title', 'Đơn hàng của tôi')

@section('content')
<div class="max-w-6xl mx-auto py-16 px-4">

    {{-- =====================================================
        TIÊU ĐỀ TRANG
        - Hiển thị danh sách đơn hàng của người dùng
        - Cho phép theo dõi trạng thái + thao tác huỷ / nhận hàng
    ===================================================== --}}
    <div class="text-center mb-14">
        <h1 class="text-4xl md:text-5xl font-extrabold text-gray-800 mb-3">
            🧾 Đơn hàng của tôi
        </h1>
        <p class="text-gray-500">
            Theo dõi trạng thái và chi tiết các đơn hàng bạn đã đặt
        </p>
    </div>

    @if($orders->count())

    {{-- =====================================================
        DANH SÁCH ĐƠN HÀNG
    ===================================================== --}}
    <div class="space-y-10">

        @foreach($orders as $order)

        @php
            /*
            |--------------------------------------------------------------------------
            | MAP TRẠNG THÁI ĐƠN HÀNG
            | - Phải đồng bộ với OrderController + Database
            |--------------------------------------------------------------------------
            | pending   : Đang chờ xác nhận
            | confirmed : Admin đã xác nhận
            | shipping  : Đang giao
            | delivered : Đã giao (user xác nhận)
            | cancelled : Đã huỷ (user)
            */
            $statusMap = [
                'pending'   => ['label' => 'Đang chờ',    'color' => 'bg-yellow-500', 'icon' => '⏳'],
                'confirmed' => ['label' => 'Đã xác nhận', 'color' => 'bg-blue-600',   'icon' => '✔️'],
                'shipping'  => ['label' => 'Đang giao',   'color' => 'bg-purple-600', 'icon' => '🚚'],
                'delivered' => ['label' => 'Đã giao',     'color' => 'bg-green-600',  'icon' => '🎉'],
                'cancelled' => ['label' => 'Đã huỷ',      'color' => 'bg-red-600',    'icon' => '❌'],
            ];

            $status = $statusMap[$order->status]
                ?? ['label' => 'Không xác định', 'color' => 'bg-gray-500', 'icon' => '❓'];
        @endphp

        <div class="bg-white rounded-3xl shadow
                    hover:shadow-2xl transition
                    border border-gray-100 overflow-hidden">

            {{-- ================= HEADER ================= --}}
            <div class="flex flex-col md:flex-row md:items-center
                        justify-between gap-6
                        px-8 py-6 bg-gray-50 border-b">

                {{-- MÃ + NGÀY --}}
                <div>
                    <p class="text-sm text-gray-500">Mã đơn hàng</p>
                    <p class="text-xl font-extrabold text-pink-600">
                        #{{ $order->order_code }}
                    </p>
                    <p class="text-xs text-gray-400 mt-1">
                        {{ $order->created_at->format('d/m/Y H:i') }}
                    </p>
                </div>

                {{-- TRẠNG THÁI --}}
                <span class="inline-flex items-center gap-2 px-5 py-2
                             rounded-full text-sm font-bold text-white
                             {{ $status['color'] }}">
                    {{ $status['icon'] }} {{ $status['label'] }}
                </span>
            </div>

            {{-- ================= BODY ================= --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 px-8 py-8">

                {{-- PHƯƠNG THỨC THANH TOÁN --}}
                <div>
                    <p class="text-sm text-gray-500 mb-1">
                        Phương thức thanh toán
                    </p>
                    <p class="font-semibold uppercase text-gray-700">
                        {{ $order->payment_method }}
                    </p>
                </div>

                {{-- TỔNG TIỀN --}}
                <div class="md:text-center">
                    <p class="text-sm text-gray-500 mb-1">
                        Tổng tiền
                    </p>
                    <p class="text-3xl font-extrabold text-pink-600">
                        {{ number_format($order->total_amount) }}₫
                    </p>
                </div>

                {{-- HÀNH ĐỘNG --}}
                <div class="md:text-right flex items-center md:justify-end gap-3">

                    {{-- XEM CHI TIẾT --}}
                    <a href="{{ route('orders.show', $order) }}"
                       class="bg-pink-600 hover:bg-pink-700
                              text-white font-bold
                              px-6 py-3 rounded-xl transition">
                        Xem chi tiết →
                    </a>

                    {{-- HUỶ ĐƠN (CHỈ KHI PENDING) --}}
                    @if($order->status === 'pending')
                    <form action="{{ route('orders.cancel', $order) }}"
                          method="POST"
                          onsubmit="return confirm('Bạn có chắc chắn muốn huỷ đơn hàng này?');">
                        @csrf
                        @method('PATCH')

                        <button type="submit"
                                class="bg-red-600 hover:bg-red-700
                                       text-white font-bold
                                       px-6 py-3 rounded-xl transition">
                            ❌ Huỷ đơn
                        </button>
                    </form>
                    @endif

                    {{-- XÁC NHẬN ĐÃ NHẬN HÀNG (CHỈ KHI SHIPPING) --}}
                    @if($order->status === 'shipping')
                    <form action="{{ route('orders.received', $order) }}"
                          method="POST"
                          onsubmit="return confirm('Xác nhận bạn đã nhận được hàng?');">
                        @csrf
                        @method('PATCH')

                        <button type="submit"
                                class="bg-green-600 hover:bg-green-700
                                       text-white font-bold
                                       px-6 py-3 rounded-xl transition">
                            ✅ Đã nhận hàng
                        </button>
                    </form>
                    @endif

                </div>
            </div>
        </div>

        @endforeach
    </div>

    @else

    {{-- =====================================================
        TRẠNG THÁI RỖNG (CHƯA CÓ ĐƠN)
    ===================================================== --}}
    <div class="bg-white rounded-3xl shadow-lg py-28 text-center">
        <div class="text-8xl mb-6">📦</div>
        <p class="text-2xl font-extrabold text-gray-700 mb-3">
            Bạn chưa có đơn hàng nào
        </p>
        <p class="text-gray-500 mb-8">
            Hãy khám phá sản phẩm và bắt đầu mua sắm ngay hôm nay
        </p>
        <a href="{{ route('shop') }}"
           class="inline-block bg-pink-600 hover:bg-pink-700
                  text-white font-bold
                  px-10 py-4 rounded-full transition">
            🛍️ Mua sắm ngay
        </a>
    </div>

    @endif
</div>
@endsection
