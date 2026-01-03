@extends('admin.layouts.admin')

@section('title','Quản lý Blog')

@section('content')
<div class="p-6">

    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold">Quản lý Blog</h1>
        <a href="{{ route('admin.blogs.create') }}"
           class="bg-pink-600 text-white px-5 py-2 rounded-lg font-semibold">
            + Thêm bài viết
        </a>
    </div>

    @if(session('success'))
        <div class="mb-4 bg-green-100 text-green-700 px-4 py-3 rounded">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-pink-600 text-white">
                <tr>
                    <th class="p-3">Ảnh</th>
                    <th class="p-3 text-left">Tiêu đề</th>
                    <th class="p-3">Tác giả</th>
                    <th class="p-3">Lượt xem</th>
                    <th class="p-3">Trạng thái</th>
                    <th class="p-3">Hành động</th>
                </tr>
            </thead>
            <tbody>
                @foreach($blogs as $blog)
                <tr class="border-b hover:bg-gray-50 text-center">
                    <td class="p-3">
                        <img src="{{ $blog->image_url }}"
                             class="w-20 h-14 object-cover rounded mx-auto">
                    </td>
                    <td class="p-3 text-left font-semibold">
                        {{ $blog->title }}
                    </td>
                    <td class="p-3">
                        {{ $blog->author->name ?? 'N/A' }}
                    </td>
                    <td class="p-3">
                        {{ $blog->views }}
                    </td>
                    <td class="p-3">
                        @if($blog->status)
                            <span class="text-green-600 font-bold">Hiển thị</span>
                        @else
                            <span class="text-red-600 font-bold">Ẩn</span>
                        @endif
                    </td>
                    <td class="p-3 space-x-2">
                        <a href="{{ route('admin.blogs.edit',$blog) }}"
                           class="bg-blue-600 text-white px-3 py-1 rounded text-xs">
                            Sửa
                        </a>
                        <form action="{{ route('admin.blogs.destroy',$blog) }}"
                              method="POST"
                              class="inline"
                              onsubmit="return confirm('Xoá bài viết?')">
                            @csrf
                            @method('DELETE')
                            <button class="bg-red-600 text-white px-3 py-1 rounded text-xs">
                                Xoá
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $blogs->links() }}
    </div>
</div>
@endsection
