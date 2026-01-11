@extends('layouts.client')

@section('title','Hồ sơ cá nhân')

@section('content')
<div class="max-w-5xl mx-auto py-10">

    <h1 class="text-4xl font-extrabold text-center mb-10">
        👤 Hồ sơ cá nhân
    </h1>

    @if(session('success'))
        <div class="mb-6 bg-green-100 text-green-700 p-4 rounded-xl text-center">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white p-10 rounded-3xl shadow-xl">

        {{-- AVATAR --}}
        <div class="flex flex-col md:flex-row items-center gap-10 mb-10">
            <div>
                @if(auth()->user()->avatar)
                    <img src="{{ asset('storage/'.auth()->user()->avatar) }}"
                         class="w-36 h-36 rounded-full object-cover border-4 border-pink-500">
                @else
                    <div class="w-36 h-36 rounded-full bg-pink-200 flex items-center justify-center
                                text-5xl font-bold text-pink-600">
                        {{ strtoupper(substr(auth()->user()->name,0,2)) }}
                    </div>
                @endif
            </div>

            <div class="text-center md:text-left">
                <h2 class="text-3xl font-bold">{{ auth()->user()->name }}</h2>
                <p class="text-gray-600">{{ auth()->user()->email }}</p>
                <p class="text-sm text-gray-500 mt-2">
                    Tham gia ngày {{ auth()->user()->created_at->format('d/m/Y') }}
                </p>
            </div>
        </div>

        {{-- THÔNG TIN --}}
        <div class="grid md:grid-cols-2 gap-6 text-lg">
            <div><b>SĐT:</b> {{ auth()->user()->phone ?? 'Chưa cập nhật' }}</div>
            <div><b>Địa chỉ:</b> {{ auth()->user()->address ?? 'Chưa cập nhật' }}</div>
        </div>

        {{-- ACTION --}}
        <div class="mt-10 flex gap-4">
            <a href="{{ route('profile.edit') }}"
               class="bg-pink-600 hover:bg-pink-700 text-white px-8 py-3 rounded-xl font-bold">
                ✏️ Sửa hồ sơ
            </a>

            <a href="{{ route('profile.password.form') }}"
               class="bg-gray-800 hover:bg-black text-white px-8 py-3 rounded-xl font-bold">
                🔒 Đổi mật khẩu
            </a>
        </div>
    </div>
</div>
@endsection
