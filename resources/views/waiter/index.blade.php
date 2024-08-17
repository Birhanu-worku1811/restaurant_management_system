<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Waiter Page</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-image: url("{{asset('images/landing_background.png')}}");
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .wrapper {
            display: flex;
            gap: 20px;
        }

        .container {
            background-color: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            width: 800px;
            max-width: 100%;
        }

        .grid-container {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 20px;
        }

        .item {
            text-align: center;
            background-color: #e0e0e0;
            padding: 10px;
            border-radius: 10px;
        }

        .item img {
            width: 100%;
            height: auto;
            border-radius: 5px;
        }

        .item h3 {
            margin: 10px 0;
            font-size: 18px;
        }

        .item p {
            margin: 10px 0;
            font-size: 14px;
        }

        .quantity {
            display: flex;
            justify-content: center;
            align-items: center;
            margin-top: 10px;
        }

        .quantity input {
            width: 50px;
            text-align: center;
            border: 1px solid #ccc;
            border-radius: 5px;
            margin: 0 10px;
        }

        .quantity button {
            background-color: #ccc;
            border: none;
            padding: 5px 10px;
            border-radius: 5px;
            cursor: pointer;
        }

        .add-order {
            text-align: center;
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
    </style>
</head>
<body>

<div class="wrapper">
    <!-- Food Container -->
    <div class="container">
        <h1 style="text-align: center">Foods</h1>
        <div class="grid-container">
            @foreach($foods as $food)
                @if($food->category->name == 'food')
                    <div class="item">
                        <h3>Shiro</h3>
                        <img src="{{$food->photo}}" alt="Shiro">
                        <p>Price: {{$food->price}}</p>
                        <div class="quantity">
                            <button>-</button>
                            <input type="number" value="0">
                            <button>+</button>
                        </div>
                    </div>
                @endif
            @endforeach
        </div>
        <div class="add-order">
            <button>ADD FOOD ORDER</button>
        </div>
    </div>

    <!-- Drinks Container -->
    <div class="container">
        <h1 style="text-align: center">Drinks</h1>
        <div class="grid-container">
            @foreach($foods as $food)
                @if($food->category->name == 'drink')
                    <div class="item">
                        <img src="{{$food->photo}}" alt="Coke">
                        <h3>{{$food->name}}</h3>
                        <p>Price: {{$food->price}}</p>
                        <div class="quantity">
                            <button>-</button>
                            <input type="number" value="0">
                            <button>+</button>
                        </div>
                    </div>
                @endif
            @endforeach
        </div>
        <div class="add-order">
            <button>ADD DRINK ORDER</button>
        </div>
    </div>
</div>

</body>
</html>
