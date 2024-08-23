<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Header Design</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .header {
            height: 50px;
            display: flex;
            justify-content: flex-end;
            align-items: center;
            padding: 0 20px;
            border-bottom: 1px solid #333;
            /*background-color: #0d1117;*/
        }

        .header .language-switch {
            margin-right: 20px;
            color: white;
        }

        .header .language-switch span {
            cursor: pointer;
            margin-left: 10px;
        }

        .header .user-info {
            display: flex;
            align-items: center;
            color: white;
            position: relative;
        }

        .header .user-info img {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            cursor: pointer;
        }

        .header .user-info .dropdown-menu {
            right: 0;
            left: auto;
            background-color: #333;
        }

        .header .user-info .dropdown-item {
            color: white;
        }

        .header .user-info .dropdown-item:hover {
            background-color: #444;
        }
    </style>
</head>
<body>
<div class="header">
    <a href="{{route('landing')}}">Home</a>
    <div class="language-switch">
        <span>English</span>
        <span>|</span>
        <span>Amharic</span>
    </div>
    @if(session('user_id'))
        <div class="user-info dropdown">
            <img src="{{ asset('images/admin_icon.png') }}" alt="User Avatar" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
            <span>Admin</span>
            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuButton">
                <li><a class="dropdown-item" href="{{ route('logout') }}">Logout</a></li>
            </ul>
        </div>
    @endif
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
