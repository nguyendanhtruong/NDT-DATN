@extends('layouts.client')

@section('title','Liên hệ')

@section('content')
<div class="max-w-7xl mx-auto px-6 py-12">

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">

        {{-- ================= LEFT: FORM ================= --}}
        <div class="bg-white p-8 rounded-2xl shadow">

            <h2 class="text-2xl font-bold mb-6">
                Gửi liên hệ tại đây
            </h2>

            {{-- SUCCESS --}}
            @if(session('success'))
                <div class="bg-green-100 text-green-700 p-4 mb-4 rounded-xl">
                    {{ session('success') }}
                </div>
            @endif

            {{-- ERROR --}}
            @if ($errors->any())
                <div class="bg-red-100 text-red-700 p-4 mb-4 rounded-xl">
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST"
                  action="{{ route('contact.store') }}"
                  class="space-y-4">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <input
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="Họ tên"
                        class="w-full border rounded-xl px-4 py-3 focus:ring focus:ring-yellow-200">

                    <input
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="Email *"
                        required
                        class="w-full border rounded-xl px-4 py-3 focus:ring focus:ring-yellow-200">
                </div>

                {{-- SỐ ĐIỆN THOẠI --}}
                <input
                    name="phone"
                    value="{{ old('phone') }}"
                    placeholder="Số điện thoại"
                    class="w-full border rounded-xl px-4 py-3 focus:ring focus:ring-yellow-200">

                <input
                    name="subject"
                    value="{{ old('subject') }}"
                    placeholder="Chủ đề"
                    class="w-full border rounded-xl px-4 py-3 focus:ring focus:ring-yellow-200">

                <textarea
                    name="message"
                    rows="6"
                    placeholder="Nội dung *"
                    required
                    class="w-full border rounded-xl px-4 py-3 focus:ring focus:ring-yellow-200">{{ old('message') }}</textarea>

                <button
                    class="bg-yellow-400 hover:bg-yellow-500 text-black font-semibold px-10 py-3 rounded-full">
                    Gửi nội dung
                </button>
            </form>
        </div>

        {{-- ================= RIGHT: INFO + MAP ================= --}}
        <div class="space-y-6">

            <h2 class="text-2xl font-bold">
                Chi tiết liên hệ
            </h2>

            {{-- ĐỊA CHỈ --}}
            <div class="flex gap-4 items-start">
                <div class="w-10 h-10 flex items-center justify-center rounded-full bg-yellow-400 text-white">
                    📍
                </div>
                <div>
                    <p class="font-semibold">Địa chỉ</p>
                    <p class="text-gray-600">
                        18A, Lê Trọng Tấn, Hà Đông
                    </p>
                </div>
            </div>

            {{-- ĐIỆN THOẠI --}}
            <div class="flex gap-4 items-start">
                <div class="w-10 h-10 flex items-center justify-center rounded-full bg-yellow-400 text-white">
                    📞
                </div>
                <div>
                    <p class="font-semibold">Số điện thoại</p>
                    <p class="text-gray-600">
                        0797 475 264
                    </p>
                </div>
            </div>

            {{-- EMAIL --}}
            <div class="flex gap-4 items-start">
                <div class="w-10 h-10 flex items-center justify-center rounded-full bg-yellow-400 text-white">
                    ✉️
                </div>
                <div>
                    <p class="font-semibold">Email</p>
                    <p class="text-gray-600">
                        truong626215@gmail.com
                    </p>
                </div>
            </div>

            {{-- MAP --}}
            <div class="rounded-2xl overflow-hidden shadow">
                <iframe
                    src="https://www.google.com/maps?q=18A%20Lê%20Trọng%20Tấn%20Hà%20Đông&output=embed"
                    class="w-full h-[280px] border-0"
                    loading="lazy"
                    allowfullscreen>
                </iframe>
            </div>

        </div>

    </div>
</div>
@endsection
