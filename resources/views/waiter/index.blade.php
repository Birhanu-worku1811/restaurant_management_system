<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Select waiter — {{ config('app.name', 'Restaurant') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="{{ asset('css/theme.css') }}" rel="stylesheet">
    <style>
        .landing-wrap { min-height: 100vh; background: linear-gradient(135deg, rgba(15,15,14,0.92) 0%, rgba(20,20,19,0.88) 50%), url('{{ asset("images/landing_background.png") }}') center/cover no-repeat; display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 2rem 1rem 3rem; }
        .landing-title { font-size: 1.5rem; font-weight: 600; color: var(--text); margin-bottom: 2rem; letter-spacing: -0.02em; }
        .role-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap: 1rem; width: 100%; max-width: 720px; }
        .role-card { display: flex; flex-direction: column; align-items: center; gap: 0.75rem; padding: 1.5rem 1rem; background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius); text-decoration: none; color: var(--text); transition: all 0.2s ease; }
        .role-card:hover { border-color: var(--accent); transform: translateY(-2px); box-shadow: 0 8px 32px rgba(0,0,0,0.35); }
        .role-card .icon-wrap { width: 56px; height: 56px; display: flex; align-items: center; justify-content: center; background: var(--accent-muted); border-radius: 50%; }
        .role-card .icon-wrap img { width: 32px; height: 32px; object-fit: contain; }
        .role-card .label { font-weight: 600; font-size: 0.95rem; }
        .role-card .arrow { width: 20px; height: 20px; opacity: 0.6; transition: transform 0.2s; }
        .role-card:hover .arrow { transform: translateX(4px); opacity: 1; }
    </style>
</head>
<body>
<div class="landing-wrap">
    <h1 class="landing-title">Select waiter</h1>
    <div class="role-grid">
        @foreach($waiters as $waiter)
            <a href="{{ route('waiter-page', $waiter->id) }}" class="role-card">
                <div class="icon-wrap"><img src="{{ asset('images/waiter_icon.png') }}" alt=""></div>
                <span class="label">{{ $waiter->username }}</span>
                <svg class="arrow" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
            </a>
        @endforeach
    </div>
</div>
</body>
</html>
