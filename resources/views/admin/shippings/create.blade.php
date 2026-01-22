@extends('admin.layouts.admin')
@section('title','Tạo vận đơn')

@section('content')

<h1 class="text-2xl font-bold mb-6">
    🚚 Tạo vận đơn cho đơn
    <span class="text-pink-600">{{ $order->order_code }}</span>
</h1>

<form method="POST"
      action="{{ route('admin.shippings.store', $order) }}"
      class="bg-white p-6 rounded-xl shadow max-w-xl">

    @csrf

    <!-- ĐƠN VỊ VẬN CHUYỂN -->
    <div class="mb-5">
        <label class="font-semibold block mb-2">
            Đơn vị vận chuyển
        </label>

        <select name="carrier"
                class="w-full border rounded-lg p-3"
                required>
            <option value="">-- Chọn đơn vị vận chuyển --</option>
            <option value="GHTK">Giao Hàng Tiết Kiệm</option>
            <option value="GHN">Giao Hàng Nhanh</option>
            <option value="ViettelPost">Viettel Post</option>
            <option value="VNPost">VNPost</option>
            <option value="ShopeeExpress">Shopee Express</option>
        </select>

        @error('carrier')
            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    <!-- MÃ VẬN ĐƠN (AUTO) -->
    <div class="mb-6">
        <label class="font-semibold block mb-2">
            Mã vận đơn
        </label>

        <input type="text"
               class="w-full border rounded-lg p-3 bg-gray-100"
               value="Hệ thống sẽ tự động tạo"
               disabled>

        <p class="text-sm text-gray-500 mt-1">
            Mã vận đơn được sinh tự động khi tạo vận đơn
        </p>
    </div>

    <!-- ACTION -->
    <div class="flex gap-4">
        <button
            class="bg-pink-600 hover:bg-pink-700
                   text-white px-6 py-3 rounded-lg font-bold">
            🚀 Tạo vận đơn
        </button>

        <a href="{{ route('admin.orders.show',$order) }}"
           class="px-6 py-3 rounded-lg border text-gray-700 hover:bg-gray-100">
            Huỷ
        </a>
    </div>
</form>

@endsection
