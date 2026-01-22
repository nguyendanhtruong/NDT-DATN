@extends('admin.layouts.admin')
@section('title','Danh sách vận đơn')

@section('content')

{{-- HEADER --}}
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold">🚚 Danh sách vận đơn</h1>
    <span class="text-sm text-gray-500 italic">
        Vận đơn được tạo từ đơn hàng đã xác nhận
    </span>
</div>

{{-- FILTER --}}
<form method="GET" class="flex flex-wrap gap-3 mb-6">
    <input
        type="text"
        name="q"
        value="{{ request('q') }}"
        placeholder="🔍 Mã vận đơn..."
        class="border rounded-lg px-4 py-2 w-60"
    >

    <select name="status" class="border rounded-lg px-4 py-2">
        <option value="">-- Trạng thái --</option>
        <option value="created" @selected(request('status')==='created')>
            Chờ lấy hàng
        </option>
        <option value="in_transit" @selected(request('status')==='in_transit')>
            Đang giao hàng
        </option>
        <option value="delivered" @selected(request('status')==='delivered')>
            Giao thành công
        </option>
        <option value="failed" @selected(request('status')==='failed')>
            Giao thất bại
        </option>
        <option value="returned" @selected(request('status')==='returned')>
            Hoàn hàng
        </option>
    </select>

    <button class="bg-gray-800 hover:bg-gray-900 text-white px-5 py-2 rounded-lg">
        Lọc
    </button>

    <a href="{{ route('admin.shippings.index') }}"
       class="px-5 py-2 rounded-lg border hover:bg-gray-100">
        Reset
    </a>
</form>

{{-- TABLE --}}
<div class="bg-white rounded-2xl shadow overflow-x-auto">
<table class="w-full">
    <thead class="bg-gray-100 text-left">
        <tr>
            <th class="p-4">Đơn hàng</th>
            <th class="p-4">Đơn vị vận chuyển</th>
            <th class="p-4">Mã vận đơn</th>
            <th class="p-4">Trạng thái</th>
            <th class="p-4">Thời gian</th>
            <th class="p-4 text-right">Hành động</th>
        </tr>
    </thead>

    <tbody>
        @forelse($shippings as $ship)
            <tr class="border-t hover:bg-gray-50">

                {{-- ĐƠN HÀNG --}}
                <td class="p-4 font-semibold">
                    <a href="{{ route('admin.orders.show', $ship->order) }}"
                       class="text-blue-600 hover:underline">
                        {{ $ship->order?->order_code ?? '—' }}
                    </a>
                </td>

                {{-- ĐƠN VỊ --}}
                <td class="p-4">
                    {{ $ship->carrier }}
                </td>

                {{-- MÃ VẬN ĐƠN --}}
                <td class="p-4 font-mono">
                    {{ $ship->tracking_code }}
                </td>

                {{-- TRẠNG THÁI --}}
                <td class="p-4">
                    <span class="px-3 py-1 text-xs font-semibold rounded-full
                        @if($ship->shipping_status === 'created')
                            bg-gray-100 text-gray-700
                        @elseif($ship->shipping_status === 'in_transit')
                            bg-blue-100 text-blue-700
                        @elseif($ship->shipping_status === 'delivered')
                            bg-green-100 text-green-700
                        @elseif($ship->shipping_status === 'failed')
                            bg-red-100 text-red-700
                        @else
                            bg-yellow-100 text-yellow-700
                        @endif
                    ">
                        {{ $ship->status_text }}
                    </span>
                </td>

                {{-- THỜI GIAN --}}
                <td class="p-4 text-sm text-gray-600">
                    @if($ship->shipping_status === 'created')
                        Chưa lấy hàng
                    @elseif($ship->shipping_status === 'in_transit')
                        {{ optional($ship->shipped_at)->format('d/m/Y H:i') }}
                    @elseif($ship->shipping_status === 'delivered')
                        {{ optional($ship->delivered_at)->format('d/m/Y H:i') }}
                    @else
                        —
                    @endif
                </td>

                {{-- ACTION --}}
                <td class="p-4 text-right space-x-2">

                    {{-- ĐÃ LẤY HÀNG --}}
                    @if($ship->shipping_status === 'created')
                        <form method="POST"
                              action="{{ route('admin.shippings.pickup',$ship) }}"
                              class="inline">
                            @csrf
                            <button onclick="return confirm('Xác nhận đã lấy hàng?')"
                                    class="bg-blue-600 hover:bg-blue-700
                                           text-white px-3 py-1 rounded text-xs">
                                Đã lấy hàng
                            </button>
                        </form>
                    @endif

                    <a href="{{ route('admin.orders.show', $ship->order) }}"
                       class="text-blue-600 hover:underline text-sm">
                        Xem đơn
                    </a>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6" class="p-8 text-center text-gray-500">
                    Chưa có vận đơn nào
                </td>
            </tr>
        @endforelse
    </tbody>
</table>
</div>

{{-- PAGINATION --}}
<div class="mt-6">
    {{ $shippings->links() }}
</div>

@endsection
