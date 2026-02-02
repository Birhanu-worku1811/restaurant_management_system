<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit payment — {{ config('app.name', 'Restaurant') }}</title>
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
    <h1>Edit payment</h1>
    <div class="form-card">
        <form action="{{ url('update-payment/' . $payment->id) }}" method="POST">
            @csrf
            @method('PUT')
            <label for="cash">Cash</label>
            <input type="text" id="cash" name="cash" class="input-theme" value="{{ old('cash', $payment->cash) }}" required>
            @if ($errors->has('cash'))<div class="error">{{ $errors->first('cash') }}</div>@endif
            <label for="bank">Bank</label>
            <input type="text" id="bank" name="bank" class="input-theme" value="{{ old('bank', $payment->bank) }}" required>
            @if ($errors->has('bank'))<div class="error">{{ $errors->first('bank') }}</div>@endif
            <label for="returned">Returned</label>
            <input type="text" id="returned" name="returned" class="input-theme" value="{{ old('returned', $payment->returned) }}" required>
            @if ($errors->has('returned'))<div class="error">{{ $errors->first('returned') }}</div>@endif
            <label for="outcome">Expenses</label>
            <input type="text" id="outcome" name="outcome" class="input-theme" value="{{ old('outcome', $payment->outcome) }}" required>
            @if ($errors->has('outcome'))<div class="error">{{ $errors->first('outcome') }}</div>@endif
            <label for="remaining">Remaining</label>
            <input type="text" id="remaining" name="remaining" class="input-theme" value="{{ old('remaining', $payment->unpaid) }}" required>
            @if ($errors->has('remaining'))<div class="error">{{ $errors->first('remaining') }}</div>@endif
            <button type="submit" class="btn-theme btn-primary">Save</button>
        </form>
    </div>
</div>
</body>
</html>
