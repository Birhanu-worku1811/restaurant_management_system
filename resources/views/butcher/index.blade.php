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
    <title>Butcher Orders</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f5f5f5; margin: 0; padding: 0; display: flex; justify-content: center; align-items: center; height: 100vh; background-image: url("{{ asset('images/landing_background.png') }}"); overflow: hidden; font-size: 16px; }
        .table-container { width: 100%; height: 90vh; overflow-y: auto; padding: 20px; background-color: white; box-shadow: 0 0 10px rgba(0, 0, 0, 0.1); border-radius: 10px; @if(session('user_id')) margin-left: 135px; @endif font-size: 18px; }
        .order-table { width: 100%; border-collapse: collapse; font-size: 18px; }
        .order-table th, .order-table td { border: 1px solid #ddd; padding: 8px; text-align: left; font-size: 18px; }
        .order-table th { background-color: #f2f2f2; text-align: center; font-size: 20px; }
        .item-table { width: 100%; border-collapse: collapse; font-size: 18px; }
        .item-table th, .item-table td { padding: 8px; border: 1px solid #ddd; text-align: center; font-size: 18px; }
        .btn-cancel, .btn-approve { background-color: #e74c3c; color: white; border: none; padding: 10px 15px; cursor: pointer; border-radius: 5px; margin-right: 5px; font-size: 16px; }
        .btn-approve { background-color: green; }
        .btn-disabled { background-color: #cccccc; color: #666666; cursor: not-allowed; }
        .item-row td { padding: 8px 0; font-size: 25px; }
        .action-form { display: inline-block; font-size: 18px; }
    </style>
</head>
<body>

<div class="table-container">
    @include('butcher.partials.orders_table')
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    function fetchOrders() {
        $.ajax({
            url: '{{ route("butcher") }}',
            type: 'GET',
            success: function(data) { $('.table-container').html(data); },
            error: function(error) { console.error("Error fetching orders:", error); }
        });
    }
    setInterval(fetchOrders, 5000);
    fetchOrders();
</script>

</body>
</html>
