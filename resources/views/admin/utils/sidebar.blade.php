<link href="{{ asset('css/theme.css') }}" rel="stylesheet">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
    .admin-sidebar {
        width: 260px;
        background: var(--surface);
        border-right: 1px solid var(--border);
        height: 100vh;
        padding: 1.25rem 0;
        position: fixed;
        top: 0;
        left: 0;
        z-index: 900;
        transition: transform 0.25s ease;
        overflow-y: auto;
    }
    .admin-sidebar ul { list-style: none; margin: 0; padding: 0; }
    .admin-sidebar ul ul { padding-left: 0; margin-top: 0.25rem; }
    .admin-sidebar li { margin-bottom: 0.25rem; }
    .admin-sidebar .nav-section { padding: 0 1rem; margin-bottom: 1rem; }
    .admin-sidebar .nav-section-title {
        font-size: 0.7rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        color: var(--text-muted);
        margin-bottom: 0.5rem;
        padding: 0 0.75rem;
    }
    .admin-sidebar a {
        display: block;
        padding: 0.6rem 1rem;
        color: var(--text-muted);
        text-decoration: none;
        font-size: 0.95rem;
        border-radius: var(--radius-sm);
        margin: 0 0.5rem;
        transition: color 0.2s, background 0.2s;
    }
    .admin-sidebar a:hover { color: var(--text); background: var(--surface-hover); }
    .admin-sidebar a.active, .admin-sidebar a.router-active { color: var(--accent); background: var(--accent-muted); }
    .admin-hamburger {
        display: none;
        position: fixed;
        top: 1rem;
        left: 1rem;
        width: 44px;
        height: 44px;
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--radius-sm);
        color: var(--text);
        font-size: 1.25rem;
        cursor: pointer;
        z-index: 1001;
        align-items: center;
        justify-content: center;
    }
    @media (max-width: 768px) {
        .admin-sidebar { transform: translateX(-100%); }
        .admin-sidebar.open { transform: translateX(0); }
        .admin-hamburger { display: flex; }
    }
</style>
<button class="admin-hamburger" id="hamburgerBtn" type="button" aria-label="Menu">☰</button>
<nav class="admin-sidebar" id="sidebar">
    <div class="nav-section">
        <a href="{{ route('admin.index') }}" class="main-link" data-nav-link>Dashboard</a>
    </div>
    <div class="nav-section">
        <div class="nav-section-title">Waiters</div>
        <ul>
            <li><a href="{{ route('view-waiters') }}" data-nav-link>View all</a></li>
            <li><a href="{{ route('add-waiter') }}" data-nav-link>Add</a></li>
        </ul>
    </div>
    <div class="nav-section">
        <div class="nav-section-title">Foods</div>
        <ul>
            <li><a href="{{ route('view-foods') }}" data-nav-link>View all</a></li>
            <li><a href="{{ route('add-food') }}" data-nav-link>Add</a></li>
        </ul>
    </div>
    <div class="nav-section">
        <div class="nav-section-title">Management</div>
        <ul>
            <li><a href="{{ route('view-payments') }}" data-nav-link>Payments</a></li>
            <li><a href="{{ route('tags') }}" data-nav-link>Tags</a></li>
            <li><a href="{{ route('change_employee_password') }}" data-nav-link>Employees password</a></li>
            <li><a href="{{ route('view-orders', true) }}" data-nav-link>View orders</a></li>
        </ul>
    </div>
</nav>
<script>
document.getElementById('hamburgerBtn').addEventListener('click', function() {
    document.getElementById('sidebar').classList.toggle('open');
});
</script>
