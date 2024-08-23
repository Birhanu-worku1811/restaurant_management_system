<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background-image: url("{{asset('images/landing_background.png')}}");
        }

        .login-container {
            background-color: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .login-container img {
            width: 200px;
            height: 200px;
            background-color: #ddd;
            /*border-radius: 50%;*/
            margin-bottom: 20px;
        }

        .login-container h2 {
            margin-bottom: 20px;
        }

        .login-container input[type="text"],
        .login-container input[type="password"] {
            width: 80%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
        }

        .login-container button {
            width: 80%;
            padding: 10px;
            margin-top: 20px;
            background-color: #888;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .login-container button:hover {
            background-color: #666;
        }
    </style>
</head>
<body>

<div class="login-container">
    <img src="{{asset('images/restaurant_icon.png')}}" alt="User Image">
    <h2>Login</h2>
    @if (session('error'))
        <div style="color: red">
            {{ session('error') }}
        </div>
    @endif
    <form action="{{route("login")}}" method="post">
        @csrf
        <input type="text" placeholder="Username" name="username" required>
        <input type="password" placeholder="Password" name="password" required>
        <button type="submit">LOGIN</button>
    </form>
</div>

</body>
</html>
