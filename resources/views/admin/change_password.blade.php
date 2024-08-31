<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Change Password</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f0f0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            background-image: url("{{ asset('images/landing_background.png') }}");
        }

        .container {
            background-color: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
            width: 300px;
            margin-bottom: 20px; /* Add space between the two containers */
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }

        .input-group {
            margin-bottom: 15px;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 5px;
            color: #555;
        }

        input[type="password"] {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
        }

        .error-message {
            color: red;
            font-size: 12px;
            margin-top: 5px;
        }

        .alert {
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 5px;
            color: white;
            text-align: center;
        }

        .alert-success {
            background-color: #28a745;
        }

        .alert-error {
            background-color: red;
        }

        button {
            width: 100%;
            padding: 10px;
            background-color: #28a745;
            border: none;
            border-radius: 5px;
            color: white;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        button:hover {
            background-color: #218838;
        }
    </style>
</head>
<body>
@include('admin.utils.sidebar')
<div class="container">
    <h2>Change User Password</h2>

    <!-- Display success message -->
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <!-- Display errors -->
    @if(session('error'))
        <div class="alert alert-error">
            {{ session('error') }}
        </div>
    @endif

    <form action="{{ route('changePassword') }}" method="POST">
        @csrf
        <div class="input-group">
            <label for="current-password">Current Password</label>
            <input type="password" id="current-password" name="current_password" required>
            @error('current_password')
            <div class="error-message">{{ $message }}</div>
            @enderror
        </div>
        <div class="input-group">
            <label for="new-password">New Password</label>
            <input type="password" id="new-password" name="new_password" required>
            @error('new_password')
            <div class="error-message">{{ $message }}</div>
            @enderror
        </div>
        <div class="input-group">
            <label for="new-password-confirmation">Confirm New Password</label>
            <input type="password" id="new-password-confirmation" name="new_password_confirmation" required>
            @error('new_password_confirmation')
            <div class="error-message">{{ $message }}</div>
            @enderror
        </div>
        <button type="submit">Update Password</button>
    </form>
</div>
</body>
</html>
