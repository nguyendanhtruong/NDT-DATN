@extends('layouts.client')

@section('title', 'Thanh toán - BeautyShop')

@section('content')
<div class="max-w-6xl mx-auto py-12 px-4">
    <h1 class="text-5xl font-extrabold text-center mb-12 text-gray-800">
        Hoàn tất đơn hàng
    </h1>

    @if(session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-6 py-4 rounded-2xl mb-8 text-center text-xl">
            {!! session('error') !!}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
        <!-- FORM -->
        <div class="lg:col-span-2">
            <form id="checkout-form"
                  action="{{ route('orders.store') }}"
                  method="POST"
                  class="space-y-10">
                @csrf

                <!-- THÔNG TIN -->
                <div class="bg-white rounded-3xl shadow-2xl p-10">
                    <h2 class="text-3xl font-bold mb-8 text-pink-600">
                        Thông tin nhận hàng
                    </h2>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-lg font-semibold mb-2">
                                Họ và tên *
                            </label>
                            <input type="text" name="customer_name" required
                                   value="{{ old('customer_name', Auth::user()->name ?? '') }}"
                                   class="w-full p-4 border-2 rounded-2xl focus:border-pink-500">
                        </div>

                        <div>
                            <label class="block text-lg font-semibold mb-2">
                                Số điện thoại *
                            </label>
                            <input type="text" name="customer_phone" required
                                   value="{{ old('customer_phone', Auth::user()->phone ?? '') }}"
                                   class="w-full p-4 border-2 rounded-2xl focus:border-pink-500">
                        </div>
                    </div>

                    <div class="mt-6">
                        <label class="block text-lg font-semibold mb-2">Email</label>
                        <input type="email" name="customer_email"
                               value="{{ old('customer_email', Auth::user()->email ?? '') }}"
                               class="w-full p-4 border-2 rounded-2xl">
                    </div>

                    <div class="mt-6">
                        <label class="block text-lg font-semibold mb-2">
                            Địa chỉ giao hàng *
                        </label>
                        <textarea name="customer_address" required rows="4"
                                  class="w-full p-4 border-2 rounded-2xl">{{ old('customer_address', Auth::user()->address ?? '') }}</textarea>
                    </div>

                    <div class="mt-6">
                        <label class="block text-lg font-semibold mb-2">Ghi chú</label>
                        <textarea name="note" rows="3"
                                  class="w-full p-4 border-2 rounded-2xl"
                                  placeholder="Giao giờ hành chính...">{{ old('note') }}</textarea>
                    </div>
                </div>

                <!-- THANH TOÁN -->
                <div class="bg-white rounded-3xl shadow-2xl p-10">
                    <h2 class="text-3xl font-bold mb-8 text-pink-600">
                        Phương thức thanh toán
                    </h2>

                    <div class="space-y-5">
                        <label class="flex items-center p-6 border-2 rounded-2xl cursor-pointer">
                            <input type="radio" name="payment_method" value="cod" checked
                                   class="w-6 h-6 text-pink-600">
                            <div class="ml-6">
                                <div class="text-xl font-bold">Thanh toán khi nhận hàng (COD)</div>
                                <div class="text-gray-600">Nhận hàng rồi thanh toán</div>
                            </div>
                        </label>

                        <label class="flex items-center p-6 border-2 rounded-2xl cursor-pointer">
                            <input type="radio" name="payment_method" value="bank_transfer"
                                   class="w-6 h-6 text-pink-600">
                            <div class="ml-6">
                                <div class="text-xl font-bold">Chuyển khoản ngân hàng</div>
                                <div class="text-gray-600">Chuyển trước – xử lý nhanh</div>
                            </div>
                        </label>
                    </div>

                    <!-- BANK INFO -->
                    <div id="bank-info"
                         class="hidden mt-6 bg-pink-50 border border-pink-200 p-6 rounded-2xl">
                        <p class="font-bold text-lg mb-2">Thông tin chuyển khoản</p>
                        <p>Ngân hàng: <b>MBbank</b></p>
                        <p>Số TK: <b>113626262078</b></p>
                        <p>Chủ TK: <b> Nguyễn Danh Trường </b></p>
                        <p>Nội dung: <b>Mã đơn hàng</b></p>
                    </div>
                </div>
            </form>
        </div>

        <!-- TÓM TẮT -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-3xl shadow-2xl p-10 sticky top-8">
                <h2 class="text-3xl font-bold mb-8 text-pink-600">
                    Tóm tắt đơn hàng
                </h2>

                <div class="space-y-6 mb-8 max-h-96 overflow-y-auto">
                    @foreach($carts as $item)
                        <div class="flex gap-4 items-center">
                            <img src="{{ asset('uploads/products/main/' . $item->product->image) }}"
                                 class="w-20 h-20 object-cover rounded-2xl">

                            <div class="flex-1">
                                <p class="font-semibold">{{ $item->product->name }}</p>
                                <p class="text-gray-500">x {{ $item->quantity }}</p>
                            </div>

                            <p class="font-bold text-pink-600">
                                {{ number_format($item->price_at_cart * $item->quantity) }}₫
                            </p>
                        </div>
                    @endforeach
                </div>

                <div class="space-y-4 pt-6 border-t">
                    <div class="flex justify-between text-xl">
                        <span>Tạm tính</span>
                        <span>{{ number_format($subtotal) }}₫</span>
                    </div>
                    <div class="flex justify-between text-xl">
                        <span>Phí ship</span>
                        <span class="text-green-600 font-bold">30.000₫</span>
                    </div>
                    <div class="flex justify-between text-3xl font-extrabold text-pink-600 pt-6 border-t">
                        <span>Tổng cộng</span>
                        <span>{{ number_format($total) }}₫</span>
                    </div>
                </div>

                <button type="submit"
                        form="checkout-form"
                        class="w-full mt-10 bg-gradient-to-r from-pink-600 to-purple-700
                               text-white font-extrabold text-2xl py-6 rounded-3xl shadow-2xl
                               hover:scale-105 transition">
                    Hoàn tất đơn hàng →
                </button>
            </div>
        </div>
    </div>
</div>

<script>
document.querySelectorAll('input[name="payment_method"]').forEach(el => {
    el.addEventListener('change', () => {
        document.getElementById('bank-info')
            .classList.toggle('hidden', el.value !== 'bank_transfer');
    });
});
</script>
@endsection
