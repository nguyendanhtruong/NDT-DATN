@extends('admin.layouts.admin')
@section('title','Danh sách sản phẩm')

@section('content')

<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold">Sản phẩm</h1>

    <a href="{{ route('admin.products.create') }}"
       class="bg-pink-600 text-white px-4 py-2 rounded-lg">
        + Thêm sản phẩm
    </a>
</div>

<table class="w-full bg-white rounded-xl overflow-hidden shadow">
    <thead class="bg-gray-100">
    <tr class="text-left">
        <th class="p-3">Ảnh</th>
        <th class="p-3">Tên</th>
        <th class="p-3">Danh mục</th>
        <th class="p-3">Giá</th>
        <th class="p-3">Kho</th>
        <th class="p-3">Trạng thái</th>
        <th class="p-3 text-right">Hành động</th>
    </tr>
    </thead>

    <tbody>
    @foreach($products as $product)
        <tr class="border-t hover:bg-gray-50">
            {{-- Ảnh --}}
            <td class="p-3">
                <img
                    src="{{ asset('uploads/products/main/'.$product->image) }}"
                    class="w-20 h-20 object-cover rounded"
                >
            </td>

            {{-- Tên --}}
            <td class="p-3 font-semibold">
                {{ $product->name }}

                {{-- Ảnh phụ --}}
                @if($product->images->count())
                    <div class="flex gap-1 mt-2">
                        @foreach($product->images as $img)
                            <img
                                src="{{ asset('uploads/products/gallery/'.$img->image) }}"
                                class="w-10 h-10 object-cover rounded border"
                            >
                        @endforeach
                    </div>
                @endif
            </td>

            {{-- Danh mục --}}
            <td class="p-3">
                {{ $product->category->name ?? '-' }}
            </td>

            {{-- Giá --}}
            <td class="p-3">
                <span class="font-bold text-pink-600">
                    {{ number_format($product->sale_price ?? $product->price) }} ₫
                </span>
            </td>

            {{-- Kho --}}
            <td class="p-3">
                {{ $product->stock }}
            </td>

            {{-- Trạng thái --}}
            <td class="p-3">
                @if($product->status)
                    <span class="px-2 py-1 text-xs bg-green-100 text-green-700 rounded">
                        Hiển thị
                    </span>
                @else
                    <span class="px-2 py-1 text-xs bg-red-100 text-red-700 rounded">
                        Ẩn
                    </span>
                @endif
            </td>

            {{-- Hành động --}}
            <td class="p-3 text-right">
                <a href="{{ route('admin.products.edit',$product) }}"
                   class="text-blue-600 hover:underline mr-3">
                    Sửa
                </a>

                <form method="POST"
                      action="{{ route('admin.products.destroy',$product) }}"
                      class="inline">
                    @csrf
                    @method('DELETE')
                    <button
                        onclick="return confirm('Xóa sản phẩm này?')"
                        class="text-red-600 hover:underline">
                        Xóa
                    </button>
                </form>
            </td>
        </tr>
    @endforeach
    </tbody>
</table>

<div class="mt-6">
    {{ $products->links() }}
</div>

@endsection
