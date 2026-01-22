@extends('admin.layouts.admin')
@section('title','Sửa người dùng')

@section('content')
<div class="max-w-4xl mx-auto py-8">
    <h1 class="text-3xl font-extrabold mb-6">✏️ Sửa người dùng</h1>

    @if ($errors->any())
        <div class="bg-red-100 text-red-700 p-4 rounded-xl mb-6">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.users.update',$user->id) }}"
          class="bg-white rounded-2xl shadow p-8 space-y-6">
        @csrf @method('PUT')

        <input class="w-full border rounded-xl px-4 py-2" name="name" value="{{ old('name',$user->name) }}">
        <input class="w-full border rounded-xl px-4 py-2" name="email" value="{{ old('email',$user->email) }}">
        <input class="w-full border rounded-xl px-4 py-2" name="phone" value="{{ old('phone',$user->phone) }}">
        <input class="w-full border rounded-xl px-4 py-2" name="address" value="{{ old('address',$user->address) }}">

        <select name="role" class="border rounded-xl px-4 py-2 w-full"
                {{ Auth::id()===$user->id ? 'disabled' : '' }}>
            <option value="user" {{ $user->role=='user'?'selected':'' }}>User</option>
            <option value="admin" {{ $user->role=='admin'?'selected':'' }}>Admin</option>
        </select>

        @if(Auth::id()===$user->id)
            <p class="text-sm text-gray-500">⚠ Không thể tự đổi quyền của chính mình</p>
        @endif

        <div class="flex gap-4">
            <button class="bg-pink-600 text-white px-8 py-3 rounded-xl">💾 Cập nhật</button>
            <a href="{{ route('admin.users.index') }}" class="bg-gray-200 px-8 py-3 rounded-xl">⬅ Huỷ</a>
        </div>
    </form>
</div>
@endsection
