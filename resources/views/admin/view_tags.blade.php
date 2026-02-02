<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tags — {{ config('app.name', 'Restaurant') }}</title>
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
        .content-card .table-theme th, .content-card .table-theme td { padding: 0.75rem 1rem; }
        .content-card .table-theme th:last-child, .content-card .table-theme td:last-child { text-align: center; }
        .action-buttons { display: flex; gap: 0.5rem; flex-wrap: wrap; justify-content: center; }
        .action-buttons .btn-theme { padding: 0.4rem 0.75rem; font-size: 0.85rem; }
        .toolbar { display: flex; align-items: center; gap: 1rem; margin-bottom: 1rem; flex-wrap: wrap; }
        .alert-success { color: var(--success); margin-bottom: 1rem; }
        .alert-danger { color: var(--danger); margin-bottom: 1rem; }
        .alert-danger ul { margin: 0; padding-left: 1.25rem; }
        @media (max-width: 768px) { .admin-main { margin-left: 0; } }
    </style>
</head>
<body>
@include('admin.utils.header')
@include('admin.utils.sidebar')

<div class="admin-main">
    <h1>Tags</h1>
    <div class="content-card">
        @if (session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="toolbar">
            <a href="{{ route('add-tag-form') }}" class="btn-theme btn-primary">Add tag</a>
        </div>

        <h2>Tag list</h2>
        <table class="table-theme">
            <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Actions</th>
            </tr>
            </thead>
            <tbody>
            @foreach($tags as $tag)
                <tr>
                    <td>{{ $tag->id }}</td>
                    <td>{{ $tag->name }}</td>
                    <td>
                        <div class="action-buttons">
                            <a href="{{ route('edit-tag', $tag->id) }}" class="btn-theme btn-ghost">Edit</a>
                            <a href="{{ route('confirm-delete-tag', $tag->id) }}" class="btn-theme btn-danger">Delete</a>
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
