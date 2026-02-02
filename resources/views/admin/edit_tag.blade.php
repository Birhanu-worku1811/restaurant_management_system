<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit tag — {{ config('app.name', 'Restaurant') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="{{ asset('css/theme.css') }}" rel="stylesheet">
    <style>
        body { background: var(--bg-page); }
        .admin-main { margin-left: 260px; margin-top: 56px; padding: 1.5rem 2rem 2rem; max-width: 560px; }
        .admin-main h1 { margin: 0 0 1.25rem; font-size: 1.35rem; color: var(--text); }
        .form-card { background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius); padding: 1.75rem; box-shadow: var(--shadow); }
        .form-card label { display: block; margin-bottom: 0.35rem; font-size: 0.9rem; color: var(--text-muted); }
        .form-card .input-theme { margin-bottom: 1rem; width: 100%; }
        .form-card .error { color: var(--danger); font-size: 0.85rem; margin-top: -0.5rem; margin-bottom: 0.5rem; }
        .form-card button[type="submit"] { width: 100%; margin-top: 0.5rem; }
        @media (max-width: 768px) { .admin-main { margin-left: 0; } }
    </style>
</head>
<body>
@include('admin.utils.header')
@include('admin.utils.sidebar')

<div class="admin-main">
    <h1>Edit tag</h1>
    <div class="form-card">
        <form action="{{ route('update-tag', $tag->id) }}" method="POST">
            @csrf
            @method('PUT')
            <label for="name">Tag name</label>
            <input type="text" id="name" name="name" class="input-theme" value="{{ old('name', $tag->name) }}" required>
            @if ($errors->has('name'))<div class="error">{{ $errors->first('name') }}</div>@endif
            <button type="submit" class="btn-theme btn-primary">Save</button>
        </form>
    </div>
</div>
</body>
</html>
