<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employees password — {{ config('app.name', 'Restaurant') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="{{ asset('css/theme.css') }}" rel="stylesheet">
    <style>
        body { background: var(--bg-page); }
        .admin-main { margin-left: 260px; margin-top: 56px; padding: 1.5rem 2rem 2rem; }
        .form-card { max-width: 400px; background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius); padding: 2rem; box-shadow: var(--shadow); }
        .form-card h2 { margin: 0 0 1.5rem; font-size: 1.25rem; color: var(--text); }
        .form-group { margin-bottom: 1.25rem; }
        .form-group label { display: block; font-size: 0.9rem; font-weight: 500; color: var(--text-muted); margin-bottom: 0.4rem; }
        .form-card .error { color: var(--danger); font-size: 0.85rem; margin-top: 0.35rem; }
        .form-card .alert { padding: 0.75rem 1rem; border-radius: var(--radius-sm); margin-bottom: 1rem; font-size: 0.9rem; }
        .alert-success { background: rgba(22, 163, 74, 0.2); color: #86efac; }
        .alert-error { background: rgba(220, 38, 38, 0.2); color: #fca5a5; }
        .form-card button[type="submit"] { width: 100%; padding: 0.85rem; margin-top: 0.5rem; }
        @media (max-width: 768px) { .admin-main { margin-left: 0; } }
    </style>
</head>
<body>
@include('admin.utils.header')
@include('admin.utils.sidebar')

<div class="admin-main">
    <div class="form-card">
        <h2>Change employees password</h2>
        @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
        @if(session('error'))<div class="alert alert-error">{{ session('error') }}</div>@endif
        <form action="{{ route('changePassword') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="current_password">Current password</label>
                <input type="password" id="current_password" name="current_password" class="input-theme" required>
                @error('current_password')<div class="error">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label for="new_password">New password</label>
                <input type="password" id="new_password" name="new_password" class="input-theme" required>
                @error('new_password')<div class="error">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label for="new_password_confirmation">Confirm new password</label>
                <input type="password" id="new_password_confirmation" name="new_password_confirmation" class="input-theme" required>
                @error('new_password_confirmation')<div class="error">{{ $message }}</div>@enderror
            </div>
            <button type="submit" class="btn-theme btn-primary">Update password</button>
        </form>
    </div>
</div>
</body>
</html>
