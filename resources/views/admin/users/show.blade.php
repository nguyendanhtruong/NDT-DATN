@extends('admin.layouts.admin')

@section('title','Chi tiết người dùng')

@section('content')
<div class="max-w-3xl mx-auto bg-white p-8 rounded shadow">

    <h1 class="text-3xl font-bold mb-6">Thông tin người dùng</h1>

    <div class="space-y-4">
        <p><strong>ID:</strong> {{ $user->id }}</p>
        <p><strong>Tên:</strong> {{ $user->name }}</p>
        <p><strong>Email:</strong> {{ $user->email }}</p>
        <p><strong>SĐT:</strong> {{ $user->phone ?? 'Chưa có' }}</p>
        <p><strong>Địa chỉ:</strong> {{ $user->address ?? 'Chưa có' }}</p>
        <p><strong>Vai trò:</strong> {{ $user->role }}</p>
        <p><strong>Ngày tạo:</strong> {{ $user->created_at->format('d/m/Y') }}</p>
    </div>

    <a href="{{ route('admin.users.index') }}"
       class="inline-block mt-6 bg-gray-700 text-white px-6 py-2 rounded">
        ← Quay lại
    </a>

</div>
@endsection
