<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Waiters List</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
            margin: 0;
            display: flex;
            background-image: url("{{ asset('images/landing_background.png') }}");
            background-size: cover; /* Cover the entire background */
            background-position: center; /* Center the background */
            height: 100vh; /* Ensure body takes the full height */
        }

        /* Header styles */
        .header {
            width: 100%;
            height: 50px;
            color: white;
            display: flex;
            justify-content: flex-end;
            align-items: center;
            padding: 0 20px;
            position: fixed;
            top: 0;
            z-index: 1000;
            background-color: rgba(34, 34, 34, 0.8); /* Semi-transparent background */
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
            height: calc(100vh - 50px); /* Adjust for the header */
            padding: 20px;
            position: fixed;
            top: 50px; /* Adjust for the header */
            box-shadow: 2px 0 5px rgba(0, 0, 0, 0.1);
            overflow-y: auto; /* Allow scrolling */
        }

        /* Main content styles */
        .content {
            margin-left: 270px; /* Adjust margin to accommodate the sidebar */
            padding: 20px;
            width: calc(100% - 270px); /* Ensure content doesn't overflow */
            margin-top: 70px; /* Adjust margin to accommodate the header */
        }

        .container {
            background-color: white;
            padding: 30px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
            width: 100%;
            border-radius: 8px; /* Rounded corners for container */
        }

        h2 {
            text-align: center;
            margin-bottom: 25px;
            font-size: 26px;
        }

        table {
            width: 100%; /* Make table take the full width of the container */
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        th, td {
            padding: 16px; /* Increase padding for bigger table cells */
            border: 1px solid #ccc;
            text-align: center;
        }

        th {
            background-color: #f0f0f0;
        }

        .btn {
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        .btn-edit {
            background-color: grey;
            color: white;
        }

        .btn-edit:hover {
            background-color: #555;
        }

        .btn-delete {
            background-color: #ff4d4d;
            color: white;
        }

        .btn-delete:hover {
            background-color: #ff1a1a;
        }

        /* Modal styles */
        .modal {
            display: none; /* Hidden by default */
            position: fixed; /* Stay in place */
            z-index: 1000; /* Sit on top */
            left: 0;
            top: 0;
            width: 100%; /* Full width */
            height: 100%; /* Full height */
            overflow: auto; /* Enable scroll if needed */
            background-color: rgb(0,0,0); /* Fallback color */
            background-color: rgba(0,0,0,0.4); /* Black w/ opacity */
            padding-top: 60px; /* Location of the box */
        }

        /* Modal Content */
        .modal-content {
            background-color: #fefefe;
            margin: 5% auto; /* 15% from the top and centered */
            padding: 20px;
            border: 1px solid #888;
            width: 80%; /* Adjust width for responsiveness */
            max-width: 400px; /* Maximum width */
            border-radius: 8px; /* Rounded corners for modal */
        }

        .close {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
        }

        .close:hover,
        .close:focus {
            color: black;
            text-decoration: none;
            cursor: pointer;
        }

        /* Responsive styles */
        @media (max-width: 768px) {
            .header {
                justify-content: space-between;
                padding: 0 10px;
            }

            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
                top: 0;
                left: 0;
                z-index: 900;
            }

            .content {
                margin-left: 0;
                width: 100%;
                padding: 10px;
                margin-top: 0;
                flex-direction: column;
            }

            .container {
                width: 100%;
                padding: 20px;
            }

            table {
                font-size: 14px;
            }

            th, td {
                padding: 10px;
            }

            /* Make table container horizontally scrollable */
            .container {
                overflow-x: auto;
            }

            table {
                width: 100%;
                min-width: 600px; /* Adjust based on your table's content */
            }
        }
    </style>
</head>
<body>

<!-- Header Section -->
<div class="header">
    <div class="language-switch">
        <span>English</span>
        <span>|</span>
        <span>Amharic</span>
    </div>
    <div class="user-info">
        <img src="{{asset('images/admin_icon.png')}}" alt="User Avatar">
        <span>Admin</span>
    </div>
</div>

<!-- Include the sidebar -->
@include('admin.utils.sidebar')

<div class="content">
    <div class="container">
        <h2>Waiters List</h2>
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
        <table>
            <thead>
            <tr>
                <th>ID</th>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Username</th>
                <th>Gender</th>
                <th>Age</th>
                <th>Contact</th>
                <th>Total Sell</th>
                <th>Actions</th>
            </tr>
            </thead>
            <tbody>
            @foreach($waiters as $waiter)
                <tr>
                    <td>{{ $waiter->id }}</td>
                    <td>{{ $waiter->first_name }}</td>
                    <td>{{ $waiter->last_name }}</td>
                    <td>{{ $waiter->username }}</td>
                    <td>{{ $waiter->gender }}</td>
                    <td>{{ $waiter->age }}</td>
                    <td>{{ $waiter->contact }}</td>
                    @php
                        // Fetch the collection of payments for the waiter
                        $sells = \App\Models\Payment::where('waiter_id', $waiter->id)->get();

                        // Initialize totals
                        $total_cash = 0;
                        $total_bank = 0;
                        $total_unpaid = 0;

                        // Iterate over the collection to sum the values
                        foreach ($sells as $sell) {
                            $total_cash += $sell->cash;
                            $total_bank += $sell->bank;
                            $total_unpaid += $sell->unpaid;
                        }

                        // Calculate the total sells
                        $total_sells = $total_cash + $total_bank + $total_unpaid;
                    @endphp
                    <td>{{ $total_sells }}</td>
                    <td>
                        <a href="{{ route('edit-waiter', $waiter->id) }}" class="btn btn-edit">Edit</a>
                        <button class="btn btn-delete" onclick="openModal({{ $waiter->id }})">DELETE</button>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Confirmation Modal -->
<div id="confirmationModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal()">&times;</span>
        <h2>Confirm Deletion</h2>
        <p>Are you sure you want to delete this waiter?</p>
        <form id="deleteForm" action="" method="POST">
            @csrf
            <button type="submit" class="btn btn-delete">Confirm Delete</button>
            <button type="button" class="btn btn-edit" onclick="closeModal()">Cancel</button>
        </form>
    </div>
</div>

<script>
    let currentWaiterId = null;

    function openModal(waiterId) {
        currentWaiterId = waiterId;
        document.getElementById('confirmationModal').style.display = "block";
        // Set the form action dynamically to the correct route
        document.getElementById('deleteForm').action = "{{ url('/admin/delete-waiter') }}/" + waiterId; // Use your route for deletion
    }

    function closeModal() {
        document.getElementById('confirmationModal').style.display = "none";
    }

    // Close the modal when clicking outside of the modal
    window.onclick = function(event) {
        const modal = document.getElementById('confirmationModal');
        if (event.target == modal) {
            closeModal();
        }
    }
</script>

</body>
</html>
