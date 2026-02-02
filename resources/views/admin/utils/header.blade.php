<style>
    .admin-header {
        height: 56px;
        background: var(--surface);
        border-bottom: 1px solid var(--border);
        display: flex;
        align-items: center;
        justify-content: flex-end;
        padding: 0 1.5rem;
        position: fixed;
        top: 0;
        left: 260px;
        right: 0;
        z-index: 800;
    }
    .admin-header a { color: var(--text-muted); text-decoration: none; font-size: 0.9rem; margin-right: 1rem; }
    .admin-header a:hover { color: var(--accent); }
    .admin-header .user-wrap {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        position: relative;
    }
    .admin-header .user-wrap img { width: 32px; height: 32px; border-radius: 50%; }
    .admin-header .user-wrap span { font-weight: 500; font-size: 0.9rem; }
    .admin-header .user-menu {
        position: absolute;
        top: 100%;
        right: 0;
        margin-top: 0.5rem;
        background: var(--surface-elevated);
        border: 1px solid var(--border);
        border-radius: var(--radius-sm);
        min-width: 140px;
        box-shadow: var(--shadow);
        display: none;
    }
    .admin-header .user-menu.show { display: block; }
    .admin-header .user-menu a {
        display: block;
        padding: 0.6rem 1rem;
        margin: 0;
        color: var(--text);
        border-radius: 0;
    }
    .admin-header .user-menu a:hover { background: var(--surface-hover); color: var(--accent); }
    @media (max-width: 768px) { .admin-header { left: 0; } }
</style>
<div class="admin-header">
    <a href="{{ route('landing') }}">Home</a>
    @if(session('user_id'))
        <div class="user-wrap">
            <img src="{{ asset('images/admin_icon.png') }}" alt="">
            <span>Admin</span>
            <button type="button" class="btn-theme btn-ghost" style="padding: 0.35rem 0.5rem; font-size: 0.8rem;" id="userMenuBtn">▼</button>
            <div class="user-menu" id="userMenu">
                <a href="{{ route('logout') }}">Logout</a>
            </div>
        </div>
    @endif
</div>
<script>
(function() {
    var btn = document.getElementById('userMenuBtn');
    var menu = document.getElementById('userMenu');
    if (btn && menu) {
        btn.addEventListener('click', function(e) {
            e.stopPropagation();
            menu.classList.toggle('show');
        });
        document.addEventListener('click', function() { menu.classList.remove('show'); });
    }
})();
</script>
