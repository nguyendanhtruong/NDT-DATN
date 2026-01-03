<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Lịch sử kho - {{ $product->name }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="p-8 bg-gray-100">

<h1 class="text-3xl font-bold mb-6">
    📜 Lịch sử kho: {{ $product->name }}
</h1>

<a href="{{ route('admin.stock.index') }}"
   class="inline-block mb-6 bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded">
    ← Quay lại tồn kho
</a>

<table class="w-full bg-white border">
    <thead class="bg-pink-600 text-white">
        <tr>
            <th class="p-3">Loại</th>
            <th>Số lượng</th>
            <th>Tồn sau</th>
            <th>Ghi chú</th>
            <th>Thời gian</th>
        </tr>
    </thead>
    <tbody>
        @foreach($histories as $h)
        <tr class="border-b text-center">
            <td>
                @if($h->reference_type === 'import')
                    <span class="text-green-600 font-bold">Nhập</span>
                @elseif($h->reference_type === 'sale')
                    <span class="text-red-600 font-bold">Xuất</span>
                @else
                    <span class="text-blue-600 font-bold">Điều chỉnh</span>
                @endif
            </td>

            <td class="{{ $h->quantity_change > 0 ? 'text-green-600' : 'text-red-600' }}">
                {{ $h->quantity_change }}
            </td>

            <td>{{ $h->quantity_after }}</td>
            <td>{{ $h->note }}</td>
            <td>{{ $h->created_at }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

</body>
</html>
