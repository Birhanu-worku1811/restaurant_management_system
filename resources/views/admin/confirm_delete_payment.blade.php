<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirm delete — {{ config('app.name', 'Restaurant') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="{{ asset('css/theme.css') }}" rel="stylesheet">
    <style>
        body { background: var(--bg-page); min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 1rem; }
        .box { background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius); padding: 1.75rem; max-width: 24rem; width: 100%; }
        .box h1 { margin: 0 0 0.5rem; font-size: 1.2rem; }
        .box p { color: var(--text-muted); margin: 0 0 1.25rem; }
        .box .actions { display: flex; gap: 0.75rem; }
        .box .actions a, .box .actions button { padding: 0.6rem 1.25rem; font-size: 0.95rem; text-decoration: none; border-radius: var(--radius-sm); cursor: pointer; border: none; font-family: inherit; }
    </style>
</head>
<body>
<div class="box">
    <h1>Confirm deletion</h1>
    <p>Are you sure you want to delete this payment (REF {{ $payment->id }})?</p>
    <div class="actions">
        <a href="{{ route('view-payments') }}" class="btn-theme btn-ghost">Cancel</a>
        <form method="POST" action="{{ url('payments/' . $payment->id) }}" style="display:inline;">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn-theme btn-danger">Delete</button>
        </form>
    </div>
</div>
</body>
</html>
