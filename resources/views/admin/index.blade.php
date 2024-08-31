<!-- resources/views/admin/index.blade.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            color: #333;
            background-image: url("{{asset('images/landing_background.png')}}");
            background-size: cover;
        }

        .content {
            margin-left: 270px; /* Offset to leave space for the sidebar */
            padding: 20px;
        }

        .content .card {
            background-color: white;
            border: none;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .content h1 {
            color: #fff;
            margin-bottom: 20px;
            font-size: 1.5rem; /* Decrease font size for main title */
        }

        .chart-container {
            padding: 20px;
        }

        .chart-container h2 {
            margin-bottom: 10px;
            color: #333;
            font-size: 1.25rem; /* Decrease font size for chart titles */
        }

        .card-header {
            background-color: #f8f9fa;
            color: #333;
            border-bottom: 1px solid #dee2e6;
            font-size: 1rem; /* Decrease font size for card headers */
        }

        .card h3 {
            font-size: 1rem; /* Decrease font size for sub-headings */
        }

        .card h2 {
            font-size: 1.5rem; /* Decrease font size for totals */
        }
    </style>
</head>
<body>
@include('admin.utils.header')
@include('admin.utils.sidebar')

<div class="content">
    <h1 style="color: white">Analytics</h1>

    <!-- Top Row Cards -->
    <div class="row">
        <div class="col-md-3">
            <div class="card p-3">
                @php
                    // Initialize totals
                    $total_cash = 0;
                    $total_bank = 0;
                    $total_unpaid = 0;

                    // Iterate over the collection to sum the values
                    foreach ($payments as $sell) {
                        $total_cash += $sell->cash;
                        $total_bank += $sell->bank;
                        $total_unpaid += $sell->unpaid;
                    }

                    // Calculate the total sells
                    $total_sells = $total_cash + $total_bank + $total_unpaid;
                @endphp
                <h3>Total Sells</h3>
                <h2>ETB {{$total_sells}}</h2>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card p-3">
                <h3>Total Waiters</h3>
                <h2>{{$waiters}}</h2>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card p-3">
                <h3>Foods Count</h3>
                <h2>{{$foods_count}}</h2>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card p-3">
                <h3>Drinks Count</h3>
                <h2>{{$drinks_count}}</h2>
            </div>
        </div>
    </div>

    <!-- Top Selling Waiters Chart -->
    <div class="row">
        <div class="col-md-6">
            <div class="card p-3">
                <div class="chart-container">
                    <h2>Top Selling Waiters</h2>
                    <canvas id="waitersChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Top Selling Foods Chart -->
        <div class="col-md-6">
            <div class="card p-3">
                <div class="chart-container">
                    <h2>Top Selling Foods</h2>
                    <canvas id="foodsChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Data for Top Selling Waiters Chart
    const waitersChartCtx = document.getElementById('waitersChart').getContext('2d');
    const waitersChart = new Chart(waitersChartCtx, {
        type: 'doughnut',
        data: {
            labels: @json($topSellingWaiters->pluck('waiter_name')),  // Use waiter names here
            datasets: [{
                label: 'Total Sales',
                data: @json($topSellingWaiters->pluck('total_sales')),
                backgroundColor: ['#ff6384', '#36a2eb', '#cc65fe', '#ffce56', '#4bc0c0'],
            }]
        },
    });

    // Data for Top Selling Foods Chart
    const foodsChartCtx = document.getElementById('foodsChart').getContext('2d');
    const foodsChart = new Chart(foodsChartCtx, {
        type: 'bar',
        data: {
            labels: @json($topSellingFoods->pluck('name')),  // Ensure correct label
            datasets: [{
                label: 'Total Orders',
                data: @json($topSellingFoods->pluck('orders_count')),  // Ensure correct data
                backgroundColor: '#ff6384',
            }]
        },
        options: {
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
</script>

</body>
</html>
