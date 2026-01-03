@extends('admin.layouts.admin')
@section('title','Quản lý thương hiệu')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-3xl font-extrabold text-gray-800">🏷️ Quản lý thương hiệu</h1>

    <a href="{{ route('admin.brands.create') }}"
       class="bg-pink-600 hover:bg-pink-700 text-white px-6 py-3 rounded-xl font-bold shadow">
        + Thêm thương hiệu
    </a>
</div>

@if(session('success'))
    <div class="bg-green-100 text-green-700 p-4 rounded-xl mb-6">
        {{ session('success') }}
    </div>
@endif

<div class="bg-white rounded-2xl shadow-xl overflow-hidden">
    <table class="w-full text-left">
        <thead class="bg-gray-100 text-gray-700 uppercase text-sm">
            <tr>
                <th class="px-6 py-4">#</th>
                <th class="px-6 py-4">Tên thương hiệu</th>
                <th class="px-6 py-4">Xuất xứ</th>
                <th class="px-6 py-4">Trạng thái</th>
                <th class="px-6 py-4 text-center">Hành động</th>
            </tr>
        </thead>
        <tbody>
            @forelse($brands as $index => $b)
                <tr class="border-t hover:bg-gray-50 transition">
                    <td class="px-6 py-4 font-semibold">{{ $index + 1 }}</td>

                    <td class="px-6 py-4 font-bold text-gray-800">
                        {{ $b->name }}
                    </td>

                    <td class="px-6 py-4">
                        {{ $b->origin ?? '—' }}
                    </td>

                    <td class="px-6 py-4">
                        @if($b->status)
                            <span class="bg-green-100 text-green-700 px-4 py-1 rounded-full text-sm font-bold">
                                Hiển thị
                            </span>
                        @else
                            <span class="bg-gray-200 text-gray-600 px-4 py-1 rounded-full text-sm font-bold">
                                Ẩn
                            </span>
                        @endif
                    </td>

                    <td class="px-6 py-4">
                        <div class="flex justify-center gap-4">
                            <a href="{{ route('admin.brands.edit',$b->id) }}"
                               class="text-blue-600 hover:text-blue-800 font-bold">
                                ✏️ Sửa
                            </a>

                            <form method="POST"
                                  action="{{ route('admin.brands.destroy',$b->id) }}"
                                  onsubmit="return confirm('Xóa thương hiệu này?')">
                                @csrf
                                @method('DELETE')
                                <button class="text-red-600 hover:text-red-800 font-bold">
                                    🗑️ Xóa
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center py-10 text-gray-500">
                        Chưa có thương hiệu nào
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
