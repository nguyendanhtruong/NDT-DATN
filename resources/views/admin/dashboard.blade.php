@extends('admin.layouts.admin')

@section('title','Dashboard')

@section('content')

<h1 class="text-3xl font-bold mb-8 flex items-center gap-2">
    📊 Dashboard
</h1>

<!-- ================= DOANH THU ================= -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-10">

    @php
        $cards = [
            ['title'=>'Hôm nay','value'=>$revenueToday,'color'=>'pink','icon'=>'💰'],
            ['title'=>'Tuần này','value'=>$revenueWeek,'color'=>'blue','icon'=>'📆'],
            ['title'=>'Tháng này','value'=>$revenueMonth,'color'=>'green','icon'=>'🗓️'],
            ['title'=>'Năm nay','value'=>$revenueYear,'color'=>'purple','icon'=>'🏆'],
        ];
    @endphp

    @foreach($cards as $card)
    <div class="bg-gradient-to-r from-{{ $card['color'] }}-50 to-white
                p-6 rounded-2xl shadow hover:shadow-lg transition">
        <div class="flex items-center justify-between">
            <p class="text-gray-500">{{ $card['title'] }}</p>
            <span class="text-2xl">{{ $card['icon'] }}</span>
        </div>
        <p class="text-2xl font-extrabold text-{{ $card['color'] }}-600 mt-2">
            {{ number_format($card['value']) }} ₫
        </p>
    </div>
    @endforeach

</div>

<!-- ================= THỐNG KÊ NHANH ================= -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-10">

    <div class="bg-white p-6 rounded-2xl shadow hover:shadow-lg transition">
        <p class="text-gray-500">📦 Đơn hôm nay</p>
        <p class="text-3xl font-bold mt-2">{{ $orderToday }}</p>
    </div>

    <div class="bg-white p-6 rounded-2xl shadow hover:shadow-lg transition">
        <p class="text-gray-500">👥 Khách hàng</p>
        <p class="text-3xl font-bold mt-2">{{ $totalCustomers }}</p>
        <p class="text-sm text-green-600">+{{ $newCustomers }} hôm nay</p>
    </div>

    <div class="bg-white p-6 rounded-2xl shadow hover:shadow-lg transition">
        <p class="text-gray-500">🛍️ Sản phẩm</p>
        <p class="text-3xl font-bold mt-2">{{ $totalProducts }}</p>
    </div>

    <div class="bg-white p-6 rounded-2xl shadow hover:shadow-lg transition">
        <p class="text-gray-500">⚠️ Sắp hết kho</p>
        <p class="text-3xl font-bold text-red-600 mt-2">{{ $lowStock }}</p>
    </div>

</div>

<!-- ================= BIỂU ĐỒ ================= -->
<div class="bg-white p-8 rounded-2xl shadow mb-10">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-xl font-bold">📈 Doanh thu 7 ngày gần nhất</h2>
        <span class="text-sm text-gray-400">VNĐ</span>
    </div>

    <canvas
        id="revenueChart"
        data-revenue='@json($revenue7Days)'
        height="120">
    </canvas>
</div>

<!-- ================= TOP SẢN PHẨM ================= -->
<div class="bg-white p-8 rounded-2xl shadow">
    <h2 class="text-xl font-bold mb-6">🔥 Top sản phẩm bán chạy</h2>

    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50">
                <tr class="text-left text-gray-600">
                    <th class="p-3">Tên sản phẩm</th>
                    <th class="p-3 text-center">Đã bán</th>
                    <th class="p-3 text-center">Tồn kho</th>
                </tr>
            </thead>
            <tbody>
            @foreach($topProducts as $product)
                <tr class="border-b hover:bg-pink-50 transition">
                    <td class="p-3 font-medium">{{ $product->name }}</td>
                    <td class="p-3 text-center text-green-600 font-semibold">
                        {{ $product->sold }}
                    </td>
                    <!-- ==== dưới 5 sp sẽ cảnh báo === --->
                    <td class="p-3 text-center">
                        <span class="{{ $product->stock <= 5 ? 'text-red-600 font-bold' : '' }}">
                            {{ $product->stock }}
                        </span>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- ================= CHART JS /biểu đồ ================= -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    const canvas = document.getElementById('revenueChart');

    if (canvas && canvas.dataset.revenue) {
        const chartData = JSON.parse(canvas.dataset.revenue);

        new Chart(canvas, {
            type: 'line',
            data: {
                labels: chartData.map(i => i.date),
                datasets: [{
                    label: 'Doanh thu (VNĐ)',
                    data: chartData.map(i => i.value),
                    borderColor: '#db2777',
                    backgroundColor: 'rgba(219,39,119,0.15)',
                    borderWidth: 3,
                    tension: 0.4,
                    fill: true,
                    pointRadius: 4
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { display: true }
                },
                scales: {
                    y: {
                        ticks: {
                            callback: v =>
                                v.toLocaleString('vi-VN') + ' ₫'
                        }
                    }
                }
            }
        });
    }
</script>

@endsection
