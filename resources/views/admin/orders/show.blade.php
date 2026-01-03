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
        <span class="uppercase font-semibold">
            {{ $order->payment_method }}
        </span>
    </p>

    <p>
        <b>Trạng thái thanh toán:</b>
        <span class="font-semibold
            {{ $order->payment_status === 'paid' ? 'text-green-600' : 'text-red-600' }}">
            {{ ucfirst($order->payment_status) }}
        </span>
    </p>

    <hr>

    <!-- ================= CẬP NHẬT TRẠNG THÁI ================= -->
    <form method="POST" action="{{ route('admin.orders.update',$order->id) }}">
        @csrf
        @method('PUT')

        <label class="block font-bold mb-2">Trạng thái đơn</label>
        <select name="status"
                class="w-full border rounded-lg p-3">
            @foreach(['pending','confirmed','shipping','delivered','cancelled'] as $st)
                <option value="{{ $st }}"
                    {{ $order->status == $st ? 'selected' : '' }}>
                    {{ ucfirst($st) }}
                </option>
            @endforeach
        </select>

        <button class="mt-4 w-full bg-pink-600 hover:bg-pink-700
                       text-white font-bold py-3 rounded-lg">
            Cập nhật trạng thái
        </button>
    </form>

    <!-- ================= HÓA ĐƠN ================= -->
    @if(!$order->invoice_id && $order->status === 'delivered')
        <form method="POST"
              action="{{ route('admin.orders.invoice.create',$order->id) }}">
            @csrf
            <button class="w-full bg-green-600 hover:bg-green-700
                           text-white font-bold py-3 rounded-lg mt-3">
                Tạo hóa đơn
            </button>
        </form>
    @elseif($order->invoice_id)
        <a href="{{ route('admin.invoices.show',$order->invoice_id) }}"
           class="block text-center bg-blue-600 hover:bg-blue-700
                  text-white font-bold py-3 rounded-lg mt-3">
            Xem hóa đơn
        </a>
    @endif

</div>

</div>
@endsection
