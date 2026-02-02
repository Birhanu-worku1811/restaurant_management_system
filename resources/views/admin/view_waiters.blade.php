<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Waiters — {{ config('app.name', 'Restaurant') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="{{ asset('css/theme.css') }}" rel="stylesheet">
    <style>
        body { background: var(--bg-page); }
        .admin-main { margin-left: 260px; margin-top: 56px; padding: 1.5rem 2rem 2rem; }
        .admin-main h1 { margin: 0 0 1.25rem; font-size: 1.35rem; color: var(--text); }
        .content-card { background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius); padding: 1.5rem; margin-bottom: 1.5rem; box-shadow: var(--shadow); overflow-x: auto; }
        .content-card h2 { margin: 0 0 1rem; font-size: 1.1rem; color: var(--text-muted); }
        .content-card .table-theme { margin: 0; }
        .content-card .table-theme th, .content-card .table-theme td { padding: 0.75rem 1rem; text-align: left; }
        .content-card .table-theme th:nth-child(1), .content-card .table-theme td:nth-child(1),
        .content-card .table-theme th:nth-child(5), .content-card .table-theme td:nth-child(5),
        .content-card .table-theme th:nth-child(6), .content-card .table-theme td:nth-child(6),
        .content-card .table-theme th:nth-child(8), .content-card .table-theme td:nth-child(8),
        .content-card .table-theme th:last-child, .content-card .table-theme td:last-child { text-align: center; }
        .action-buttons { display: flex; gap: 0.5rem; flex-wrap: wrap; justify-content: center; }
        .action-buttons .btn-theme { padding: 0.4rem 0.75rem; font-size: 0.85rem; text-decoration: none; }
        .flash-error { color: var(--danger); margin-bottom: 1rem; }
        .flash-success { color: var(--success); margin-bottom: 1rem; }
        @media (max-width: 768px) { .admin-main { margin-left: 0; } }
    </style>
</head>
<body>
@include('admin.utils.header')
@include('admin.utils.sidebar')

<div class="admin-main">
    <h1>Waiters</h1>
    <div class="content-card">
        <h2>Waiters list</h2>
        @if (session('error'))
            <div class="flash-error">{{ session('error') }}</div>
        @endif
        @if(session('success'))
            <div class="flash-success">{{ session('success') }}</div>
        @endif
        <table class="table-theme">
            <thead>
            <tr>
                <th>ID</th>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Username</th>
                <th>Gender</th>
                <th>Age</th>
                <th>Contact</th>
                <th>Total Sell</th>
                <th>Actions</th>
            </tr>
            </thead>
            <tbody>
            @foreach($waiters as $waiter)
                @php
                    $sells = \App\Models\Payment::where('waiter_id', $waiter->id)->get();
                    $total_cash = 0; $total_bank = 0; $total_unpaid = 0;
                    foreach ($sells as $sell) {
                        $total_cash += $sell->cash;
                        $total_bank += $sell->bank;
                        $total_unpaid += $sell->unpaid;
                    }
                    $total_sells = $total_cash + $total_bank + $total_unpaid;
                @endphp
                <tr>
                    <td>{{ $waiter->id }}</td>
                    <td>{{ $waiter->first_name }}</td>
                    <td>{{ $waiter->last_name }}</td>
                    <td>{{ $waiter->username }}</td>
                    <td>{{ $waiter->gender }}</td>
                    <td>{{ $waiter->age }}</td>
                    <td>{{ $waiter->contact }}</td>
                    <td>{{ $total_sells }}</td>
                    <td>
                        <div class="action-buttons">
                            <a href="{{ route('edit-waiter', $waiter->id) }}" class="btn-theme btn-ghost">Edit</a>
                            <a href="{{ route('confirm-delete-waiter', $waiter->id) }}" class="btn-theme btn-danger">Delete</a>
                        </div>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
</body>
</html>
