@extends('layouts.client')

@section('title','Đổi mật khẩu')

@section('content')
<div class="max-w-xl mx-auto py-10">

    <h1 class="text-4xl font-bold text-center mb-10">🔒 Đổi mật khẩu</h1>

    <div class="bg-white p-8 rounded-2xl shadow-xl">

        @if(session('success'))
            <div class="mb-6 bg-green-100 text-green-700 p-4 rounded">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-6 bg-red-100 text-red-700 p-4 rounded">
                @foreach($errors->all() as $error)
                    <p>- {{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('profile.password') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-6">
                <label class="font-bold block mb-2">Mật khẩu hiện tại</label>
                <input type="password"
                       name="current_password"
                       class="w-full border p-3 rounded">
            </div>

            <div class="mb-6">
                <label class="font-bold block mb-2">Mật khẩu mới</label>
                <input type="password"
                       name="password"
                       class="w-full border p-3 rounded">
            </div>

            <div class="mb-6">
                <label class="font-bold block mb-2">Nhập lại mật khẩu mới</label>
                <input type="password"
                       name="password_confirmation"
                       class="w-full border p-3 rounded">
            </div>

            <div class="text-center">
                <button class="bg-gray-800 hover:bg-black text-white px-10 py-3 rounded-full font-bold">
                    🔐 Cập nhật mật khẩu
                </button>
            </div>

        </form>
    </div>
</div>
@endsection
