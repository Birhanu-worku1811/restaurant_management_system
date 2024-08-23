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
    <title>Kitchen Orders</title>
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
            width: 90%;
            height: 90vh;
            overflow-y: auto;
            padding: 20px;
            background-color: white;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
            margin-left: 250px; /* Adjust this to match your sidebar width */
        }

        .order-table {
            width: 100%;
            border-collapse: collapse;
        }

        .order-table th, .order-table td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
            font-size: 25px;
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
            font-size: 25px;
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
            font-size: 30px;
        }

        .action-form {
            display: inline;
        }
    </style>
</head>
<body>

@if(isset($user))
    @include('admin.utils.sidebar')  <!-- Including the sidebar -->
@endif

<div class="table-container">
    <table class="order-table">
        <thead>
        <tr>
            <th>REF</th>
            <th>Items</th>
            <th>Actions</th>
            <th>Waiter</th>
            <th>Time</th>
        </tr>
        </thead>
        <tbody>
        @foreach($recentOrders as $order)
            @php
                $pendingItems = DB::table('order_details')
                                  ->join('foods', 'order_details.food_id', '=', 'foods.id')
                                  ->join('categories', 'foods.category_id', '=', 'categories.id')
                                  ->where('order_details.order_id', $order->id)
                                  ->where('order_details.status', 'pending')
                                  ->where('categories.name', 'food')
                                  ->select('order_details.*')
                                  ->get();

                // Check if the buttons should be disabled
                $disableButtons = isset($user);
            @endphp
            @if($pendingItems->isNotEmpty())
                <tr>
                    <td>{{ $order->id }}</td>
                    @php
                        $waiter = DB::table('employees')->where('role', 'waiter')->where('id', $order->waiter_id)->first();
                    @endphp
                    <td>
                        <table class="item-table">
                            <tr class="item-row">
                                <th>Item</th>
                                <th>Count</th>
                                <th>Actions</th>
                            </tr>
                            @foreach($pendingItems as $item)
                                @php
                                    $food = Food::find($item->food_id);
                                @endphp
                                <tr class="item-row">
                                    <td>{{ $food->name }}</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td>
                                        <form class="action-form" action="{{ route('update-order') }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="order_id" value="{{ $order->id }}">
                                            <input type="hidden" name="item_id" value="{{ $item->id }}">
                                            <input type="hidden" name="action" value="cancel">
                                            <button type="submit" class="btn-cancel {{ $disableButtons ? 'btn-disabled' : '' }}" {{ $disableButtons ? 'disabled' : '' }}>Cancel</button>
                                        </form>
                                        <form class="action-form" action="{{ route('update-order') }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="order_id" value="{{ $order->id }}">
                                            <input type="hidden" name="item_id" value="{{ $item->id }}">
                                            <input type="hidden" name="action" value="complete">
                                            <button type="submit" class="btn-complete {{ $disableButtons ? 'btn-disabled' : '' }}" {{ $disableButtons ? 'disabled' : '' }}>Completed</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </table>
                    </td>
                    <td>
                        <form class="action-form" action="{{ route('update-order') }}" method="POST">
                            @csrf
                            <input type="hidden" name="order_id" value="{{ $order->id }}">
                            <input type="hidden" name="item_id" value="">
                            <input type="hidden" name="action" value="cancel">
                            <button type="submit" class="btn-cancel {{ $disableButtons ? 'btn-disabled' : '' }}" {{ $disableButtons ? 'disabled' : '' }}>Cancel</button>
                        </form>
                        <br><br>
                        <form class="action-form" action="{{ route('update-order') }}" method="POST">
                            @csrf
                            <input type="hidden" name="order_id" value="{{ $order->id }}">
                            <input type="hidden" name="item_id" value="">
                            <input type="hidden" name="action" value="complete">
                            <button type="submit" class="btn-complete {{ $disableButtons ? 'btn-disabled' : '' }}" {{ $disableButtons ? 'disabled' : '' }}>Completed</button>
                        </form>
                    </td>
                    <td>{{ $waiter->username }}</td>
                    <td>{{ $order->created_at->diffForHumans() }}</td>
                </tr>
            @endif
        @endforeach
        </tbody>
    </table>
</div>

</body>
</html>
