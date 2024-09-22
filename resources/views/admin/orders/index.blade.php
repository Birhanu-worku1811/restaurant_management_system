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
    <title>Admin Orders</title>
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
            font-size: 16px; /* Increased base font size */
        }

        .table-container {
            width: calc(100% - 270px); /* Adjust width to accommodate the sidebar */
            height: 90vh;
            overflow-y: auto;
            padding: 20px;
            background-color: white;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
            margin-left: 270px; /* Add margin to avoid overlap with sidebar */
            font-size: 18px; /* Increased font size inside the table container */
        }

        .order-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 18px; /* Increased font size for the order table */
        }

        .order-table th, .order-table td {
            border: 1px solid #ddd;
            padding: 8px; /* Increased padding for better readability */
            text-align: left;
            font-size: 18px; /* Increased font size for table cells */
        }

        .order-table th {
            background-color: #f2f2f2;
            text-align: center;
            font-size: 20px; /* Increased font size for table headers */
        }

        .item-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 18px; /* Increased font size for the item table */
        }

        .item-table th, .item-table td {
            padding: 8px; /* Increased padding for better readability */
            border: 1px solid #ddd;
            text-align: center;
            font-size: 18px; /* Increased font size for table cells */
        }

        .btn-cancel, .btn-complete {
            background-color: #e74c3c;
            color: white;
            border: none;
            padding: 10px 15px; /* Increased padding for buttons */
            cursor: pointer;
            border-radius: 5px;
            margin-right: 5px;
            font-size: 16px; /* Increased font size for buttons */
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
            padding: 8px 0; /* Increased padding for item rows */
            font-size: 25px; /* Increased font size for item rows */
        }

        .action-form {
            display: inline-block;
            font-size: 18px; /* Increased font size for action forms */
        }

        /* Media Queries for Responsive Design */
        @media (max-width: 768px) {
            .table-container {
                padding: 10px;
                font-size: 16px; /* Adjust font size for smaller screens */
                margin-left: 0; /* Remove left margin on smaller screens */
                width: 100%; /* Adjust width for smaller screens */
            }

            .order-table, .item-table {
                font-size: 16px; /* Adjust font size for smaller screens */
            }

            .order-table th, .order-table td, .item-table th, .item-table td {
                font-size: 16px; /* Adjust font size for smaller screens */
                padding: 6px; /* Adjust padding for smaller screens */
            }

            .btn-cancel, .btn-complete {
                padding: 8px 12px; /* Adjust padding for smaller screens */
                font-size: 14px; /* Adjust font size for smaller screens */
            }

            .item-row td {
                font-size: 20px; /* Adjust font size for smaller screens */
            }

            .action-form {
                font-size: 16px; /* Adjust font size for smaller screens */
            }
        }
    </style>
</head>
<body>

@include('admin.utils.sidebar')

<div class="table-container">
    @include('admin.orders.partials.orders_table')
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    function fetchOrders() {
        $.ajax({
            url: '{{ route("view-orders", true) }}',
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
