<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — {{ config('app.name', 'Restaurant') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="{{ asset('css/theme.css') }}" rel="stylesheet">
    <style>
        .login-page {
            min-height: 100vh;
            background: linear-gradient(135deg, rgba(15,15,14,0.94) 0%, rgba(20,20,19,0.9) 50%), url('{{ asset("images/landing_background.png") }}') center/cover no-repeat;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }
        .login-card {
            width: 100%;
            max-width: 400px;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            box-shadow: var(--shadow-lg);
            padding: 2.5rem;
        }
        .login-card .logo {
            width: 80px;
            height: 80px;
            object-fit: contain;
            margin: 0 auto 1.5rem;
            display: block;
        }
        .login-card h1 {
            text-align: center;
            margin: 0 0 1.5rem;
            font-size: 1.5rem;
        }
        .login-card .error {
            background: rgba(220, 38, 38, 0.15);
            color: #fca5a5;
            padding: 0.75rem 1rem;
            border-radius: var(--radius-sm);
            margin-bottom: 1rem;
            font-size: 0.9rem;
        }
        .login-card label { display: none; }
        .login-card .input-theme { margin-bottom: 1rem; }
        .login-card button[type="submit"] {
            width: 100%;
            margin-top: 0.5rem;
            padding: 0.85rem;
            font-size: 1rem;
        }
    </style>
</head>
<body>
<div class="login-page">
    <div class="login-card card-theme">
        <img class="logo" src="{{ asset('images/restaurant_icon.png') }}" alt="">
        <h1>Admin login</h1>
        @if (session('error'))
            <div class="error">{{ session('error') }}</div>
        @endif
        <form action="{{ route('login') }}" method="post">
            @csrf
            <input type="text" class="input-theme" name="username" placeholder="Username" required autofocus>
            <input type="password" class="input-theme" name="password" placeholder="Password" required>
            <button type="submit" class="btn-theme btn-primary">Log in</button>
        </form>
    </div>
</div>
</body>
</html>
