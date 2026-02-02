<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Waiter — {{ config('app.name', 'Restaurant') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="{{ asset('css/theme.css') }}" rel="stylesheet">
    <style>
        body { background: var(--bg-page); }
        .admin-main { margin-left: 260px; margin-top: 56px; padding: 1.5rem 2rem 2rem; max-width: 560px; }
        .admin-main h1 { margin: 0 0 1.25rem; font-size: 1.35rem; color: var(--text); }
        .form-card { background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius); padding: 1.75rem; box-shadow: var(--shadow); }
        .form-card label { display: block; margin-bottom: 0.35rem; font-size: 0.9rem; color: var(--text-muted); }
        .form-card .input-theme, .form-card select { margin-bottom: 1rem; }
        .form-card select { cursor: pointer; }
        .form-card .error { color: var(--danger); font-size: 0.85rem; margin-top: -0.5rem; margin-bottom: 0.5rem; }
        .form-card button[type="submit"] { width: 100%; margin-top: 0.5rem; }
        @media (max-width: 768px) { .admin-main { margin-left: 0; } }
    </style>
</head>
<body>
@include('admin.utils.header')
@include('admin.utils.sidebar')

<div class="admin-main">
    <h1>Edit waiter</h1>
    <div class="form-card">
        <form action="{{ route('update-waiter', $waiter->id) }}" method="POST">
            @csrf

            <label for="first_name">First name</label>
            <input type="text" id="first_name" name="first_name" class="input-theme" placeholder="First name" value="{{ $waiter->first_name }}" required>
            @if ($errors->has('first_name'))<div class="error">{{ $errors->first('first_name') }}</div>@endif

            <label for="last_name">Last name</label>
            <input type="text" id="last_name" name="last_name" class="input-theme" placeholder="Last name" value="{{ $waiter->last_name }}" required>
            @if ($errors->has('last_name'))<div class="error">{{ $errors->first('last_name') }}</div>@endif

            <label for="username">Username</label>
            <input type="text" id="username" name="username" class="input-theme" placeholder="Username" value="{{ $waiter->username }}" required>
            @if ($errors->has('username'))<div class="error">{{ $errors->first('username') }}</div>@endif

            <label for="password">Password <span style="color: var(--text-muted); font-weight: 400;">(leave blank to keep)</span></label>
            <input type="password" id="password" name="password" class="input-theme" placeholder="New password">
            @if ($errors->has('password'))<div class="error">{{ $errors->first('password') }}</div>@endif

            <label for="gender">Gender</label>
            <select id="gender" name="gender" class="input-theme" required>
                <option value="">Select gender</option>
                <option value="Male" {{ $waiter->gender == 'Male' ? 'selected' : '' }}>Male</option>
                <option value="Female" {{ $waiter->gender == 'Female' ? 'selected' : '' }}>Female</option>
            </select>
            @if ($errors->has('gender'))<div class="error">{{ $errors->first('gender') }}</div>@endif

            <label for="age">Age</label>
            <input type="number" id="age" name="age" class="input-theme" placeholder="Age" value="{{ $waiter->age }}" required>
            @if ($errors->has('age'))<div class="error">{{ $errors->first('age') }}</div>@endif

            <label for="contact">Contact</label>
            <input type="text" id="contact" name="contact" class="input-theme" placeholder="Contact" value="{{ $waiter->contact }}" required>
            @if ($errors->has('contact'))<div class="error">{{ $errors->first('contact') }}</div>@endif

            <button type="submit" class="btn-theme btn-primary">Update</button>
        </form>
    </div>
</div>
</body>
</html>
