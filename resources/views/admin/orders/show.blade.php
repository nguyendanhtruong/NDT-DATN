@extends('admin.layouts.admin')
@section('title','Chi tiết đơn hàng')

@section('content')

<h1 class="text-3xl font-bold mb-6">
    Đơn hàng <span class="text-pink-600">{{ $order->order_code }}</span>
</h1>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

<!-- ================= SẢN PHẨM ================= -->
<div class="lg:col-span-2 bg-white p-6 rounded-2xl shadow">
    <h2 class="text-xl font-bold mb-4">Danh sách sản phẩm</h2>

    @foreach($order->details as $item)
        <div class="flex gap-4 border-b py-4 last:border-0">
            <img src="{{ asset('uploads/products/main/'.$item->product_image) }}"
                 class="w-20 h-20 object-cover rounded-lg border">

            <div class="flex-1">
                <p class="font-semibold text-lg">{{ $item->product_name }}</p>
                <p class="text-gray-600">
                    SL: {{ $item->quantity }} × {{ number_format($item->price) }}₫
                </p>
            </div>

            <div class="font-bold text-pink-600 text-lg">
                {{ number_format($item->subtotal) }}₫
            </div>
        </div>
    @endforeach
</div>

<!-- ================= THÔNG TIN ĐƠN ================= -->
<div class="bg-white p-6 rounded-2xl shadow space-y-4">

    <h2 class="text-xl font-bold">Thông tin đơn hàng</h2>

    <p><b>Khách hàng:</b> {{ $order->customer_name }}</p>
    <p><b>SĐT:</b> {{ $order->customer_phone }}</p>
    <p><b>Email:</b> {{ $order->customer_email ?? '—' }}</p>
    <p><b>Địa chỉ:</b> {{ $order->customer_address }}</p>

    <hr>

    <p class="text-lg">
        <b>Tổng tiền:</b>
        <span class="text-pink-600 font-bold text-xl">
            {{ number_format($order->total_amount) }}₫
        </span>
    </p>

    <p>
        <b>Thanh toán:</b>
        {{ strtoupper($order->payment_method) }}
        —
        <span class="{{ $order->payment_status === 'paid' ? 'text-green-600' : 'text-red-600' }}">
            {{ ucfirst($order->payment_status) }}
        </span>
    </p>

    <p>
        <b>Trạng thái đơn:</b>
        <span class="font-semibold text-blue-600">
            {{ $order->status_text }}
        </span>
    </p>

    {{-- AUTO CONFIRM --}}
    @if($order->status === 'pending')
        <p class="text-sm text-gray-500">
            ⏱ Tự động xác nhận sau:
            {{ $order->created_at->addDay()->diffForHumans() }}
        </p>
    @endif

    <hr>

    <!-- ================= XỬ LÝ ĐƠN HÀNG ================= -->
    <h2 class="text-xl font-bold">Xử lý đơn hàng</h2>

    {{-- ===== PENDING ===== --}}
    @if($order->status === 'pending')

        <form method="POST" action="{{ route('admin.orders.update',$order) }}">
            @csrf
            @method('PUT')
            <input type="hidden" name="status" value="confirmed">

            <button class="w-full bg-green-600 hover:bg-green-700
                           text-white font-bold py-3 rounded-lg mt-2">
                ✅ Xác nhận đơn hàng
            </button>
        </form>

        <form method="POST"
              action="{{ route('admin.orders.update',$order) }}"
              class="mt-2">
            @csrf
            @method('PUT')
            <input type="hidden" name="status" value="cancelled">

            <button class="w-full bg-red-600 hover:bg-red-700
                           text-white font-bold py-3 rounded-lg">
                ❌ Huỷ đơn hàng
            </button>
        </form>
    @endif

    {{-- ===== CONFIRMED ===== --}}
    @if($order->status === 'confirmed')
        <p class="text-green-600 font-semibold">
            ✔ Đơn hàng đã xác nhận
        </p>

        @if(!$order->shipping)
            <a href="{{ route('admin.shippings.create',$order) }}"
               class="block bg-blue-600 hover:bg-blue-700
                      text-white text-center py-3 rounded-lg font-bold mt-3">
                🚚 Tạo vận đơn
            </a>
        @endif
    @endif

{{-- ===== ADMIN ĐÁNH DẤU ĐÃ GIAO ===== --}}
@if(in_array($order->status, ['confirmed','shipping']))

    <p class="text-blue-600 font-semibold mb-3">
        🚚 {{ $order->status === 'confirmed'
                ? 'Đơn đã xác nhận – chưa tạo vận đơn'
                : 'Đang giao hàng'
           }}
    </p>

    <form method="POST"
          action="{{ route('admin.orders.update', $order) }}">
        @csrf
        @method('PUT')
        <input type="hidden" name="status" value="delivered">

        <button
            onclick="return confirm('Xác nhận đơn hàng đã giao thành công?')"
            class="w-full bg-green-600 hover:bg-green-700
                   text-white font-bold py-3 rounded-lg">
            ✔ Đánh dấu đã giao
        </button>
    </form>
@endif


    {{-- ===== DELIVERED ===== --}}
    @if($order->status === 'delivered')
        <p class="text-green-600 font-bold">
            ✔ Đơn hàng đã hoàn tất
        </p>
    @endif

    {{-- ===== CANCELLED ===== --}}
    @if($order->status === 'cancelled')
        <p class="text-red-600 font-bold">
            ❌ Đơn hàng đã bị huỷ
        </p>
    @endif

    <hr>

    <!-- ================= VẬN ĐƠN ================= -->
    <h2 class="text-xl font-bold">Vận chuyển</h2>

    @if(!$order->shipping)
        <p class="text-red-600 font-semibold">
            Chưa tạo vận đơn
        </p>
    @else
        <p><b>Đơn vị:</b> {{ $order->shipping->carrier }}</p>
        <p><b>Mã vận đơn:</b> {{ $order->shipping->tracking_code }}</p>
        <p>
            <b>Trạng thái giao hàng:</b>
            <span class="font-semibold text-green-600">
                {{ $order->shipping_status_text }}
            </span>
        </p>
    @endif

    <hr>

    <!-- ================= HÓA ĐƠN ================= -->
    @if($order->canCreateInvoice())
        <form method="POST"
              action="{{ route('admin.orders.invoice.create',$order) }}">
            @csrf
            <button class="w-full bg-green-600 hover:bg-green-700
                           text-white font-bold py-3 rounded-lg">
                🧾 Tạo hóa đơn
            </button>
        </form>
    @elseif($order->invoice)
        <a href="{{ route('admin.invoices.show',$order->invoice) }}"
           class="block text-center bg-blue-600 hover:bg-blue-700
                  text-white font-bold py-3 rounded-lg">
            Xem hóa đơn
        </a>
    @endif

</div>
</div>
@endsection
