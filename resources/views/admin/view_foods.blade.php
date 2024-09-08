<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Food and Drinks List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* General body styles */
        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
            margin: 0;
            background-image: url("{{ asset('images/landing_background.png') }}");
            color: #333;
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
            top: 50px;
            left: 0;
            z-index: 900;
            box-shadow: 2px 0 5px rgba(0, 0, 0, 0.1);
        }

        /* Main content styles */
        .content {
            margin-left: 270px;
            padding: 20px;
            margin-top: 70px;
            color: #333;
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
        }

        .container {
            background-color: white;
            padding: 30px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
            width: 48%;
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }

        h2 {
            text-align: center;
            margin-bottom: 15px;
            font-size: 24px;
        }

        /* Table container styles */
        .table-container {
            flex-grow: 1;
            overflow-y: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background-color: #ffffff;
        }

        th, td {
            padding: 16px;
            border: 1px solid #ccc;
            text-align: center;
            color: #333;
        }

        th {
            background-color: #f0f0f0;
            color: #333;
        }

        .btn {
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
        }

        /* Button styles */
        .btn-edit {
            background-color: grey;
            color: white;
            margin-right: 5px;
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

        /* Ensure form and buttons are on the same line */
        .action-buttons {
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .action-buttons form {
            margin: 0;
            display: inline-block;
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

<!-- Sidebar Section -->
@include('admin.utils.sidebar')

<!-- Main Content Section -->
<div class="content">
    <div class="container">
        <h2>Food List</h2>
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

        <div class="table-container">
            <table>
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
                            <td>
                                @foreach($food->tags as $tag)
                                    <span>{{ $tag->name }}</span>
                                @endforeach
                            </td>
                            <td class="action-buttons">
                                <a href="{{ route('edit-food', $food->id) }}" class="btn btn-edit">Edit</a>
                                <button type="button" class="btn btn-delete" data-bs-toggle="modal"
                                        data-bs-target="#confirmDeleteModal" data-food-id="{{ $food->id }}">DELETE
                                </button>
                            </td>
                        </tr>
                    @endif
                @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="container">
        <h2>Drinks List</h2>
        <div class="table-container">
            <table>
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
                            <td>
                                @foreach($food->tags as $tag)
                                    <span>{{ $tag->name }}</span>
                                @endforeach
                            </td>
                            <td class="action-buttons">
                                <a href="{{ route('edit-food', $food->id) }}" class="btn btn-edit">Edit</a>
                                <button type="button" class="btn btn-delete" data-bs-toggle="modal"
                                        data-bs-target="#confirmDeleteModal" data-food-id="{{ $food->id }}">DELETE
                                </button>
                            </td>
                        </tr>
                    @endif
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
<!-- Delete Confirmation Modal -->
<div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-labelledby="confirmDeleteModalLabel"
     aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="confirmDeleteModalLabel">Confirm Delete</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                Are you sure you want to delete this item?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form id="deleteForm" method="post">
                    @csrf
                    <button type="submit" class="btn btn-danger">DELETE</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const confirmDeleteModal = document.getElementById('confirmDeleteModal');
        confirmDeleteModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            const foodId = button.getAttribute('data-food-id');
            const deleteForm = document.getElementById('deleteForm');

            // Set the form action to the correct route with the food ID
            deleteForm.setAttribute('action', `delete-food/${foodId}`);
        });
    });
</script>

</body>
</html>
