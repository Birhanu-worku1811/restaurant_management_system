<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View orders — {{ config('app.name', 'Restaurant') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="{{ asset('css/theme.css') }}" rel="stylesheet">
    <style>
        body { background: var(--bg-page); margin: 0; }
        .admin-main { margin-left: 260px; margin-top: 56px; padding: 1.5rem 2rem 2rem; }
        .admin-main h1 { margin: 0 0 1.25rem; font-size: 1.35rem; color: var(--text); }
        .orders-card { background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius); box-shadow: var(--shadow); overflow: hidden; }
        @media (max-width: 768px) { .admin-main { margin-left: 0; } }
    </style>
</head>
<body>
@include('admin.utils.header')
@include('admin.utils.sidebar')

<div class="admin-main">
    <h1>Orders</h1>
    <div class="orders-card" id="ordersContainer">
        @include('admin.orders.partials.orders_table')
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
function fetchOrders() {
    $.ajax({ url: '{{ route("view-orders", true) }}', type: 'GET', success: function(data) { $('#ordersContainer').html(data); }, error: function() { console.error('Error fetching orders'); } });
}
setInterval(fetchOrders, 5000);
fetchOrders();
</script>
</body>
</html>
