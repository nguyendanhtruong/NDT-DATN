@extends('layouts.client')

@section('title','Sửa hồ sơ')

@section('content')
<div class="max-w-3xl mx-auto py-10">

    <h1 class="text-4xl font-bold text-center mb-10">✏️ Sửa hồ sơ</h1>

    <div class="bg-white p-8 rounded-2xl shadow-xl">

        @if($errors->any())
            <div class="mb-6 bg-red-100 text-red-700 p-4 rounded">
                @foreach($errors->all() as $error)
                    <p>- {{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('account.update') }}"
              method="POST"
              enctype="multipart/form-data">
            @csrf
            @method('PUT')

            {{-- AVATAR --}}
            <div class="mb-6">
                <label class="font-bold block mb-2">Ảnh đại diện</label>

                @if(auth()->user()->avatar)
                    <img src="{{ asset('storage/'.auth()->user()->avatar) }}"
                         class="w-24 h-24 rounded-full object-cover mb-3">
                @endif

                <input type="file" name="avatar" class="w-full border p-2 rounded">
            </div>

            {{-- NAME --}}
            <div class="mb-6">
                <label class="font-bold block mb-2">Họ tên</label>
                <input type="text"
                       name="name"
                       value="{{ old('name', auth()->user()->name) }}"
                       class="w-full border p-3 rounded">
            </div>

            {{-- PHONE --}}
            <div class="mb-6">
                <label class="font-bold block mb-2">Số điện thoại</label>
                <input type="text"
                       name="phone"
                       value="{{ old('phone', auth()->user()->phone) }}"
                       class="w-full border p-3 rounded">
            </div>

            {{-- ADDRESS --}}
            <div class="mb-6">
                <label class="font-bold block mb-2">Địa chỉ</label>
                <textarea name="address"
                          rows="3"
                          class="w-full border p-3 rounded">{{ old('address', auth()->user()->address) }}</textarea>
            </div>

            <div class="text-center">
                <button class="bg-pink-600 hover:bg-pink-700 text-white px-10 py-3 rounded-full font-bold">
                    💾 Lưu thay đổi
                </button>
            </div>

        </form>
    </div>
</div>
@endsection
