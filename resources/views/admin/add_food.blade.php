<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Food — {{ config('app.name', 'Restaurant') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="{{ asset('css/theme.css') }}" rel="stylesheet">
    <style>
        body { background: var(--bg-page); }
        .admin-main { margin-left: 260px; margin-top: 56px; padding: 1.5rem 2rem 2rem; }
        .form-container {
            max-width: 520px;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 2rem;
            box-shadow: var(--shadow);
        }
        .form-container h2 { margin: 0 0 1.5rem; font-size: 1.35rem; color: var(--text); }
        .form-group { margin-bottom: 1.25rem; }
        .form-group label { display: block; font-size: 0.9rem; font-weight: 500; color: var(--text-muted); margin-bottom: 0.4rem; }
        .form-group .input-theme, .form-group select { margin-bottom: 0; }
        .form-container .error { color: var(--danger); font-size: 0.85rem; margin-top: 0.35rem; }
        .form-container #tags {
            display: flex; flex-wrap: wrap; gap: 0.5rem;
            padding: 0.75rem; background: var(--surface-elevated); border: 1px solid var(--border); border-radius: var(--radius-sm);
            max-height: 160px; overflow-y: auto;
        }
        .form-container #tags div { display: flex; align-items: center; padding: 0.4rem 0.75rem; background: var(--surface-hover); border-radius: 999px; font-size: 0.9rem; }
        .form-container #tags input { margin-right: 0.5rem; }
        .form-container button[type="submit"] { width: 100%; margin-top: 0.5rem; padding: 0.85rem; }
        @media (max-width: 768px) { .admin-main { margin-left: 0; } }
    </style>
</head>
<body>
@include('admin.utils.header')
@include('admin.utils.sidebar')

<div class="admin-main">
    <div class="form-container">
        <h2>Add food item</h2>
        <form action="{{ route('add-food') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="name">Name</label>
                <input type="text" id="name" name="name" class="input-theme" placeholder="Name" value="{{ old('name') }}" required>
                @if ($errors->has('name'))<div class="error">{{ $errors->first('name') }}</div>@endif
            </div>
            <div class="form-group">
                <label for="code">Code</label>
                <input type="text" id="code" name="code" class="input-theme" placeholder="Code" value="{{ old('code') }}" required>
                @if ($errors->has('code'))<div class="error">{{ $errors->first('code') }}</div>@endif
            </div>
            <div class="form-group">
                <label for="category">Category</label>
                <select id="category" name="category" class="input-theme" required>
                    <option value="">Select category</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" data-name="{{ $cat->name }}" {{ old('category') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
                @if ($errors->has('category'))<div class="error">{{ $errors->first('category') }}</div>@endif
            </div>
            <div class="form-group" id="food-type-row">
                <label for="type">Food type</label>
                <select id="type" name="type" class="input-theme">
                    <option value="normal" {{ old('type', 'normal') === 'normal' ? 'selected' : '' }}>Normal</option>
                    <option value="meat" {{ old('type') === 'meat' ? 'selected' : '' }}>Meat</option>
                </select>
                @if ($errors->has('type'))<div class="error">{{ $errors->first('type') }}</div>@endif
            </div>
            <div class="form-group">
                <label>Tags</label>
                <div id="tags">
                    @foreach($tags as $tag)
                        <div>
                            <input type="checkbox" id="tag_{{ $tag->id }}" name="tags[]" value="{{ $tag->id }}" {{ in_array($tag->id, old('tags', [])) ? 'checked' : '' }}>
                            <label for="tag_{{ $tag->id }}" style="margin:0;font-weight:400;">{{ $tag->name }}</label>
                        </div>
                    @endforeach
                </div>
                @if ($errors->has('tags'))<div class="error">{{ $errors->first('tags') }}</div>@endif
            </div>
            <div class="form-group">
                <label for="price">Price</label>
                <input type="number" id="price" name="price" class="input-theme" placeholder="Price" value="{{ old('price') }}" required step="0.01">
                @if ($errors->has('price'))<div class="error">{{ $errors->first('price') }}</div>@endif
            </div>
            <button type="submit" class="btn-theme btn-primary">Add food item</button>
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
