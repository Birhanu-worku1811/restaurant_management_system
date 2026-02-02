<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Food Item</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            display: flex;
            background-color: #f5f5f5;
            background-image: url("{{ asset('images/landing_background.png') }}");
        }

        /* Header adjustments */
        .header {
            width: calc(100% - 250px); /* Reduce header width by sidebar width */
            height: 50px;
            color: white;
            display: flex;
            justify-content: flex-end;
            align-items: center;
            padding: 0 20px;
            position: fixed;
            top: 0;
            right: 0;
            z-index: 1000; /* Ensure header is on top */
        }

        .header .language-switch {
            margin-right: 20px;
        }

        .header .language-switch span {
            cursor: pointer;
            margin-left: 10px;
        }

        .header .user-info {
            display: flex;
            align-items: center;
        }

        .header .user-info img {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            margin-right: 10px;
        }

        .header .user-info span {
            font-weight: bold;
        }

        /* Sidebar adjustments */
        .sidebar {
            width: 250px;
            background-color: white;
            height: 100vh;
            padding: 20px;
            position: fixed;
            top: 50px; /* Push sidebar down to avoid covering the header */
            left: 0;
            z-index: 900; /* Ensure sidebar is below the header */
        }

        /* Main content adjustments */
        .content {
            margin-left: 270px; /* Adjust margin to accommodate the sidebar */
            padding: 20px;
            width: calc(100% - 270px); /* Ensure form container doesn't overflow */
            display: flex;
            justify-content: center;
            align-items: center;
            height: calc(100vh - 50px); /* Adjust height to account for the header */
            margin-top: 50px; /* Add margin to avoid header overlap */
        }

        .form-container {
            background-color: white;
            padding: 40px; /* Increase padding for more space inside */
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.2);
            text-align: left; /* Align text to the left */
            width: 100%;
            max-width: 1500px; /* Significantly increase max-width to make the form container bigger */
        }

        .form-container h2 {
            margin-bottom: 20px;
            font-size: 32px; /* Increase font size for the heading */
            text-align: center; /* Center the heading text */
        }

        .form-container label {
            font-size: 18px; /* Increase font size for labels */
            margin-bottom: 5px;
            display: block;
        }

        .form-container input[type="text"],
        .form-container input[type="password"],
        .form-container input[type="number"],
        .form-container select {
            width: 100%;
            padding: 15px; /* Further increase padding for inputs */
            margin-bottom: 10px; /* Increase margin between inputs */
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
            font-size: 18px; /* Increase font size in inputs */
        }

        .form-container .error {
            color: red;
            font-size: 14px;
            margin-bottom: 10px;
        }

        /* Tags container */
        .form-container #tags {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            max-height: 200px;
            overflow-y: auto;
            border: 1px solid #ccc;
            border-radius: 4px;
            padding: 10px;
            margin-bottom: 10px;
        }

        /* Tag items */
        .form-container #tags div {
            display: flex;
            align-items: center;
            padding: 5px 10px;
            background-color: #e0e0e0;
            border-radius: 20px;
        }

        .form-container #tags div input[type="checkbox"] {
            margin-right: 5px;
        }

        .form-container button[type="submit"] {
            width: 100%;
            background-color: grey;
            color: white;
            padding: 15px; /* Increase padding for the button */
            border: none;
            border-radius: 4px;
            cursor: pointer;
            margin-top: 20px; /* Increase margin above the submit button */
            font-size: 18px; /* Increase font size for the button */
        }

        .form-container button[type="submit"]:hover {
            background-color: #555;
        }

        /* Media Queries for responsiveness */
        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative; /* Change to relative to stack it above content */
                top: 0; /* Reset position */
            }

            .header {
                width: 100%; /* Make header full width */
                padding: 0 10px; /* Reduce padding */
            }

            .content {
                margin-left: 0; /* Remove margin for mobile */
                width: 100%; /* Full width */
                height: auto; /* Allow height to adjust based on content */
                margin-top: 50px; /* Keep margin for header */
            }

            .form-container {
                padding: 20px; /* Reduce padding for mobile */
            }

            .form-container h2 {
                font-size: 24px; /* Reduce font size for mobile */
            }

            .form-container label,
            .form-container input,
            .form-container button {
                font-size: 16px; /* Smaller font size for mobile */
            }
        }
    </style>
</head>
<body>

@include('admin.utils.header')
@include('admin.utils.sidebar')

<div class="content">
    <div class="form-container">
        <h2 style="color: #0d1117">Add Food Item</h2>

        <form action="{{ route('add-food') }}" method="POST">
            @csrf

            <!-- Name Field -->
            <label for="name">Name</label>
            <input type="text" id="name" name="name" placeholder="Name" value="{{ old('name') }}" required>
            @if ($errors->has('name'))
                <div class="error">{{ $errors->first('name') }}</div>
            @endif

            <!-- Code Field -->
            <label for="code">Code</label>
            <input type="text" id="code" name="code" placeholder="Code" value="{{ old('code') }}" required>
            @if ($errors->has('code'))
                <div class="error">{{ $errors->first('code') }}</div>
            @endif

            <!-- Category Selection -->
            <label for="category">Category</label>
            <select id="category" name="category" required>
                <option value="">Select Category</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" data-name="{{ $cat->name }}" {{ old('category') == $cat->id ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>
            @if ($errors->has('category'))
                <div class="error">{{ $errors->first('category') }}</div>
            @endif

            <!-- Food Type (normal = goes to kitchen, meat = goes to butcher then kitchen) - hidden when category is drink -->
            <div id="food-type-row">
                <label for="type">Food type</label>
                <select id="type" name="type">
                    <option value="normal" {{ old('type', 'normal') === 'normal' ? 'selected' : '' }}>Normal</option>
                    <option value="meat" {{ old('type') === 'meat' ? 'selected' : '' }}>Meat</option>
                </select>
                @if ($errors->has('type'))
                    <div class="error">{{ $errors->first('type') }}</div>
                @endif
            </div>

            <!-- Tags Field -->
            <label for="tags">Tags</label>
            <div id="tags">
                @foreach($tags as $tag)
                    <div>
                        <input type="checkbox" id="tag_{{ $tag->id }}" name="tags[]" value="{{ $tag->id }}" {{ in_array($tag->id, old('tags', [])) ? 'checked' : '' }}>
                        <label for="tag_{{ $tag->id }}">{{ $tag->name }}</label>
                    </div>
                @endforeach
            </div>
            @if ($errors->has('tags'))
                <div class="error">{{ $errors->first('tags') }}</div>
            @endif

            <!-- Price Field -->
            <label for="price">Price</label>
            <input type="number" id="price" name="price" placeholder="Price" value="{{ old('price') }}" required>
            @if ($errors->has('price'))
                <div class="error">{{ $errors->first('price') }}</div>
            @endif

            <button type="submit">Add Food Item</button>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var categorySelect = document.getElementById('category');
    var foodTypeRow = document.getElementById('food-type-row');
    function toggleFoodType() {
        var opt = categorySelect.options[categorySelect.selectedIndex];
        var isDrink = opt && opt.getAttribute('data-name') === 'drink';
        foodTypeRow.style.display = isDrink ? 'none' : '';
        if (isDrink) document.getElementById('type').value = 'normal';
    }
    categorySelect.addEventListener('change', toggleFoodType);
    toggleFoodType();
});
</script>

</body>
</html>
