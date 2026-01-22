@extends('admin.layouts.admin')
@section('title','Chi tiết người dùng')

@section('content')
<div class="max-w-4xl mx-auto py-8">
    <h1 class="text-3xl font-extrabold mb-6">👁 Chi tiết người dùng</h1>

    <div class="bg-white rounded-2xl shadow p-8 space-y-3">
        <div><b>ID:</b> {{ $user->id }}</div>
        <div><b>Tên:</b> {{ $user->name }}</div>
        <div><b>Email:</b> {{ $user->email }}</div>
        <div><b>SĐT:</b> {{ $user->phone ?? '—' }}</div>
        <div><b>Địa chỉ:</b> {{ $user->address ?? '—' }}</div>
        <div><b>Quyền:</b> {{ ucfirst($user->role) }}</div>
        <div><b>Ngày tạo:</b> {{ $user->created_at->format('d/m/Y H:i') }}</div>

        <div class="pt-4 flex gap-3">
            <a href="{{ route('admin.users.edit',$user->id) }}" class="bg-yellow-500 text-white px-6 py-2 rounded-xl">✏️ Sửa</a>
            <a href="{{ route('admin.users.index') }}" class="bg-gray-200 px-6 py-2 rounded-xl">⬅ Quay lại</a>
        </div>
    </div>
</div>
@endsection
