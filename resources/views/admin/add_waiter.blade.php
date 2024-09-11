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

        /* Header adjustments */
        .header {
            width: calc(100% - 250px); /* Reduce header width by sidebar width */
            height: 50px;
            color: white;
            display: flex;
            justify-content: flex-end;
            align-items: center;
            padding: 0 20px;
            position: fixed;
            top: 0;
            right: 0;
            z-index: 1000; /* Ensure header is on top */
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

        /* Sidebar adjustments */
        .sidebar {
            width: 250px;
            background-color: white;
            height: 100vh;
            padding: 20px;
            position: fixed;
            top: 50px; /* Push sidebar down to avoid covering the header */
            left: 0;
            z-index: 900; /* Ensure sidebar is below the header */
        }

        /* Main content adjustments */
        .content {
            margin-left: 270px; /* Adjust margin to accommodate the sidebar */
            padding: 20px;
            width: calc(100% - 270px); /* Ensure form container doesn't overflow */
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
            text-align: left; /* Align text to the left */
            width: 100%;
            max-width: 600px; /* Set a max-width for the form */
            margin: auto; /* Center the form container */
        }

        .form-container h2 {
            margin-bottom: 20px;
            font-size: 24px;
            text-align: center; /* Center the heading */
        }

        .form-container label {
            font-size: 16px;
            margin-bottom: 5px;
            display: block;
        }

        .form-container input[type="text"],
        .form-container input[type="password"],
        .form-container input[type="number"],
        .form-container select {
            width: 100%;
            padding: 10px;
            margin-bottom: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
            font-size: 16px; /* Set font size for inputs */
        }

        .form-container .error {
            color: red;
            font-size: 12px;
            margin-bottom: 10px;
        }

        .form-container button[type="submit"] {
            width: 100%;
            background-color: grey;
            color: white;
            padding: 10px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            margin-top: 10px;
            font-size: 16px;
        }

        .form-container button[type="submit"]:hover {
            background-color: #555;
        }

        /* Media queries for responsiveness */
        @media (max-width: 768px) {
            .header {
                width: 100%; /* Full width for the header on small screens */
                justify-content: center;
            }

            .sidebar {
                width: 100%; /* Full width for the sidebar on small screens */
                position: static; /* Make sidebar static on small screens */
                height: auto; /* Allow height to adjust based on content */
            }

            .content {
                margin-left: 0; /* Remove sidebar margin */
                width: 100%; /* Full width for content */
                padding: 10px; /* Reduce padding */
            }

            .form-container {
                padding: 20px; /* Reduce padding for form */
            }
        }

        @media (max-width: 500px) {
            .form-container h2 {
                font-size: 20px; /* Decrease font size for heading */
            }

            .form-container label,
            .form-container input[type="text"],
            .form-container input[type="number"],
            .form-container select {
                font-size: 14px; /* Decrease font size for inputs and labels */
            }

            .form-container button[type="submit"] {
                padding: 8px; /* Decrease button padding */
                font-size: 14px; /* Decrease button font size */
            }
        }
    </style>
</head>
<body>

@include('admin.utils.header')
@include('admin.utils.sidebar')

<div class="content">
    <div class="form-container">
        <h2 style="color: #0d1117">Add Waiter</h2>

        <!-- General Error Message -->
        @if ($errors->any())
            <div class="error" style="text-align: center; margin-bottom: 20px;">
                There were some problems with your input. Please check the form below.
            </div>
        @endif

        <form action="{{ route('add-waiter') }}" method="POST">
            @csrf

            <!-- First Name Field -->
            <label for="first_name">First Name</label>
            <input type="text" id="first_name" name="first_name" placeholder="First Name" value="{{ old('first_name') }}" required>
            @if ($errors->has('first_name'))
                <div class="error">{{ $errors->first('first_name') }}</div>
            @endif

            <!-- Last Name Field -->
            <label for="last_name">Last Name</label>
            <input type="text" id="last_name" name="last_name" placeholder="Last Name" value="{{ old('last_name') }}" required>
            @if ($errors->has('last_name'))
                <div class="error">{{ $errors->first('last_name') }}</div>
            @endif

            <!-- Username Field -->
            <label for="username">Username</label>
            <input type="text" id="username" name="username" placeholder="Username" value="{{ old('username') }}" required>
            @if ($errors->has('username'))
                <div class="error">{{ $errors->first('username') }}</div>
            @endif

            <!-- Gender Selection -->
            <label for="gender">Gender</label>
            <select id="gender" name="gender" required>
                <option value="">Select Gender</option>
                <option value="Male" {{ old('gender') == 'Male' ? 'selected' : '' }}>Male</option>
                <option value="Female" {{ old('gender') == 'Female' ? 'selected' : '' }}>Female</option>
            </select>
            @if ($errors->has('gender'))
                <div class="error">{{ $errors->first('gender') }}</div>
            @endif

            <!-- Age Field -->
            <label for="age">Age</label>
            <input type="number" id="age" name="age" placeholder="Age" value="{{ old('age') }}" required>
            @if ($errors->has('age'))
                <div class="error">{{ $errors->first('age') }}</div>
            @endif

            <!-- Contact Field -->
            <label for="contact">Contact</label>
            <input type="text" id="contact" name="contact" placeholder="Contact" value="{{ old('contact') }}" required>
            @if ($errors->has('contact'))
                <div class="error">{{ $errors->first('contact') }}</div>
            @endif

            <button type="submit">Register</button>
        </form>
    </div>
</div>

</body>
</html>
