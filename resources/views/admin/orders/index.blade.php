@extends('admin.layouts.admin')
@section('title','Quản lý đơn hàng')

@section('content')
<h1 class="text-3xl font-bold mb-6">Quản lý đơn hàng</h1>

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

                <td>
                    {{ $order->customer_name }}
                </td>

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

                <td>
                    {{ $order->created_at->format('d/m/Y') }}
                </td>

                <td class="flex gap-3 justify-center">
                    {{-- CHI TIẾT --}}
                    <a href="{{ route('admin.orders.show', $order->id) }}"
                       class="text-pink-600 hover:underline font-semibold">
                        Chi tiết
                    </a>

                    {{-- XOÁ --}}
                    <form action="{{ route('admin.orders.destroy', $order->id) }}"
                          method="POST"
                          onsubmit="return confirm('Bạn chắc chắn muốn xoá đơn hàng này?')">
                        @csrf
                        @method('DELETE')

                        <button type="submit"
                                class="text-red-600 hover:underline font-semibold">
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

<div class="mt-6">
    {{ $orders->links() }}
</div>
@endsection
