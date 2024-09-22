@php
    use App\Models\Food;
    use Illuminate\Support\Facades\DB;

    // Extract unique tags for food and drinks separately
    $foodTags = collect();
    $drinkTags = collect();

    foreach ($foods as $food) {
        $tags = $food->tags->pluck('name'); // Assuming tags are a relationship and we can pluck their names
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
        /* CSS styles remain the same */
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
            padding: 4px;
            box-sizing: border-box;
        }

        .container {
            background-color: white;
            padding: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            width: 49.5%;
            display: flex;
            flex-direction: column;
            box-sizing: border-box;
        }

        .container h1 {
            text-align: center;
            margin-bottom: 0px;
            font-size: 20px;
        }

        .filters {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
        }

        .filters button, .filters input {
            background-color: #ccc;
            border: none;
            cursor: pointer;
            margin-bottom: 10px;
        }

        .filters input {
            width: 100%;
            max-width: 300px;
            font-size: 16px;
            border-radius: 10px;
        }

        .tag-filter {
            cursor: pointer;
            color: white;
            background-color: #4CAF50;
            padding: 5px 10px;
            border-radius: 5px;
            margin-bottom: 5px;
            text-align: center;
            display: inline-block;
            transition: background-color 0.3s ease;
        }

        .tag-filter:hover, .tag-filter.selected {
            background-color: #0c470f;
        }

        .items-container {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            flex-grow: 1;
            overflow-y: auto;
            justify-content: space-around;
            align-items: baseline;
        }

        .item {
            background-color: #e0e0e0;
            border-radius: 10px;
            text-align: center;
            flex-grow: 1;
            box-sizing: border-box;
            max-width: 130px;
        }

        .item h3 {
            margin: 0;
            font-weight: bold;
        }

        .item p {
            margin: 5px 0;
            font-weight: bold;
        }

        .item.selected {
            background-color: #5e80f3;
        }

        .quantity {
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .quantity input {
            width: 40px;
            text-align: center;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 18px;
            padding: 5px;
        }

        .quantity button {
            background-color: #ccc;
            border: none;
            padding: 10px 15px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 20px;
        }

        .add-order {
            text-align: center;
            margin-top: 20px;
        }

        .add-order button {
            background-color: red; /* Initially red */
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }

        .add-order button.disabled {
            background-color: grey; /* Grey after being clicked */
            cursor: not-allowed; /* Indicate that it's disabled */
        }

        .table-container {
            flex: 1;
            margin: 0 10px;
            overflow-y: auto;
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

        /* Update the close button style */
        .close-btn {
            background: none;
            border: none;
            font-size: 24px;
            font-weight: bold;
            cursor: pointer;
            position: absolute;
            top: 10px;
            right: 10px;
            color: red;
        }

        /* Advanced Modal Styles */
        .modal {
            position: fixed;
            top: 240px; /* Moves the modal down from the top */
            bottom: 50px; /* Moves the modal up from the bottom */
            width: 450px; /* Adjust the modal width */
            height: 350px; /* Adjust the height to fit content */
            background-color: #f9f9f9; /* Light background color */
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2); /* Stronger shadow */
            border-radius: 8px; /* Rounded corners */
            padding: 20px; /* Add padding inside the modal */
            overflow-y: auto;
            display: none;
        }

        /* Adjust modal positioning from screen edges */
        .modal.right {
            right: 0px; /* Move right modal away from the edge */
        }

        .modal.left {
            left: 0px; /* Move left modal away from the edge */
        }

        .modal h2 {
            text-align: center;
            font-size: 24px;
            margin-bottom: 20px;
            color: #333;
        }

        .modal ul {
            list-style: none;
            padding: 0;
        }

        .modal ul li {
            margin-bottom: 10px;
            padding: 10px;
            background-color: #fff;
            border: 1px solid #ddd;
            border-radius: 5px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .modal ul li span {
            font-weight: bold;
            color: #555;
        }

        .modal ul li button {
            background-color: #ff4d4d;
            border: none;
            color: white;
            padding: 5px 10px;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .modal ul li button:hover {
            background-color: #ff1a1a;
        }

        /* Add media queries for responsive design */
        @media (max-width: 768px) {
            .modal {
                width: 100%; /* Full width for mobile view */
                height: auto; /* Allow height to adjust based on content */
                top: auto; /* Remove top position */
                bottom: 0; /* Position at the bottom */
                left: 0; /* Align to the left */
                right: 0; /* Align to the right */
                padding: 10px; /* Adjust padding for mobile view */
                border-radius: 10px 10px 0 0; /* Rounded top corners */
            }

            .modal h2 {
                font-size: 20px; /* Adjust font size for mobile view */
            }

            .modal ul {
                max-height: 100px; /* Adjust this height as needed */
                overflow-y: auto;
            }

            .modal ul li {
                padding: 5px; /* Adjust padding for mobile view */
            }

            .modal ul li button {
                padding: 5px; /* Adjust button padding for mobile view */
            }

            .container {
                background-color: white;
                padding: 5px;
                box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
                width: 49.5%;
                height: 80%;
                display: flex;
                flex-direction: column;
                box-sizing: border-box;
            }

            .table-container{
                margin-top: -90px;
            }
        }

        /* Update the close button style */
        .close-btn {
            background: none;
            border: none;
            font-size: 24px;
            font-weight: bold;
            cursor: pointer;
            position: absolute;
            top: 10px;
            right: 10px;
            color: red;
        }
    </style>
</head>
<body>
<div class="wrapper">
    <!-- Food Container -->
    <div class="container">
        <div style="display: flex; align-items: center; justify-content: space-between;">
            <a href="{{route('waiter')}}"
               style="text-decoration: none; font-size: 40px; margin-right: 15px; display: flex; align-items: center; background-color: green; color: white">
                &#8592; <!-- This is the back arrow icon -->
            </a>
            <h1 style="flex: 1; text-align: left; color: green; font-size: 25px;">{{$waiter->username}}</h1>
            <h1 style="flex: 1; text-align: center;">Foods</h1>
            <div style="flex: 1;"></div>
        </div>
        <br>
        <div class="filters">
            <!-- "All" Button -->
            <span class="tag-filter" onclick="filterItemsByTag('', 'food')">All</span>
            <!-- Dynamic Food Tags -->
            @foreach($foodTags as $tag)
                <span class="tag-filter" onclick="filterItemsByTag('{{ $tag }}', 'food')">{{ $tag }}</span>
            @endforeach
            <input type="text" placeholder="Search here" oninput="searchItems(this.value, 'food')"
                   onclick="clearSearch(this)">
        </div>
        <div class="items-container" id="food-items-container">
            @foreach($foods as $food)
                @if($food->category->name == 'food')
                    <div class="item" data-food-id="{{ $food->id }}"
                         data-tags="{{ $food->tags->pluck('name')->implode(', ') }}" data-name="{{ $food->name }}"
                         data-code="{{ $food->code }}">
                        <h3>{{ $food->name }}</h3>
                        <p>Price: {{ $food->price }}</p>
                        <p>Code: {{$food->code}}</p>
                        <div class="quantity">
                            <button onclick="decrement(this, 'food')">-</button>
                            <input type="number" value="0" min="0">
                            <button onclick="increment(this, 'food')">+</button>
                        </div>
                    </div>
                @endif
            @endforeach
        </div>
        <div class="add-order">
            <form id="food-order-form" action="/add-orders" method="POST">
                @csrf
                <input type="hidden" name="waiter_id" value="{{ $waiter->id }}" required>
                <!-- Auto-fill the waiter's ID -->
                <input type="hidden" name="orders" id="food-orders-input">
                <button type="button" onclick="addOrder('food')">ADD ORDER</button>
            </form>
        </div>
    </div>

    <!-- Drinks Container -->
    <div class="container">
        <div style="display: flex; align-items: center; justify-content: space-between;">
            <a href="{{route('waiter')}}"
               style="text-decoration: none; font-size: 40px; margin-right: 15px; display: flex; align-items: center; background-color: green; color: white">
                &#8592; <!-- This is the back arrow icon -->
            </a>
            <h1 style="flex: 1; text-align: left; color: green; font-size: 25px;">{{$waiter->username}}</h1>
            <div style="flex: 1;"></div>
        </div>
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
        <div class="items-container" id="drink-items-container">
            @foreach($foods as $food)
                @if($food->category->name == 'drink')
                    <div class="item" data-food-id="{{ $food->id }}"
                         data-tags="{{ $food->tags->pluck('name')->implode(', ') }}" data-name="{{ $food->name }}"
                         data-code="{{ $food->code }}">
                        <h3>{{ $food->name }}</h3>
                        <p>Price: {{ $food->price }}</p>
                        <p>Code: {{$food->code}}</p>
                        <div class="quantity">
                            <button onclick="decrement(this, 'drink')">-</button>
                            <input type="number" value="0" min="0">
                            <button onclick="increment(this, 'drink')">+</button>
                        </div>
                    </div>
                @endif
            @endforeach
        </div>
        <div class="add-order">
            <form id="drink-order-form" action="/add-orders" method="POST">
                @csrf
                <input type="hidden" name="waiter_id" value="{{ $waiter->id }}" required>
                <!-- Auto-fill the waiter's ID -->
                <input type="hidden" name="orders" id="drink-orders-input">
                <button type="button" onclick="addOrder('drink')">ADD ORDER</button>
            </form>
        </div>
    </div>
</div>

<!-- Modal for Food Selection -->
<div class="modal right" id="food-modal">
    <h2>Selected Foods</h2>
    <button onclick="closeModal('food')" class="close-btn">&times;</button>
    <ul id="food-modal-content"></ul>
</div>

<!-- Modal for Drink Selection -->
<div class="modal left" id="drink-modal">
    <h2>Selected Drinks</h2>
    <button onclick="closeModal('drink')" class="close-btn">&times;</button>
    <ul id="drink-modal-content"></ul>
</div>

<div class="table-container" style="background-color: white">
    <h3>Recent Orders</h3>
    <table>
        <thead>
        <tr>
            <th>REF</th>
            <th>Time</th>
            <th>Details</th>
            <th>Total Price(ETB)</th> <!-- New column header -->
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
                $totalPrice = $order_details->sum(function ($detail) {
                    $food = Food::find($detail->food_id);
                    return $detail->quantity * $food->price;
                });
            @endphp

            @if($allPending)
                <tr>
                    <td>{{ $order->id }}</td>
                    <td>{{ $order->created_at->diffForHumans() }}</td>
                    <td>
                        @foreach($order_details as $item)
                            @php
                                $food = Food::find($item->food_id);
                                echo $item->quantity, ' ', $food->name, ', ';
                            @endphp
                        @endforeach
                    </td>
                    <td>{{ $totalPrice }}</td> <!-- New column value -->
                </tr>
            @endif
        @endforeach
        </tbody>
    </table>
</div>

<script>
    function clearSearch(input) {
        input.value = ''; // Clear the search input
        const category = input.getAttribute('oninput').includes('food') ? 'food' : 'drink'; // Determine category (food/drink)
        filterItemsByTag('', category); // Restore the filter to show all items
    }

    // Increment and Decrement Functions
    function increment(button, category) {
        const input = button.previousElementSibling;
        input.value = parseInt(input.value) + 1;
        updateModal(category);
    }

    function decrement(button, category) {
        const input = button.nextElementSibling;
        if (input.value > 0) {
            input.value = parseInt(input.value) - 1;
            updateModal(category);
        }
    }

    // Function to update modal content
    function updateModal(category) {
        const itemsContainer = category === 'food' ? document.getElementById('food-items-container') : document.getElementById('drink-items-container');
        const items = itemsContainer.getElementsByClassName('item');
        const modal = category === 'food' ? document.getElementById('food-modal') : document.getElementById('drink-modal');
        const modalContent = category === 'food' ? document.getElementById('food-modal-content') : document.getElementById('drink-modal-content');

        modalContent.innerHTML = '';
        let hasItems = false;

        for (let item of items) {
            const quantity = parseInt(item.getElementsByTagName('input')[0].value);
            if (quantity > 0) {
                const name = item.getAttribute('data-name');
                const listItem = document.createElement('li');
                listItem.textContent = `${name}: ${quantity}`;
                modalContent.appendChild(listItem);
                hasItems = true;
            }
        }

        if (hasItems) {
            modal.style.display = 'block';
        } else {
            modal.style.display = 'none';
        }
    }

    // Function to close modal
    function closeModal(category) {
        const modal = category === 'food' ? document.getElementById('food-modal') : document.getElementById('drink-modal');
        modal.style.display = 'none';
    }

    // Function to handle adding orders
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
                    price: price // Include the price in the order data
                });
            }
        }

        const ordersInput = category === 'food' ? document.getElementById('food-orders-input') : document.getElementById('drink-orders-input');
        ordersInput.value = JSON.stringify(orders);

        if (orders.length > 0) {
            const addButton = category === 'food' ? document.querySelector('#food-order-form button') : document.querySelector('#drink-order-form button');
            addButton.classList.add('disabled'); // Add disabled class to change color
            addButton.disabled = true; // Disable the button

            if (category === 'food') {
                document.getElementById('food-order-form').submit();
            } else {
                document.getElementById('drink-order-form').submit();
            }
        } else {
            alert('Please add at least one item to the order.');
        }
    }

    // Filter Items by Tag
    function filterItemsByTag(tag, category) {
        const itemsContainer = category === 'food' ? document.getElementById('food-items-container') : document.getElementById('drink-items-container');
        const items = itemsContainer.getElementsByClassName('item');

        for (let item of items) {
            const itemTags = item.getAttribute('data-tags').split(',').map(t => t.trim());
            if (tag === '' || itemTags.includes(tag)) {
                item.style.display = 'block';
            } else {
                item.style.display = 'none';
            }
        }
    }

    // Search Items by Name or Code
    function searchItems(query, category) {
        const itemsContainer = category === 'food' ? document.getElementById('food-items-container') : document.getElementById('drink-items-container');
        const items = itemsContainer.getElementsByClassName('item');
        query = query.toLowerCase();

        for (let item of items) {
            const name = item.getAttribute('data-name').toLowerCase();
            const code = item.getAttribute('data-code').toLowerCase();
            if (name.includes(query) || code.includes(query)) {
                item.style.display = 'block';
            } else {
                item.style.display = 'none';
            }
        }
    }

    // Function to update modal content
    function updateModal(category) {
        const itemsContainer = category === 'food' ? document.getElementById('food-items-container') : document.getElementById('drink-items-container');
        const items = itemsContainer.getElementsByClassName('item');
        const modal = category === 'food' ? document.getElementById('food-modal') : document.getElementById('drink-modal');
        const modalContent = category === 'food' ? document.getElementById('food-modal-content') : document.getElementById('drink-modal-content');

        modalContent.innerHTML = '';
        let hasItems = false;

        for (let item of items) {
            const quantity = parseInt(item.getElementsByTagName('input')[0].value);
            if (quantity > 0) {
                const name = item.getAttribute('data-name');
                const listItem = document.createElement('li');
                listItem.innerHTML = `<span>${name}: ${quantity}</span> <button onclick="removeItem('${name}', '${category}')">Remove</button>`;
                modalContent.appendChild(listItem);
                hasItems = true;
            }
        }

        if (hasItems) {
            modal.style.display = 'block';
        } else {
            modal.style.display = 'none';
        }
    }

    // Function to remove item from modal
    function removeItem(name, category) {
        const itemsContainer = category === 'food' ? document.getElementById('food-items-container') : document.getElementById('drink-items-container');
        const items = itemsContainer.getElementsByClassName('item');

        for (let item of items) {
            if (item.getAttribute('data-name') === name) {
                item.getElementsByTagName('input')[0].value = 0;
                break;
            }
        }

        updateModal(category);
    }
</script>

</body>
</html>
