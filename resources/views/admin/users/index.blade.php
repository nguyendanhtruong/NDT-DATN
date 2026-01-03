@extends('admin.layouts.admin')

@section('title','Quản lý người dùng')

@section('content')
<div class="p-6">

    <h1 class="text-3xl font-bold mb-6">Danh sách người dùng</h1>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-800 text-white">
                <tr>
                    <th class="p-3">ID</th>
                    <th class="p-3 text-left">Tên</th>
                    <th class="p-3">Email</th>
                    <th class="p-3">Vai trò</th>
                    <th class="p-3">Ngày tạo</th>
                    <th class="p-3">Hành động</th>
                </tr>
            </thead>

            <tbody>
                @foreach($users as $user)
                <tr class="border-b text-center hover:bg-gray-50">
                    <td class="p-3">{{ $user->id }}</td>

                    <td class="p-3 text-left font-semibold">
                        {{ $user->name }}
                    </td>

                    <td class="p-3">{{ $user->email }}</td>

                    <td class="p-3">
                        @if($user->role === 'admin')
                            <span class="text-red-600 font-bold">Admin</span>
                        @else
                            <span class="text-green-600 font-bold">User</span>
                        @endif
                    </td>

                    <td class="p-3">
                        {{ $user->created_at->format('d/m/Y') }}
                    </td>

                    <td class="p-3">
                        <a href="{{ route('admin.users.show',$user) }}"
                           class="bg-blue-600 text-white px-3 py-1 rounded text-xs">
                            Xem
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $users->links() }}
    </div>
</div>
@endsection
