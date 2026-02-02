<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Restaurant') }} — Home</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="{{ asset('css/theme.css') }}" rel="stylesheet">
    <style>
        .landing-wrap {
            min-height: 100vh;
            background: linear-gradient(135deg, rgba(15,15,14,0.92) 0%, rgba(20,20,19,0.88) 50%), url('{{ asset("images/landing_background.png") }}') center/cover no-repeat;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 2rem 1rem 3rem;
        }
        .landing-logo {
            width: 120px;
            height: 120px;
            object-fit: contain;
            margin-bottom: 1.5rem;
            filter: drop-shadow(0 4px 20px rgba(0,0,0,0.3));
        }
        .landing-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--text);
            margin-bottom: 2rem;
            letter-spacing: -0.02em;
        }
        .role-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
            gap: 1rem;
            width: 100%;
            max-width: 720px;
        }
        .role-card {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0.75rem;
            padding: 1.5rem 1rem;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            text-decoration: none;
            color: var(--text);
            transition: all 0.2s ease;
        }
        .role-card:hover {
            border-color: var(--accent);
            transform: translateY(-2px);
            box-shadow: 0 8px 32px rgba(0,0,0,0.35);
        }
        .role-card.admin-link:hover { border-color: var(--accent); }
        .role-card .icon-wrap {
            width: 56px;
            height: 56px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--accent-muted);
            border-radius: 50%;
        }
        .role-card .icon-wrap img { width: 32px; height: 32px; object-fit: contain; }
        .role-card .label { font-weight: 600; font-size: 0.95rem; }
        .role-card .arrow {
            width: 20px; height: 20px;
            opacity: 0.6;
            transition: transform 0.2s;
        }
        .role-card:hover .arrow { transform: translateX(4px); opacity: 1; }
        #passwordModal .modal-box { max-width: 22rem; }
        #passwordModal h2 { margin: 0 0 1rem; font-size: 1.15rem; }
        #passwordModal .input-theme { margin-bottom: 0.75rem; }
        #passwordModal .error-msg { color: var(--danger); font-size: 0.875rem; margin-bottom: 0.5rem; display: none; }
        #passwordModal .actions { display: flex; gap: 0.75rem; justify-content: flex-end; margin-top: 1rem; }
    </style>
</head>
<body>
@if(session('error'))
    <div id="errorPopup" class="toast-error">{{ session('error') }}</div>
@endif

<div class="landing-wrap">
    <img class="landing-logo" src="{{ asset('images/restaurant_icon.png') }}" alt="">
    <h1 class="landing-title">Choose your role</h1>

    <div class="role-grid">
        <a href="#" class="role-card password-protected" data-target-url="{{ route('waiter') }}" data-role="waiter">
            <div class="icon-wrap"><img src="{{ asset('images/waiter_icon.png') }}" alt=""></div>
            <span class="label">Waiter</span>
            <svg class="arrow" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
        </a>
        <a href="#" class="role-card password-protected" data-target-url="{{ route('chef') }}" data-role="chef">
            <div class="icon-wrap"><img src="{{ asset('images/kitchen_icon.png') }}" alt=""></div>
            <span class="label">Kitchen</span>
            <svg class="arrow" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
        </a>
        <a href="#" class="role-card password-protected" data-target-url="{{ route('barman') }}" data-role="barman">
            <div class="icon-wrap"><img src="{{ asset('images/cashier_icon.png') }}" alt=""></div>
            <span class="label">Barman</span>
            <svg class="arrow" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
        </a>
        <a href="#" class="role-card password-protected" data-target-url="{{ route('butcher') }}" data-role="butcher">
            <div class="icon-wrap"><img src="{{ asset('images/kitchen_icon.png') }}" alt=""></div>
            <span class="label">Butcher</span>
            <svg class="arrow" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
        </a>
        <a href="{{ route('admin.index') }}" class="role-card admin-link">
            <div class="icon-wrap"><img src="{{ asset('images/admin_icon.png') }}" alt=""></div>
            <span class="label">Admin</span>
            <svg class="arrow" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
        </a>
    </div>
</div>

<!-- Password Modal -->
<div id="passwordModal" class="modal-overlay" style="display: none;">
    <div class="modal-box">
        <h2>Enter password</h2>
        <input type="password" id="passwordInput" class="input-theme" placeholder="Password" autocomplete="off">
        <div class="error-msg" id="errorMsg">Incorrect password, please try again.</div>
        <div class="actions">
            <button type="button" id="cancelBtn" class="btn-theme btn-ghost">Cancel</button>
            <button type="button" id="submitBtn" class="btn-theme btn-primary">Submit</button>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var passwordModal = document.getElementById('passwordModal');
    var passwordInput = document.getElementById('passwordInput');
    var submitBtn = document.getElementById('submitBtn');
    var cancelBtn = document.getElementById('cancelBtn');
    var errorMsg = document.getElementById('errorMsg');
    var targetUrl = '', role = '';

    document.querySelectorAll('.password-protected').forEach(function(link) {
        link.addEventListener('click', function (e) {
            e.preventDefault();
            targetUrl = this.getAttribute('data-target-url');
            role = this.getAttribute('data-role');
            errorMsg.style.display = 'none';
            passwordInput.value = '';
            passwordModal.style.display = 'flex';
            setTimeout(function() { passwordInput.focus(); }, 100);
        });
    });

    cancelBtn.addEventListener('click', function () {
        passwordModal.style.display = 'none';
        passwordInput.value = '';
        errorMsg.style.display = 'none';
    });

    function submitPassword() {
        var password = passwordInput.value;
        if (password === '{{ $employee_password ?? '' }}') {
            var expires = '';
            if (1) {
                var d = new Date();
                d.setTime(d.getTime() + 24 * 60 * 60 * 1000);
                expires = '; expires=' + d.toUTCString();
            }
            document.cookie = role + '_logged_in=true' + expires + '; path=/';
            window.location.href = targetUrl;
        } else {
            errorMsg.style.display = 'block';
        }
    }
    submitBtn.addEventListener('click', submitPassword);
    passwordInput.addEventListener('keydown', function(e) { if (e.key === 'Enter') submitPassword(); });
});

document.addEventListener('DOMContentLoaded', function () {
    var errorPopup = document.getElementById('errorPopup');
    if (errorPopup) {
        setTimeout(function() { errorPopup.style.display = 'none'; }, 5000);
    }
});
</script>
</body>
</html>
