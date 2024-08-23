@php
    use App\Models\Food;
    use Illuminate\Support\Facades\DB;

    // Extract unique tags for food and drinks separately
    $foodTags = collect();
    $drinkTags = collect();

    foreach ($foods as $food) {
        $tags = array_filter(array_map('trim', explode(',', $food->tags))); // Trim and filter empty tags
        if ($food->category->name == 'food') {
            $foodTags = $foodTags->merge($tags);
        } elseif ($food->category->name == 'drink') {
            $drinkTags = $drinkTags->merge($tags);
        }
    }

    $foodTags = $foodTags->unique();
    $drinkTags = $drinkTags->unique();
@endphp

    <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Waiter Page</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f5f5f5;
            display: flex;
            flex-direction: column;
            align-items: center;
            height: 100vh;
            overflow: hidden;
            background-image: url("{{ asset('images/landing_background.png') }}");
        }

        .wrapper {
            display: flex;
            justify-content: space-between;
            width: 100%;
            height: 70%;
            padding: 10px;
            box-sizing: border-box;
        }

        .container {
            background-color: white;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            width: 48%;
            display: flex;
            flex-direction: column;
            box-sizing: border-box;
        }

        .container h1 {
            text-align: center;
            margin-bottom: 10px;
        }

        .filters {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        .filters button, .filters input {
            background-color: #ccc;
            border: none;
            padding: 10px;
            border-radius: 5px;
            cursor: pointer;
            margin-bottom: 10px;
        }

        .filters input {
            width: 100%;
            max-width: 300px; /* Increase this value to make the input field wider */
            padding: 15px; /* Increase padding for a larger input box */
            font-size: 16px; /* Increase font size for better readability */
            border-radius: 10px; /* Optional: Adjust border-radius for a more rounded look */
        }

        /* Styles for Tag Filters */
        .tag-filter {
            cursor: pointer;
            color: white;
            background-color: #4CAF50;
            padding: 5px 10px;
            border-radius: 10px;
            margin-right: 5px;
            margin-bottom: 5px;
            font-size: 25px;
            font-weight: bold; /* Make the text bolder */
            text-align: center;
            display: inline-block;
            transition: background-color 0.3s ease;
        }

        .tag-filter:hover, .tag-filter.selected {
            background-color: #0c470f;
        }

        /* Center the waiter list buttons */
        .waiter-list {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-bottom: 20px;
        }

        .waiter-list button {
            background-color: #2196F3; /* Different color for waiters */
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }

        .waiter-list button.selected {
            background-color: #34420b;
            color: #fff;
        }

        .items-container {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            flex-grow: 1;
            overflow-y: auto;
            justify-content: space-around;
            align-items: baseline;
        }

        .item {
            background-color: #e0e0e0;
            padding: 10px;
            border-radius: 10px;
            text-align: center;
            flex-grow: 1;
            flex-basis: calc(25% - 10px); /* Adjusted to make the cards narrower */
            box-sizing: border-box;
            max-width: 200px; /* Reduced the max-width to fit text better */
        }

        .item h3 {
            margin: 0;
            font-size: 25px;
            margin-bottom: 10px;
            font-weight: bold; /* Made the food name bolder */
        }

        .item p {
            margin: 5px 0;
            font-weight: bold; /* Made the code and price bolder */
        }

        .item.selected {
            background-color: #5e80f3; /* Change this to your desired color */
        }

        .quantity {
            display: flex;
            justify-content: center;
            align-items: center;
            margin-top: 10px;
        }

        .quantity input {
            width: 60px;
            text-align: center;
            border: 1px solid #ccc;
            border-radius: 5px;
            margin: 0 10px;
            font-size: 18px;
            padding: 5px;
        }

        .quantity button {
            background-color: #ccc;
            border: none;
            padding: 10px 15px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 18px;
        }

        .add-order {
            text-align: center;
            margin-top: 20px;
        }

        .add-order button {
            background-color: #555;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }

        .recent-orders {
            background-color: white;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            width: 100%;
            /*max-width: 1200px;*/
            overflow-y: auto;
            box-sizing: border-box;
        }

        .orders-tables {
            display: flex;
            justify-content: space-between;
            width: 100%;
        }

        .table-container {
            flex: 1; /* Allow equal width for each table */
            margin: 0 10px; /* Margin between tables */
            overflow-y: auto; /* Enable scrolling if necessary */
            width: 100%;
        }

        .table-container h3 {
            text-align: center;
            margin: 10px 0;
        }

        .table-container table {
            width: 100%;
            border-collapse: collapse;
        }

        .table-container table, .table-container th, .table-container td {
            border: 1px solid #ccc;
        }

        .table-container th, .table-container td {
            padding: 10px;
            text-align: left;
        }
    </style>
</head>
<body>
@include('admin.utils.header')

<div class="wrapper">
    <!-- Food Container -->
    <div class="container">
        <h1>Foods</h1>
        <br>
        <div class="filters">
            <!-- "All" Button -->
            <span class="tag-filter" onclick="filterItemsByTag('', 'food')">All</span>
            <!-- Dynamic Food Tags -->
            @foreach($foodTags as $tag)
                <span class="tag-filter" onclick="filterItemsByTag('{{ $tag }}', 'food')">{{ $tag }}</span>
            @endforeach
            <input type="text" placeholder="Search here" oninput="searchItems(this.value, 'food')">
        </div>
        <div class="waiter-list">
            @foreach($waiters as $waiter)
                <button onclick="selectWaiter('{{ $waiter->id }}', this, 'food')">{{ $waiter->username }}</button>
            @endforeach
        </div>
        <div class="items-container" id="food-items-container">
            @foreach($foods as $food)
                @if($food->category->name == 'food')
                    <div class="item" data-food-id="{{ $food->id }}" data-tags="{{ $food->tags }}" data-name="{{ $food->name }}" data-code="{{ $food->code }}">
                        <h3>{{ $food->name }}</h3>
                        <p>Price: {{ $food->price }}</p>
                        <p>Code: {{$food->code}}</p>
                        <div class="quantity">
                            <button onclick="decrement(this)">-</button>
                            <input type="number" value="0" min="0">
                            <button onclick="increment(this)">+</button>
                        </div>
                    </div>
                @endif
            @endforeach
        </div>
        <div class="add-order">
            <form id="food-order-form" action="/add-orders" method="POST">
                @csrf
                <input type="hidden" name="waiter_id" id="selected-waiter-food" required>
                <input type="hidden" name="orders" id="food-orders-input">
                <button type="button" onclick="addOrder('food')">ADD ORDER</button>
            </form>
        </div>
    </div>

    <!-- Drinks Container -->
    <div class="container">
        <h1>Drinks</h1>
        <br>
        <div class="filters">
            <!-- "All" Button -->
            <span class="tag-filter" onclick="filterItemsByTag('', 'drink')">All</span>
            <!-- Dynamic Drink Tags -->
            @foreach($drinkTags as $tag)
                <span class="tag-filter" onclick="filterItemsByTag('{{ $tag }}', 'drink')">{{ $tag }}</span>
            @endforeach
            <input type="text" placeholder="Search here" oninput="searchItems(this.value, 'drink')">
        </div>
        <div class="waiter-list">
            @foreach($waiters as $waiter)
                <button onclick="selectWaiter('{{ $waiter->id }}', this, 'drink')">{{ $waiter->username }}</button>
            @endforeach
        </div>
        <div class="items-container" id="drink-items-container">
            @foreach($foods as $food)
                @if($food->category->name == 'drink')
                    <div class="item" data-food-id="{{ $food->id }}" data-tags="{{ $food->tags }}" data-name="{{ $food->name }}" data-code="{{ $food->code }}">
                        <h3>{{ $food->name }}</h3>
                        <p>Price: {{ $food->price }}</p>
                        <p>Code: {{$food->code}}</p>
                        <div class="quantity">
                            <button onclick="decrement(this)">-</button>
                            <input type="number" value="0" min="0">
                            <button onclick="increment(this)">+</button>
                        </div>
                    </div>
                @endif
            @endforeach
        </div>
        <div class="add-order">
            <form id="drink-order-form" action="/add-orders" method="POST">
                @csrf
                <input type="hidden" name="waiter_id" id="selected-waiter-drink" required>
                <input type="hidden" name="orders" id="drink-orders-input">
                <button type="button" onclick="addOrder('drink')">ADD ORDER</button>
            </form>
        </div>
    </div>
</div>

<div class="recent-orders">
    <div class="orders-tables">
        <div class="table-container">
            <h3>Recent Orders</h3>
            <table>
                <thead>
                <tr>
                    <th>REF</th>
                    <th>Time</th>
                    <th>Waiter</th>
                    <th>Details</th>
                </tr>
                </thead>
                <tbody>
                @foreach($recentOrders as $order)
                    @php
                        $waiter = DB::table('employees')->where('role', 'waiter')->where('id', $order->waiter_id)->first();
                        $order_details = DB::table('order_details')->where('order_id', $order->id)->get();
                        $allPending = $order_details->every(function ($detail) {
                            return $detail->status == 'pending';
                        });
                    @endphp

                    @if($allPending)
                        <tr>
                            <td>{{ $order->id }}</td>
                            <td>{{ $order->created_at->diffForHumans() }}</td>
                            <td>{{ $waiter->username }}</td>
                            <td>
                                @foreach($order_details as $item)
                                    @php
                                        $food = Food::find($item->food_id);
                                        echo $item->quantity, ' ', $food->name, '<br>';
                                    @endphp
                                @endforeach
                            </td>
                        </tr>
                    @endif
                @endforeach
                </tbody>
            </table>
        </div>

        <div class="table-container">
            <h3>Completed Orders</h3>
            <table>
                <thead>
                <tr>
                    <th>REF</th>
                    <th>Time</th>
                    <th>Waiter</th>
                    <th>Details</th>
                </tr>
                </thead>
                <tbody>
                @foreach($completedOrders as $order)
                    @php
                        $waiter = DB::table('employees')->where('role', 'waiter')->where('id', $order->waiter_id)->first();
                        $order_details = DB::table('order_details')->where('order_id', $order->id)->get();
                    @endphp

                    <tr>
                        <td>{{ $order->id }}</td>
                        <td>{{ $order->created_at->diffForHumans() }}</td>
                        <td>{{ $waiter->username }}</td>
                        <td>
                            @foreach($order_details as $item)
                                @php
                                    $food = Food::find($item->food_id);
                                    echo $item->quantity, ' ', $food->name, '<br>';
                                @endphp
                            @endforeach
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>

        <div class="table-container">
            <h3>Cancelled Orders</h3>
            <table>
                <thead>
                <tr>
                    <th>REF</th>
                    <th>Time</th>
                    <th>Waiter</th>
                    <th>Details</th>
                </tr>
                </thead>
                <tbody>
                @foreach($cancelledOrders as $order)
                    @php
                        $waiter = DB::table('employees')->where('role', 'waiter')->where('id', $order->waiter_id)->first();
                        $order_details = DB::table('order_details')->where('order_id', $order->id)->get();
                    @endphp

                    <tr>
                        <td>{{ $order->id }}</td>
                        <td>{{ $order->created_at->diffForHumans() }}</td>
                        <td>{{ $waiter->username }}</td>
                        <td>
                            @foreach($order_details as $item)
                                @php
                                    $food = Food::find($item->food_id);
                                    echo $item->quantity, ' ', $food->name, '<br>';
                                @endphp
                            @endforeach
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>


<script>
    let selectedWaiterFoodId = null;
    let selectedWaiterDrinkId = null;

    function filterItemsByTag(tag, category) {
        const itemsContainer = category === 'food' ? document.getElementById('food-items-container') : document.getElementById('drink-items-container');
        const items = itemsContainer.getElementsByClassName('item');

        for (let item of items) {
            const itemTags = item.getAttribute('data-tags').split(',').map(t => t.trim());
            if (tag === '' || itemTags.includes(tag)) {
                item.style.display = '';
            } else {
                item.style.display = 'none';
            }
        }

        const tagFilters = itemsContainer.parentNode.getElementsByClassName('tag-filter');
        for (let tagFilter of tagFilters) {
            tagFilter.classList.remove('selected');
        }

        if (tag !== '') {
            const selectedTagFilter = Array.from(tagFilters).find(tagFilter => tagFilter.innerText === tag);
            if (selectedTagFilter) {
                selectedTagFilter.classList.add('selected');
            }
        } else {
            const allTagFilter = Array.from(tagFilters).find(tagFilter => tagFilter.innerText === 'All');
            if (allTagFilter) {
                allTagFilter.classList.add('selected');
            }
        }
    }

    function searchItems(query, category) {
        const itemsContainer = category === 'food' ? document.getElementById('food-items-container') : document.getElementById('drink-items-container');
        const items = itemsContainer.getElementsByClassName('item');
        const lowerCaseQuery = query.toLowerCase();

        for (let item of items) {
            const itemName = item.getAttribute('data-name').toLowerCase();
            const itemCode = item.getAttribute('data-code').toLowerCase();

            if (itemName.includes(lowerCaseQuery) || itemCode.includes(lowerCaseQuery)) {
                item.style.display = '';
            } else {
                item.style.display = 'none';
            }
        }
    }

    function selectWaiter(waiterId, button, category) {
        if (category === 'food') {
            selectedWaiterFoodId = waiterId;
            document.getElementById('selected-waiter-food').value = waiterId;
        } else {
            selectedWaiterDrinkId = waiterId;
            document.getElementById('selected-waiter-drink').value = waiterId;
        }

        const waiterList = button.parentNode.getElementsByTagName('button');
        for (let btn of waiterList) {
            btn.classList.remove('selected');
        }
        button.classList.add('selected');
    }

    function increment(button) {
        const input = button.previousElementSibling;
        input.value = parseInt(input.value) + 1;

        // Change the background color of the item when quantity becomes 1
        if (parseInt(input.value) === 1) {
            button.closest('.item').classList.add('selected');
        }
    }

    function decrement(button) {
        const input = button.nextElementSibling;
        if (parseInt(input.value) > 0) {
            input.value = parseInt(input.value) - 1;

            // Remove the background color if quantity is 0
            if (parseInt(input.value) === 0) {
                button.closest('.item').classList.remove('selected');
            }
        }
    }

    function addOrder(category) {
        const itemsContainer = category === 'food' ? document.getElementById('food-items-container') : document.getElementById('drink-items-container');
        const items = itemsContainer.getElementsByClassName('item');
        const orders = [];

        for (let item of items) {
            const quantity = parseInt(item.getElementsByTagName('input')[0].value);
            const price = parseFloat(item.querySelector('p:nth-of-type(1)').textContent.replace('Price: ', ''));
            if (quantity > 0) {
                orders.push({
                    food_id: item.getAttribute('data-food-id'),
                    quantity: quantity,
                    price: price  // Add the price to the order object
                });
            }
        }

        const ordersInput = category === 'food' ? document.getElementById('food-orders-input') : document.getElementById('drink-orders-input');
        ordersInput.value = JSON.stringify(orders);

        if (category === 'food') {
            if (selectedWaiterFoodId) {
                document.getElementById('food-order-form').submit();
            } else {
                alert('Please select a waiter for food orders.');
            }
        } else {
            if (selectedWaiterDrinkId) {
                document.getElementById('drink-order-form').submit();
            } else {
                alert('Please select a waiter for drink orders.');
            }
        }
    }
</script>

</body>
</html>
