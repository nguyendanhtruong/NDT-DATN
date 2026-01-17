@extends('admin.layouts.admin')

@section('title','Trang tĩnh')

@section('content')

<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold">📄 Quản lý trang tĩnh</h1>

    <a href="{{ route('admin.pages.create') }}"
       class="bg-pink-600 hover:bg-pink-700
              text-white px-5 py-2 rounded-lg font-semibold">
        + Thêm trang
    </a>
</div>

@if(session('success'))
    <div class="bg-green-100 text-green-700 p-4 rounded mb-6">
        {{ session('success') }}
    </div>
@endif

<div class="bg-white rounded-xl shadow overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-gray-100">
            <tr>
                <th class="p-3 text-left">Tiêu đề</th>
                <th class="p-3">Slug</th>
                <th class="p-3">Trạng thái</th>
                <th class="p-3 text-right">Hành động</th>
            </tr>
        </thead>
        <tbody>
        @foreach($pages as $page)
            <tr class="border-t hover:bg-gray-50">
                <td class="p-3 font-semibold">
                    {{ $page->title }}
                </td>

                <td class="p-3 text-gray-500">
                    /{{ $page->slug }}
                </td>

                <td class="p-3">
                    @if($page->status)
                        <span class="text-green-600 font-semibold">
                            Hiển thị
                        </span>
                    @else
                        <span class="text-gray-400">
                            Ẩn
                        </span>
                    @endif
                </td>

                <td class="p-3 text-right space-x-3">
                    <a href="{{ route('admin.pages.edit',$page) }}"
                       class="text-blue-600 hover:underline">
                        Sửa
                    </a>

                    <form action="{{ route('admin.pages.destroy',$page) }}"
                          method="POST"
                          class="inline"
                          onsubmit="return confirm('Xoá trang này?')">
                        @csrf
                        @method('DELETE')
                        <button class="text-red-600 hover:underline">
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
    {{ $pages->links() }}
</div>

@endsection
