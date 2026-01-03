@extends('layouts.client')

@section('title','Hồ sơ cá nhân')

@section('content')
<div class="max-w-5xl mx-auto">

    <h1 class="text-4xl font-extrabold text-center mb-12">Hồ sơ cá nhân</h1>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-4 rounded-xl mb-8 text-center font-semibold">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white p-10 rounded-3xl shadow-xl">

        <!-- ================= AVATAR + INFO ================= -->
        <div class="flex flex-col md:flex-row items-center gap-10 mb-12">

            <!-- AVATAR -->
            <div class="relative">
                @if(auth()->user()->avatar)
                    <img src="{{ asset('storage/'.auth()->user()->avatar) }}"
                         class="w-36 h-36 rounded-full object-cover border-4 border-pink-500 shadow">
                @else
                    <div class="w-36 h-36 rounded-full bg-pink-200 flex items-center justify-center
                                text-5xl font-bold text-pink-600 shadow">
                        {{ strtoupper(substr(auth()->user()->name,0,2)) }}
                    </div>
                @endif
            </div>

            <div class="text-center md:text-left">
                <h2 class="text-3xl font-bold">{{ auth()->user()->name }}</h2>
                <p class="text-gray-600 text-lg">{{ auth()->user()->email }}</p>
                <p class="mt-2 text-sm text-gray-500">
                    Tham gia ngày {{ auth()->user()->created_at->format('d/m/Y') }}
                </p>
            </div>
        </div>

        <!-- ================= FORM CẬP NHẬT ================= -->
        <form method="POST"
              action="{{ route('profile.update') }}"
              enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <h3 class="text-2xl font-bold mb-6">Thông tin cá nhân</h3>

            <div class="grid md:grid-cols-2 gap-6">

                <div>
                    <label class="font-semibold">Họ tên</label>
                    <input name="name"
                           value="{{ auth()->user()->name }}"
                           class="w-full border rounded-xl p-3 focus:ring focus:ring-pink-300">
                </div>

                <div>
                    <label class="font-semibold">Email</label>
                    <input value="{{ auth()->user()->email }}"
                           disabled
                           class="w-full border rounded-xl p-3 bg-gray-100">
                </div>

                <div>
                    <label class="font-semibold">Số điện thoại</label>
                    <input name="phone"
                           value="{{ auth()->user()->phone }}"
                           class="w-full border rounded-xl p-3 focus:ring focus:ring-pink-300">
                </div>

                <div>
                    <label class="font-semibold">Địa chỉ</label>
                    <input name="address"
                           value="{{ auth()->user()->address }}"
                           class="w-full border rounded-xl p-3 focus:ring focus:ring-pink-300">
                </div>

                <div class="md:col-span-2">
                    <label class="font-semibold">Ảnh đại diện</label>
                    <input type="file"
                           name="avatar"
                           accept="image/*"
                           class="w-full border rounded-xl p-3">
                </div>

            </div>

            <button class="mt-8 bg-pink-600 hover:bg-pink-700 text-white
                           px-10 py-3 rounded-full font-bold text-lg shadow">
                Lưu thông tin
            </button>
        </form>

        <hr class="my-12">

        <!-- ================= ĐỔI MẬT KHẨU ================= -->
        <form method="POST" action="{{ route('profile.password') }}">
            @csrf
            @method('PUT')

            <h3 class="text-2xl font-bold mb-6">Đổi mật khẩu</h3>

            <div class="grid md:grid-cols-2 gap-6">
                <input type="password"
                       name="current_password"
                       placeholder="Mật khẩu hiện tại"
                       class="border rounded-xl p-3">

                <input type="password"
                       name="password"
                       placeholder="Mật khẩu mới"
                       class="border rounded-xl p-3">

                <input type="password"
                       name="password_confirmation"
                       placeholder="Nhập lại mật khẩu mới"
                       class="border rounded-xl p-3 md:col-span-2">
            </div>

            <button class="mt-8 bg-black hover:bg-gray-800 text-white
                           px-10 py-3 rounded-full font-bold text-lg shadow">
                Đổi mật khẩu
            </button>
        </form>

    </div>
</div>
@endsection
