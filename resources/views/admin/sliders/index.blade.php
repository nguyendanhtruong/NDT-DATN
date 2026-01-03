@extends('admin.layouts.admin')
@section('title','Quản lý Slider')

@section('content')
<div class="p-6">
    <div class="flex justify-between mb-6">
        <h1 class="text-3xl font-bold">Slider</h1>
        <a href="{{ route('admin.sliders.create') }}"
           class="bg-pink-600 text-white px-5 py-2 rounded">
            + Thêm slider
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 mb-4 rounded">
            {{ session('success') }}
        </div>
    @endif

    <table class="w-full bg-white shadow rounded">
        <thead class="bg-pink-600 text-white">
            <tr>
                <th class="p-3">Ảnh</th>
                <th>Tiêu đề</th>
                <th>Thứ tự</th>
                <th>Trạng thái</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
        @foreach($sliders as $s)
            <tr class="text-center border-b">
                <td class="p-3">
                    <img src="{{ $s->image_url }}" class="w-32 mx-auto rounded">
                </td>
                <td>{{ $s->title }}</td>
                <td>{{ $s->sort_order }}</td>
                <td>
                    {!! $s->status
                        ? '<span class="text-green-600 font-bold">Hiện</span>'
                        : '<span class="text-red-600 font-bold">Ẩn</span>' !!}
                </td>
                <td class="space-x-2">
                    <a href="{{ route('admin.sliders.edit',$s) }}"
                       class="bg-blue-600 text-white px-3 py-1 rounded text-sm">Sửa</a>

                    <form action="{{ route('admin.sliders.destroy',$s) }}"
                          method="POST" class="inline"
                          onsubmit="return confirm('Xoá slider?')">
                        @csrf @method('DELETE')
                        <button class="bg-red-600 text-white px-3 py-1 rounded text-sm">
                            Xoá
                        </button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
