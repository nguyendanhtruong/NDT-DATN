@extends('admin.layouts.admin')
@section('title','Quản lý người dùng')

@section('content')
<div class="max-w-7xl mx-auto py-8">

    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-extrabold">👤 Quản lý người dùng</h1>
        <a href="{{ route('admin.users.create') }}"
           class="bg-pink-600 text-white px-6 py-3 rounded-xl">
            ➕ Thêm tài khoản
        </a>
    </div>

    @foreach (['success','error'] as $msg)
        @if(session($msg))
            <div class="mb-4 p-4 rounded-xl {{ $msg=='success'?'bg-green-100 text-green-700':'bg-red-100 text-red-700' }}">
                {{ session($msg) }}
            </div>
        @endif
    @endforeach

    <div class="bg-white rounded-2xl shadow overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-3 text-left">ID</th>
                    <th class="p-3 text-left">Tên</th>
                    <th class="p-3 text-left">Email</th>
                    <th class="p-3 text-left">Quyền</th>
                    <th class="p-3 text-center">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                <tr class="border-t">
                    <td class="p-3">{{ $user->id }}</td>
                    <td class="p-3">{{ $user->name }}</td>
                    <td class="p-3">{{ $user->email }}</td>
                    <td class="p-3">
                        @if($user->role === 'admin')
                            <span class="px-2 py-1 bg-red-100 text-red-600 rounded text-xs">Admin</span>
                        @else
                            <span class="px-2 py-1 bg-gray-100 text-gray-600 rounded text-xs">User</span>
                        @endif
                    </td>
                    <td class="p-3 text-center flex gap-2 justify-center">
                        <a href="{{ route('admin.users.show',$user->id) }}" class="px-3 py-1 bg-blue-500 text-white rounded">Xem</a>
                        <a href="{{ route('admin.users.edit',$user->id) }}" class="px-3 py-1 bg-yellow-500 text-white rounded">Sửa</a>
                        <form action="{{ route('admin.users.destroy',$user->id) }}" method="POST" onsubmit="return confirm('Xoá user này?')">
                            @csrf @method('DELETE')
                            <button class="px-3 py-1 bg-red-600 text-white rounded">Xoá</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-6">{{ $users->links() }}</div>
</div>
@endsection
