@extends('admin.layouts.admin')
@section('title','Dashboard')

@section('content')

<h1 class="text-3xl font-extrabold mb-8">Dashboard</h1>

<!-- CARDS -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-10">
    <div class="bg-white p-6 rounded-2xl shadow">
        <p class="text-gray-500">Doanh thu hôm nay</p>
        <p class="text-2xl font-bold text-green-600">
            {{ number_format($todayRevenue) }} ₫
        </p>
    </div>

    <div class="bg-white p-6 rounded-2xl shadow">
        <p class="text-gray-500">Đơn hàng hôm nay</p>
        <p class="text-2xl font-bold">{{ $todayOrders }}</p>
    </div>

    <div class="bg-white p-6 rounded-2xl shadow">
        <p class="text-gray-500">Khách hàng mới</p>
        <p class="text-2xl font-bold">{{ $newCustomers }}</p>
    </div>

    <div class="bg-white p-6 rounded-2xl shadow">
        <p class="text-gray-500">Sắp hết hàng</p>
        <p class="text-2xl font-bold text-red-500">{{ $lowStockCount }}</p>
    </div>
</div>

<!-- CHART -->
<div class="bg-white p-6 rounded-2xl shadow">
    <h2 class="font-bold mb-4">Doanh thu 7 ngày gần nhất</h2>
    <canvas id="revenueChart" height="120"></canvas>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const chartEl = document.getElementById('revenueChart');

const labels = JSON.parse(chartEl.dataset.labels);
const revenues = JSON.parse(chartEl.dataset.revenues);

new Chart(chartEl, {
    type: 'line',
    data: {
        labels: labels,
        datasets: [{
            label: 'Doanh thu',
            data: revenues,
            borderColor: '#ec4899',
            backgroundColor: 'rgba(236,72,153,0.15)',
            fill: true,
            tension: 0.4
        }]
    }
});
</script>


@endsection
