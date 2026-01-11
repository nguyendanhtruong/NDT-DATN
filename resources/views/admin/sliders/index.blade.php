@extends('admin.layouts.admin')

@section('title','Slider')

@section('content')
<h1 class="text-2xl font-bold mb-6">📸 Quản lý Slider</h1>

@if(session('success'))
    <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
        {{ session('success') }}
    </div>
@endif

<a href="{{ route('admin.sliders.create') }}"
   class="bg-pink-600 text-white px-4 py-2 rounded mb-4 inline-block">
    ➕ Thêm slider
</a>

<table class="w-full bg-white rounded shadow">
    <thead>
        <tr class="bg-gray-100 text-left">
            <th class="p-3">Ảnh</th>
            <th>Tiêu đề</th>
            <th>Thứ tự</th>
            <th>Trạng thái</th>
            <th width="150">Hành động</th>
        </tr>
    </thead>
    <tbody>
        @foreach($sliders as $slider)
        <tr class="border-t">
            <td class="p-3">
                <img src="{{ asset('storage/'.$slider->image) }}" class="w-32 rounded">
            </td>
            <td>{{ $slider->title }}</td>
            <td>{{ $slider->sort_order }}</td>
            <td>
                {!! $slider->status
                    ? '<span class="text-green-600">Hiển thị</span>'
                    : '<span class="text-gray-400">Ẩn</span>' !!}
            </td>
            <td>
                <a href="{{ route('admin.sliders.edit',$slider->id) }}"
                   class="text-blue-600">Sửa</a>

                <form action="{{ route('admin.sliders.destroy',$slider->id) }}"
                      method="POST"
                      class="inline"
                      onsubmit="return confirm('Xoá slider?')">
                    @csrf
                    @method('DELETE')
                    <button class="text-red-600 ml-2">Xoá</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
