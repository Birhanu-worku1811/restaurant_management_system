<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Waiter</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            display: flex;
            background-color: #f5f5f5;
            background-image: url("{{ asset('images/landing_background.png') }}");
        }

        /* Header styles */
        .header {
            width: calc(100% - 250px); /* Adjust to match sidebar */
            height: 50px;
            color: white;
            display: flex;
            justify-content: flex-end;
            align-items: center;
            padding: 0 20px;
            position: fixed;
            top: 0;
            right: 0;
            z-index: 1000; /* Ensure it stays on top */
        }

        .header .language-switch {
            margin-right: 20px;
        }

        .header .language-switch span {
            cursor: pointer;
            margin-left: 10px;
        }

        .header .user-info {
            display: flex;
            align-items: center;
        }

        .header .user-info img {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            margin-right: 10px;
        }

        .header .user-info span {
            font-weight: bold;
        }

        /* Sidebar styles */
        .sidebar {
            width: 250px;
            background-color: white;
            height: 100vh;
            padding: 20px;
            position: fixed;
            top: 50px; /* Adjust for the header */
            left: 0;
            z-index: 900; /* Below the header */
        }

        /* Main content styles */
        .content {
            margin-left: 270px; /* Adjust margin to accommodate the sidebar */
            padding: 20px;
            width: calc(100% - 270px); /* Ensure content doesn't overflow */
            display: flex;
            justify-content: center;
            align-items: center;
            height: calc(100vh - 50px); /* Adjust height to account for the header */
            margin-top: 50px; /* Add margin to avoid header overlap */
        }

        .form-container {
            background-color: white;
            padding: 40px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            text-align: center;
            width: 100%;
            max-width: 1500px; /* Max width for the form */
        }

        .form-container h2 {
            margin-bottom: 20px;
            font-size: 24px;
        }

        .form-container label {
            display: block;
            text-align: left;
            margin-bottom: 5px;
            font-weight: bold;
        }

        .form-container input[type="text"],
        .form-container input[type="password"],
        .form-container input[type="number"],
        .form-container select {
            width: 100%;
            padding: 8px;
            margin-bottom: 5px; /* Space for error messages */
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }

        .form-container .error {
            color: red;
            font-size: 12px;
            margin-bottom: 10px; /* Space between error message and next field */
            text-align: left; /* Align error messages to the left */
        }

        .form-container button[type="submit"] {
            width: 100%;
            background-color: grey;
            color: white;
            padding: 10px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            margin-top: 10px; /* Space above the button */
        }

        .form-container button[type="submit"]:hover {
            background-color: #555;
        }
    </style>
</head>
<body>

<!-- Include the header and sidebar -->
@include('admin.utils.header')
@include('admin.utils.sidebar')

<div class="content">
    <div class="form-container">
        <h2 style="color: #0d1117">Edit Waiter</h2>

        <form action="{{ route('update-waiter', $waiter->id) }}" method="POST">
            @csrf

            <label for="first_name">First Name</label>
            <input type="text" id="first_name" name="first_name" placeholder="First Name" value="{{ $waiter->first_name }}" required>
            @if ($errors->has('first_name'))
                <div class="error">{{ $errors->first('first_name') }}</div>
            @endif

            <label for="last_name">Last Name</label>
            <input type="text" id="last_name" name="last_name" placeholder="Last Name" value="{{ $waiter->last_name }}" required>
            @if ($errors->has('last_name'))
                <div class="error">{{ $errors->first('last_name') }}</div>
            @endif

            <label for="username">Username</label>
            <input type="text" id="username" name="username" placeholder="Username" value="{{ $waiter->username }}" required>
            @if ($errors->has('username'))
                <div class="error">{{ $errors->first('username') }}</div>
            @endif

            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="Password">
            @if ($errors->has('password'))
                <div class="error">{{ $errors->first('password') }}</div>
            @endif

            <!-- Gender Selection -->
            <label for="gender">Gender</label>
            <select id="gender" name="gender" required>
                <option value="">Select Gender</option>
                <option value="Male" {{ $waiter->gender == 'Male' ? 'selected' : '' }}>Male</option>
                <option value="Female" {{ $waiter->gender == 'Female' ? 'selected' : '' }}>Female</option>
            </select>
            @if ($errors->has('gender'))
                <div class="error">{{ $errors->first('gender') }}</div>
            @endif

            <label for="age">Age</label>
            <input type="number" id="age" name="age" placeholder="Age" value="{{ $waiter->age }}" required>
            @if ($errors->has('age'))
                <div class="error">{{ $errors->first('age') }}</div>
            @endif

            <label for="contact">Contact</label>
            <input type="text" id="contact" name="contact" placeholder="Contact" value="{{ $waiter->contact }}" required>
            @if ($errors->has('contact'))
                <div class="error">{{ $errors->first('contact') }}</div>
            @endif

            <button type="submit">Update</button>
        </form>
    </div>
</div>

</body>
</html>
