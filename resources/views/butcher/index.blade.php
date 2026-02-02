@php
    use App\Models\Food;
    use Illuminate\Support\Facades\DB;
    $user_id = session('user_id');
    $user = isset($user_id) ? \App\Models\User::find($user_id) : null;
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Butcher orders — {{ config('app.name', 'Restaurant') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="{{ asset('css/theme.css') }}" rel="stylesheet">
    <style>
        body { background: var(--bg-page); margin: 0; min-height: 100vh; }
        .orders-wrap { padding: 1.5rem 2rem; max-width: 1200px; margin: 0 auto; }
        .orders-wrap h1 { margin: 0 0 1.25rem; font-size: 1.35rem; color: var(--text); }
        .orders-card { background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius); box-shadow: var(--shadow); overflow: hidden; }
        .orders-card .table-theme { margin: 0; }
        .orders-card .table-theme th, .orders-card .table-theme td { padding: 0.85rem 1rem; }
        .item-table { width: 100%; border-collapse: collapse; font-size: 0.95rem; }
        .item-table td { padding: 0.5rem 0.75rem; border-bottom: 1px solid var(--border); color: var(--text); }
        .item-table tr:last-child td { border-bottom: none; }
        .order-actions { display: flex; gap: 0.5rem; flex-wrap: wrap; }
        .order-actions .btn-theme { padding: 0.4rem 0.75rem; font-size: 0.85rem; }
        @if(session('user_id')) .orders-wrap { margin-left: 135px; } @endif
    </style>
</head>
<body>
<div class="orders-wrap">
    <h1>Butcher — meat orders</h1>
    <div class="orders-card" id="ordersContainer">
        @include('butcher.partials.orders_table')
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
function fetchOrders() {
    $.ajax({ url: '{{ route("butcher") }}', type: 'GET', success: function(data) { $('#ordersContainer').html(data); }, error: function() { console.error('Error fetching orders'); } });
}
setInterval(fetchOrders, 5000);
fetchOrders();
</script>
</body>
</html>
