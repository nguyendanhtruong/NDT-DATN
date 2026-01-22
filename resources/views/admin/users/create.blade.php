@extends('admin.layouts.admin')
@section('title','Thêm tài khoản')

@section('content')
<div class="max-w-4xl mx-auto py-8">
    <h1 class="text-3xl font-extrabold mb-6">➕ Thêm tài khoản</h1>

    @if ($errors->any())
        <div class="bg-red-100 text-red-700 p-4 rounded-xl mb-6">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.users.store') }}"
          class="bg-white rounded-2xl shadow p-8 space-y-6">
        @csrf

        <input class="w-full border rounded-xl px-4 py-2" name="name" placeholder="Tên" value="{{ old('name') }}">
        <input class="w-full border rounded-xl px-4 py-2" name="email" placeholder="Email" value="{{ old('email') }}">
        <input class="w-full border rounded-xl px-4 py-2" type="password" name="password" placeholder="Mật khẩu">
        <input class="w-full border rounded-xl px-4 py-2" type="password" name="password_confirmation" placeholder="Nhập lại mật khẩu">
        <input class="w-full border rounded-xl px-4 py-2" name="phone" placeholder="SĐT" value="{{ old('phone') }}">
        <input class="w-full border rounded-xl px-4 py-2" name="address" placeholder="Địa chỉ" value="{{ old('address') }}">

        <select name="role" class="border rounded-xl px-4 py-2 w-full">
            <option value="user" {{ old('role')=='user'?'selected':'' }}>User</option>
            <option value="admin" {{ old('role')=='admin'?'selected':'' }}>Admin</option>
        </select>

        <div class="flex gap-4">
            <button class="bg-pink-600 text-white px-8 py-3 rounded-xl">💾 Lưu</button>
            <a href="{{ route('admin.users.index') }}" class="bg-gray-200 px-8 py-3 rounded-xl">⬅ Quay lại</a>
        </div>
    </form>
</div>
@endsection
