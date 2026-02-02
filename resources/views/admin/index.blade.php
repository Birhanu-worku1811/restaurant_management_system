<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — {{ config('app.name', 'Restaurant') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="{{ asset('css/theme.css') }}" rel="stylesheet">
    <style>
        body { background: var(--bg-page); }
        .admin-main {
            margin-left: 260px;
            margin-top: 56px;
            padding: 1.5rem 2rem 2rem;
            min-height: calc(100vh - 56px);
        }
        .admin-main h1 { margin: 0 0 1.5rem; font-size: 1.5rem; color: var(--text); }
        .stat-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; margin-bottom: 2rem; }
        .stat-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 1.25rem;
            transition: border-color 0.2s;
        }
        .stat-card:hover { border-color: var(--accent-muted); }
        .stat-card h3 { font-size: 0.8rem; font-weight: 500; color: var(--text-muted); margin: 0 0 0.35rem; text-transform: uppercase; letter-spacing: 0.04em; }
        .stat-card .value { font-size: 1.75rem; font-weight: 600; color: var(--text); }
        .chart-row { display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 1.5rem; }
        .chart-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 1.5rem;
        }
        .chart-card h2 { font-size: 1.1rem; margin: 0 0 1rem; color: var(--text); }
        @media (max-width: 768px) { .admin-main { margin-left: 0; margin-top: 56px; } }
    </style>
</head>
<body>
@include('admin.utils.header')
@include('admin.utils.sidebar')

<div class="admin-main">
    <h1>Analytics</h1>

    @php
        $total_cash = 0;
        $total_bank = 0;
        $total_unpaid = 0;
        foreach ($payments as $sell) {
            $total_cash += $sell->cash;
            $total_bank += $sell->bank;
            $total_unpaid += $sell->unpaid;
        }
        $total_sells = $total_cash + $total_bank + $total_unpaid;
    @endphp

    <div class="stat-grid">
        <div class="stat-card">
            <h3>Total sells</h3>
            <div class="value">ETB {{ number_format($total_sells) }}</div>
        </div>
        <a href="{{ route('view-waiters') }}" class="stat-card stat-card-link" style="text-decoration: none; color: inherit;">
            <h3>Waiters</h3>
            <div class="value">{{ $waiters }}</div>
            <span style="font-size: 0.85rem; color: var(--accent); margin-top: 0.5rem; display: block;">View all →</span>
        </a>
        <a href="{{ route('view-foods') }}" class="stat-card stat-card-link" style="text-decoration: none; color: inherit;">
            <h3>Foods</h3>
            <div class="value">{{ $foods_count }}</div>
            <span style="font-size: 0.85rem; color: var(--accent); margin-top: 0.5rem; display: block;">View all →</span>
        </a>
        <div class="stat-card">
            <h3>Drinks</h3>
            <div class="value">{{ $drinks_count }}</div>
        </div>
    </div>

    <div class="chart-row">
        <div class="chart-card">
            <h2>Top selling waiters</h2>
            <canvas id="waitersChart" height="220"></canvas>
        </div>
        <div class="chart-card">
            <h2>Top selling foods</h2>
            <canvas id="foodsChart" height="220"></canvas>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
(function() {
    var palette = ['#c9a227', '#3d3b39', '#6b6a65', '#a8a29e', '#16a34a'];
    new Chart(document.getElementById('waitersChart').getContext('2d'), {
        type: 'doughnut',
        data: {
            labels: @json($topSellingWaiters->pluck('waiter_name')),
            datasets: [{ data: @json($topSellingWaiters->pluck('total_sales')), backgroundColor: palette }]
        },
        options: { plugins: { legend: { labels: { color: '#a8a29e' } } } }
    });
    new Chart(document.getElementById('foodsChart').getContext('2d'), {
        type: 'bar',
        data: {
            labels: @json($topSellingFoods->pluck('name')),
            datasets: [{ label: 'Orders', data: @json($topSellingFoods->pluck('orders_count')), backgroundColor: '#c9a227' }]
        },
        options: {
            scales: { y: { beginAtZero: true, ticks: { color: '#a8a29e' }, grid: { color: '#3d3b39' } }, x: { ticks: { color: '#a8a29e' }, grid: { color: '#3d3b39' } } },
            plugins: { legend: { display: false } }
        }
    });
})();
</script>
</body>
</html>
