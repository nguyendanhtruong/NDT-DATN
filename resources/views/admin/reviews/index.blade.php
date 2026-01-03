@extends('admin.layouts.admin')

@section('title', 'Quản lý đánh giá')

@section('content')
<div class="max-w-7xl mx-auto">

    <!-- HEADER -->
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-extrabold text-gray-800">
            ⭐ Quản lý đánh giá sản phẩm
        </h1>
    </div>

    <!-- FLASH MESSAGE -->
    @if(session('success'))
        <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-6 py-4 rounded-xl">
            {{ session('success') }}
        </div>
    @endif

    <!-- TABLE -->
    <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-100">
                <tr class="text-left text-gray-600 text-sm uppercase">
                    <th class="px-6 py-4">Sản phẩm</th>
                    <th class="px-6 py-4">Khách hàng</th>
                    <th class="px-6 py-4">Đánh giá</th>
                    <th class="px-6 py-4">Nội dung</th>
                    <th class="px-6 py-4 text-center">Trạng thái</th>
                    <th class="px-6 py-4 text-center">Hành động</th>
                </tr>
            </thead>

            <tbody class="divide-y">
                @forelse($reviews as $review)
                    <tr class="hover:bg-gray-50">

                        <!-- PRODUCT -->
                        <td class="px-6 py-4">
                            <div class="font-semibold text-gray-800">
                                {{ $review->product->name ?? '—' }}
                            </div>
                        </td>

                        <!-- USER -->
                        <td class="px-6 py-4">
                            <div class="font-semibold">
                                {{ $review->user->name ?? 'Ẩn danh' }}
                            </div>
                        </td>

                        <!-- RATING -->
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-1 text-yellow-400">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="fa-solid fa-star {{ $i <= $review->rating ? '' : 'text-gray-300' }}"></i>
                                @endfor
                            </div>
                        </td>

                        <!-- COMMENT -->
                        <td class="px-6 py-4 max-w-md">
                            <p class="text-gray-600 line-clamp-2">
                                {{ $review->comment }}
                            </p>
                        </td>

                        <!-- STATUS -->
                        <td class="px-6 py-4 text-center">
                            @if($review->status)
                                <span class="px-3 py-1 rounded-full text-sm font-bold
                                             bg-green-100 text-green-700">
                                    Đã duyệt
                                </span>
                            @else
                                <span class="px-3 py-1 rounded-full text-sm font-bold
                                             bg-yellow-100 text-yellow-700">
                                    Chờ duyệt
                                </span>
                            @endif
                        </td>

                        <!-- ACTIONS -->
                        <td class="px-6 py-4 text-center">
                            <div class="flex justify-center gap-3">

                                <!-- TOGGLE STATUS -->
                                <form method="POST"
                                      action="{{ route('admin.reviews.update', $review->id) }}">
                                    @csrf
                                    @method('PUT')

                                    <input type="hidden" name="status" value="{{ $review->status ? 0 : 1 }}">

                                    <button
                                        class="px-4 py-2 rounded-lg text-white font-semibold
                                        {{ $review->status ? 'bg-yellow-500 hover:bg-yellow-600' : 'bg-green-600 hover:bg-green-700' }}">
                                        {{ $review->status ? 'Ẩn' : 'Duyệt' }}
                                    </button>
                                </form>

                                <!-- DELETE -->
                                <form method="POST"
                                      action="{{ route('admin.reviews.destroy', $review->id) }}"
                                      onsubmit="return confirm('Xóa đánh giá này?')">
                                    @csrf
                                    @method('DELETE')

                                    <button class="px-4 py-2 rounded-lg bg-red-600 hover:bg-red-700 text-white font-semibold">
                                        Xóa
                                    </button>
                                </form>

                            </div>
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-10 text-gray-500">
                            Chưa có đánh giá nào
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- PAGINATION -->
    <div class="mt-8">
        {{ $reviews->links('pagination::tailwind') }}
    </div>
</div>
@endsection
