@extends('admin.layouts.admin')
@section('title','Nhà cung cấp')

@section('content')

<div class="flex justify-between mb-6">
    <h1 class="text-3xl font-bold">Nhà cung cấp</h1>
    <a href="{{ route('admin.suppliers.create') }}"
       class="bg-pink-600 text-white px-6 py-3 rounded-lg font-bold">
        + Thêm NCC
    </a>
</div>

<table class="w-full bg-white rounded-xl shadow overflow-hidden">
    <thead class="bg-gray-100">
        <tr>
            <th class="p-4 text-left">Tên</th>
            <th>Mã</th>
            <th>Liên hệ</th>
            <th>Điện thoại</th>
            <th>Trạng thái</th>
            <th class="w-32">Hành động</th>
        </tr>
    </thead>
    <tbody>
        @foreach($suppliers as $s)
        <tr class="border-t">
            <td class="p-4 font-semibold">{{ $s->name }}</td>
            <td>{{ $s->code }}</td>
            <td>{{ $s->contact_person }}</td>
            <td>{{ $s->phone }}</td>
            <td>
                <span class="{{ $s->status ? 'text-green-600' : 'text-red-600' }}">
                    {{ $s->status ? 'Hoạt động' : 'Ẩn' }}
                </span>
            </td>
            <td class="flex gap-2 p-4">
                <a href="{{ route('admin.suppliers.edit',$s) }}"
                   class="px-3 py-1 bg-blue-600 text-white rounded">
                    Sửa
                </a>
                <form method="POST"
                      action="{{ route('admin.suppliers.destroy',$s) }}"
                      onsubmit="return confirm('Xóa nhà cung cấp?')">
                    @csrf @method('DELETE')
                    <button class="px-3 py-1 bg-red-600 text-white rounded">
                        Xóa
                    </button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

<div class="mt-6">
    {{ $suppliers->links() }}
</div>

@endsection
