@php
    use App\Models\Food;
    use Illuminate\Support\Facades\DB;

    // Retrieve user ID from session and check if it belongs to the users table
    $user_id = session('user_id');
    $user = isset($user_id) ? \App\Models\User::find($user_id) : null;
@endphp

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Baresta Orders</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background-image: url("{{ asset('images/landing_background.png') }}");
            overflow: hidden;
        }

        .table-container {
            width: 100%;
            height: 90vh;
            overflow-y: auto;
            padding: 20px;
            background-color: white;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
            @if(session('user_id'))
                margin-left: 300px; /* Add margin to avoid overlap with sidebar */
            @endif
        }

        .order-table {
            width: 100%;
            border-collapse: collapse;
        }

        .order-table th, .order-table td {
            border: 1px solid #ddd;
            padding: 4px;
            text-align: left;
        }

        .order-table th {
            background-color: #f2f2f2;
            text-align: center;
        }

        .item-table {
            width: 100%;
            border-collapse: collapse;
        }

        .item-table th, .item-table td {
            padding: 5px;
            border: 1px solid #ddd;
            text-align: center;
        }

        .btn-cancel, .btn-complete {
            background-color: #e74c3c;
            color: white;
            border: none;
            padding: 5px 10px;
            cursor: pointer;
            border-radius: 5px;
            margin-right: 5px;
        }

        .btn-complete {
            background-color: green;
        }

        .btn-disabled {
            background-color: #cccccc;
            color: #666666;
            cursor: not-allowed;
        }

        .item-row td {
            padding: 5px 0;
        }

        .action-form {
            display: inline-block;
        }
    </style>
</head>
<body>

@if(isset($user))
    @include('admin.utils.sidebar')  <!-- Including the sidebar -->
@endif

<div class="table-container">
    @include('baresta.partials.orders_table')
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    function fetchOrders() {
        $.ajax({
            url: '{{ route("baresta") }}',
            type: 'GET',
            success: function(data) {
                // Update the table-container with the new data
                $('.table-container').html(data);
            },
            error: function(error) {
                console.error("There was an error fetching the orders:", error);
            }
        });
    }

    // Fetch orders every 5 seconds
    setInterval(fetchOrders, 5000);

    // Initial fetch
    fetchOrders();
</script>

</body>
</html>
