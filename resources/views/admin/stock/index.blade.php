<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý tồn kho</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gradient-to-br from-pink-50 to-purple-50 min-h-screen p-8">

<!-- HEADER -->
<div class="flex items-center justify-between mb-10">
    <div>
        <h1 class="text-4xl font-extrabold text-gray-800">📦 Quản lý tồn kho</h1>
        <p class="text-gray-600 mt-2">Theo dõi số lượng tồn, bán ra và lịch sử kho</p>
    </div>

    <a href="{{ route('admin.dashboard') }}"
       class="bg-pink-600 hover:bg-pink-700 text-white px-6 py-3 rounded-xl shadow font-bold transition">
        ← Quay lại Dashboard
    </a>
</div>

<!-- THỐNG KÊ NHANH -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
    <div class="bg-white p-6 rounded-2xl shadow">
        <p class="text-gray-500">Tổng sản phẩm</p>
        <p class="text-4xl font-bold text-pink-600">{{ count($products) }}</p>
    </div>

    <div class="bg-white p-6 rounded-2xl shadow">
        <p class="text-gray-500">Tổng tồn kho</p>
        <p class="text-4xl font-bold text-green-600">
            {{ $products->sum('stock') }}
        </p>
    </div>

    <div class="bg-white p-6 rounded-2xl shadow">
        <p class="text-gray-500">Sắp hết hàng (&lt; 10)</p>
        <p class="text-4xl font-bold text-red-600">
            {{ $products->where('stock','<',10)->count() }}
        </p>
    </div>
</div>

<!-- BẢNG TỒN KHO -->
<div class="bg-white rounded-2xl shadow overflow-x-auto">
    <table class="w-full text-left">
        <thead class="bg-gradient-to-r from-pink-600 to-purple-600 text-white">
            <tr>
                <th class="p-4">#</th>
                <th>Sản phẩm</th>
                <th class="text-center">Tồn kho</th>
                <th class="text-center">Đã bán</th>
                <th class="text-center">Trạng thái</th>
                <th class="text-center">Hành động</th>
            </tr>
        </thead>

        <tbody>
            @foreach($products as $index => $p)
            <tr class="border-b hover:bg-pink-50 transition">
                <td class="p-4 font-bold">{{ $index + 1 }}</td>

                <td>
                    <p class="font-semibold text-gray-800">{{ $p->name }}</p>
                </td>

                <td class="text-center font-bold
                    @if($p->stock == 0) text-red-700
                    @elseif($p->stock < 10) text-red-500
                    @else text-green-600 @endif">
                    {{ $p->stock }}
                </td>

                <td class="text-center">{{ $p->sold }}</td>

                <td class="text-center">
                    @if($p->stock == 0)
                        <span class="bg-red-100 text-red-700 px-4 py-1 rounded-full text-sm font-bold">
                            Hết hàng
                        </span>
                    @elseif($p->stock < 10)
                        <span class="bg-yellow-100 text-yellow-700 px-4 py-1 rounded-full text-sm font-bold">
                            Sắp hết
                        </span>
                    @else
                        <span class="bg-green-100 text-green-700 px-4 py-1 rounded-full text-sm font-bold">
                            Còn hàng
                        </span>
                    @endif
                </td>

                <td class="text-center">
                    <a href="{{ route('admin.stock.history', $p->id) }}"
                       class="inline-block bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-bold transition">
                        Lịch sử kho
                    </a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

</body>
</html>
