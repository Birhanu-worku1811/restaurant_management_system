<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Food</title>
    <style>
        /* General styles */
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
            padding: 40px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            text-align: center;
            width: 100%;
            max-width: 1500px; /* Set a max-width for the form */
        }

        .form-container h2 {
            margin-bottom: 20px;
            font-size: 24px;
        }

        .form-container label {
            display: block;
            text-align: left;
            margin-bottom: 5px;
            font-weight: bold;
        }

        .form-container input[type="text"],
        .form-container input[type="password"],
        .form-container input[type="number"],
        .form-container select {
            width: 100%;
            padding: 10px;
            margin-bottom: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }

        /* Enhanced checkbox styling */
        .form-container .tags-container {
            display: flex;
            flex-wrap: wrap;
            gap: 10px; /* Add spacing between checkboxes */
            justify-content: flex-start; /* Align checkboxes to the left */
            margin-bottom: 20px;
        }

        .form-container .tags-container div {
            display: flex;
            align-items: center;
            background-color: #f0f0f0;
            padding: 5px 10px;
            border-radius: 4px;
        }

        .form-container .tags-container input[type="checkbox"] {
            margin-right: 8px; /* Space between checkbox and label */
        }

        .form-container .tags-container label {
            margin: 0;
            font-size: 14px; /* Font size for checkbox labels */
        }

        .form-container .error {
            color: red;
            font-size: 12px;
            margin-bottom: 10px;
            text-align: left;
        }

        .form-container button[type="submit"] {
            width: 100%;
            background-color: grey;
            color: white;
            padding: 10px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            margin-top: 10px;
        }

        .form-container button[type="submit"]:hover {
            background-color: #555;
        }

        /* Responsive styles */
        @media (max-width: 768px) {
            .header {
                width: 100%;
                justify-content: space-between;
                padding: 0 10px;
            }

            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
                top: 0;
                left: 0;
                z-index: 900;
            }

            .content {
                margin-left: 0;
                width: 100%;
                padding: 10px;
                margin-top: 0;
            }

            .form-container {
                padding: 20px;
                width: 100%;
            }
        }
    </style>
</head>
<body>

@include('admin.utils.header')
@include('admin.utils.sidebar')

<div class="content">
    <div class="form-container">
        <h2 style="color: #0d1117">Edit Food</h2>

        <form action="{{ route('update-food', $food->id) }}" method="POST">
            @csrf

            <label for="name">Name</label>
            <input type="text" id="name" name="name" placeholder="Name" value="{{ $food->name }}" required>
            @if ($errors->has('name'))
                <div class="error">{{ $errors->first('name') }}</div>
            @endif

            <label for="code">Code</label>
            <input type="text" id="code" name="code" placeholder="Code" value="{{ $food->code }}" required>
            @if ($errors->has('code'))
                <div class="error">{{ $errors->first('code') }}</div>
            @endif

            <label for="category">Category</label>
            <select id="category" name="category" required>
                <option value="">Select Category</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" data-name="{{ $cat->name }}" {{ $food->category_id == $cat->id ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>
            @if ($errors->has('category'))
                <div class="error">{{ $errors->first('category') }}</div>
            @endif

            <div id="food-type-row">
                <label for="type">Food type</label>
                <select id="type" name="type">
                    <option value="normal" {{ ($food->type ?? 'normal') === 'normal' ? 'selected' : '' }}>Normal</option>
                    <option value="meat" {{ ($food->type ?? '') === 'meat' ? 'selected' : '' }}>Meat</option>
                </select>
                @if ($errors->has('type'))
                    <div class="error">{{ $errors->first('type') }}</div>
                @endif
            </div>

            <!-- Tags Field -->
            <label for="tags">Tags</label>
            <div class="tags-container">
                @foreach($tags as $tag)
                    <div>
                        <input type="checkbox" id="tag_{{ $tag->id }}" name="tags[]" value="{{ $tag->id }}"
                            {{ $food->tags->contains($tag->id) ? 'checked' : '' }}>
                        <label for="tag_{{ $tag->id }}">{{ $tag->name }}</label>
                    </div>
                @endforeach
            </div>
            @if ($errors->has('tags'))
                <div class="error">{{ $errors->first('tags') }}</div>
            @endif

            <label for="price">Price</label>
            <input type="number" id="price" name="price" placeholder="Price" value="{{ $food->price }}" required>
            @if ($errors->has('price'))
                <div class="error">{{ $errors->first('price') }}</div>
            @endif

            <button type="submit">Update Food</button>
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
