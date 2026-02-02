<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Foods & drinks — {{ config('app.name', 'Restaurant') }}</title>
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
        .action-buttons { display: flex; gap: 0.5rem; flex-wrap: wrap; }
        .action-buttons .btn-theme { padding: 0.4rem 0.75rem; font-size: 0.85rem; text-decoration: none; }
        @media (max-width: 768px) { .admin-main { margin-left: 0; } }
    </style>
</head>
<body>
@include('admin.utils.header')
@include('admin.utils.sidebar')

<div class="admin-main">
    <h1>Foods & drinks</h1>
    <div class="content-card">
        <h2>Food list</h2>
        @if (session('error'))
            <div style="color: red">
                {{ session('error') }}
            </div>
        @endif
        @if(session('success'))
            <div style="color: green">
                {{ session('success') }}
            </div>
        @endif

        <table class="table-theme">
                <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Code</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Tags</th>
                    <th>Actions</th>
                </tr>
                </thead>
                <tbody>
                @foreach($foods as $food)
                    @if($food->category->name == 'food')
                        <tr>
                            <td>{{ $food->id }}</td>
                            <td>{{ $food->name }}</td>
                            <td>{{ $food->code }}</td>
                            <td>{{ $food->category->name }}</td>
                            <td>{{ $food->price }}</td>
                            <td>@foreach($food->tags as $tag)<span>{{ $tag->name }}</span>@if(!$loop->last), @endif @endforeach</td>
                            <td>
                                <div class="action-buttons">
                                    <a href="{{ route('edit-food', $food->id) }}" class="btn-theme btn-ghost">Edit</a>
                                    <a href="{{ route('confirm-delete-food', $food->id) }}" class="btn-theme btn-danger">Delete</a>
                                </div>
                            </td>
                        </tr>
                    @endif
                @endforeach
                </tbody>
            </table>
    </div>

    <div class="content-card">
        <h2>Drinks list</h2>
        <table class="table-theme">
                <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Code</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Tags</th>
                    <th>Actions</th>
                </tr>
                </thead>
                <tbody>
                @foreach($foods as $food)
                    @if($food->category->name == 'drink')
                        <tr>
                            <td>{{ $food->id }}</td>
                            <td>{{ $food->name }}</td>
                            <td>{{ $food->code }}</td>
                            <td>{{ $food->category->name }}</td>
                            <td>{{ $food->price }}</td>
                            <td>@foreach($food->tags as $tag)<span>{{ $tag->name }}</span>@if(!$loop->last), @endif @endforeach</td>
                            <td>
                                <div class="action-buttons">
                                    <a href="{{ route('edit-food', $food->id) }}" class="btn-theme btn-ghost">Edit</a>
                                    <a href="{{ route('confirm-delete-food', $food->id) }}" class="btn-theme btn-danger">Delete</a>
                                </div>
                            </td>
                        </tr>
                    @endif
                @endforeach
                </tbody>
            </table>
    </div>
</div>
</body>
</html>
