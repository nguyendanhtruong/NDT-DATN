@extends('admin.layouts.admin')
@section('title','Quản lý đơn hàng')

@section('content')
<h1 class="text-3xl font-bold mb-6">📦 Quản lý đơn hàng</h1>

{{-- THÔNG BÁO --}}
@if(session('success'))
    <div class="mb-4 bg-green-100 text-green-700 px-4 py-3 rounded">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="mb-4 bg-red-100 text-red-700 px-4 py-3 rounded">
        {{ session('error') }}
    </div>
@endif

{{-- ================= FILTER / SEARCH ================= --}}
<form method="GET" class="bg-white p-4 rounded-xl shadow mb-6 flex flex-wrap gap-4">

    <input
        type="text"
        name="q"
        value="{{ request('q') }}"
        placeholder="🔍 Mã đơn / Tên khách hàng"
        class="border rounded-lg px-4 py-2 w-64"
    >

    <select name="status" class="border rounded-lg px-4 py-2">
        <option value="">-- Trạng thái --</option>
        <option value="pending"   @selected(request('status')==='pending')>Chờ xác nhận</option>
        <option value="confirmed" @selected(request('status')==='confirmed')>Đã xác nhận</option>
        <option value="shipping"  @selected(request('status')==='shipping')>Đang giao</option>
        <option value="delivered" @selected(request('status')==='delivered')>Đã giao</option>
        <option value="cancelled" @selected(request('status')==='cancelled')>Đã huỷ</option>
    </select>

    <select name="payment_method" class="border rounded-lg px-4 py-2">
        <option value="">-- Thanh toán --</option>
        <option value="cod"  @selected(request('payment_method')==='cod')>COD</option>
        <option value="momo" @selected(request('payment_method')==='momo')>MoMo</option>
        <option value="vnpay" @selected(request('payment_method')==='vnpay')>VNPay</option>
        <option value="bank_transfer" @selected(request('payment_method')==='bank_transfer')>
            Chuyển khoản
        </option>
    </select>

    <button class="bg-gray-800 hover:bg-gray-900 text-white px-6 py-2 rounded-lg">
        Lọc
    </button>

    <a href="{{ route('admin.orders.index') }}"
       class="px-6 py-2 rounded-lg border hover:bg-gray-100">
        Reset
    </a>
</form>

{{-- ================= TABLE ================= --}}
<div class="bg-white rounded-xl shadow overflow-hidden">
<table class="w-full text-left">
    <thead class="bg-gray-100 text-sm uppercase">
        <tr>
            <th class="p-4">Mã đơn</th>
            <th>Khách hàng</th>
            <th>Tổng tiền</th>
            <th>Thanh toán</th>
            <th>Trạng thái</th>
            <th>Ngày đặt</th>
            <th class="text-center">Hành động</th>
        </tr>
    </thead>

    <tbody>
        @forelse($orders as $order)
        <tr class="border-t hover:bg-gray-50">

            <td class="p-4 font-bold text-pink-600">
                {{ $order->order_code }}
            </td>

            <td>{{ $order->customer_name }}</td>

            <td class="font-semibold">
                {{ number_format($order->total_amount) }}₫
            </td>

            <td class="uppercase text-sm">
                {{ $order->payment_method }}
            </td>

            <td>
                <span class="px-3 py-1 rounded text-sm font-semibold
                    @if($order->status=='pending') bg-yellow-100 text-yellow-700
                    @elseif($order->status=='confirmed') bg-indigo-100 text-indigo-700
                    @elseif($order->status=='shipping') bg-blue-100 text-blue-700
                    @elseif($order->status=='delivered') bg-green-100 text-green-700
                    @else bg-red-100 text-red-700 @endif">
                    {{ ucfirst($order->status) }}
                </span>
            </td>

            <td>{{ $order->created_at->format('d/m/Y') }}</td>

          <td class="flex gap-3 justify-center flex-wrap">

    <a href="{{ route('admin.orders.show', $order) }}"
       class="text-pink-600 hover:underline font-semibold">
        Chi tiết
    </a>

    {{-- TẠO VẬN ĐƠN --}}
    @if(!$order->shipping && $order->status === 'confirmed')
        <a href="{{ route('admin.shippings.create', $order) }}"
           class="text-blue-600 hover:underline font-semibold">
            Tạo vận đơn
        </a>
    @endif

    {{-- ADMIN ĐÁNH DẤU ĐÃ GIAO --}}
    @if(in_array($order->status, ['confirmed','shipping']))
        <form method="POST"
              action="{{ route('admin.orders.update', $order) }}"
              onsubmit="return confirm('Xác nhận đơn hàng đã giao thành công?')">
            @csrf
            @method('PUT')
            <input type="hidden" name="status" value="delivered">

            <button class="text-green-600 hover:underline font-semibold">
                Đã giao
            </button>
        </form>
    @endif

    {{-- XOÁ --}}
    <form action="{{ route('admin.orders.destroy', $order) }}"
          method="POST"
          onsubmit="return confirm('Xoá đơn hàng này?')">
        @csrf
        @method('DELETE')
        <button class="text-red-600 hover:underline font-semibold">
            Xoá
        </button>
    </form>

</td>

        </tr>
        @empty
        <tr>
            <td colspan="7" class="text-center py-10 text-gray-500">
                Chưa có đơn hàng nào
            </td>
        </tr>
        @endforelse
    </tbody>
</table>
</div>

{{-- PAGINATION --}}
<div class="mt-6">
    {{ $orders->links() }}
</div>
@endsection
