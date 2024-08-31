<!-- resources/views/admin/utils/sidebar.blade.php -->
<style>
    .sidebar {
        width: 250px;
        background-color: white;
        height: 100vh;
        padding: 20px;
        position: fixed;
        top: 0;
        left: 0;
        border-right: 1px solid #ddd; /* Border on the right side */
    }

    .sidebar ul {
        list-style-type: none; /* Remove default bullet points */
        padding-left: 0; /* Remove left padding */
        margin: 0; /* Remove margin */
    }

    .sidebar ul ul {
        margin-left: 15px; /* Indent sub-menus */
        margin-top: 5px;
    }

    .sidebar li {
        margin-bottom: 15px; /* Space between items */
    }

    .sidebar li h3 {
        margin-bottom: 5px;
        font-size: 16px;
        color: #333; /* Darker text for headings */
    }

    .sidebar a {
        text-decoration: none;
        color: #007bff; /* Blue link color */
        font-size: 14px;
    }

    .sidebar a.main-link {
        display: block;
        padding: 5px 10px;
        background-color: #e9ecef; /* Light gray background for links */
        border-radius: 5px;
        margin-bottom: 5px;
        font-weight: bold;
        font-size: 16px;
    }

    .sidebar a.main-link:hover, .sidebar a:hover {
        background-color: #bbb; /* Change background color on hover */
        color: #fff; /* White text on hover */
        border-radius: 4px;
    }

    .sidebar h2, .sidebar h3 {
        color: #333;
        margin-bottom: 15px;
    }
</style>

<div class="sidebar">
    <ul>
        <li>
            <a href="{{ route('admin.index') }}" class="main-link"><h3>Dashboard</h3></a>
        </li>
        <li>
            <h3>Waiters</h3>
            <ul>
                <li><a href="{{ route('view-waiters') }}" class="main-link">View all</a></li>
                <li><a href="{{ route('add-waiter') }}" class="main-link">Add</a></li>
            </ul>
        </li>
        <li>
            <h3>Foods</h3>
            <ul>
                <li><a href="{{ route('view-foods') }}" class="main-link">View all</a></li>
                <li><a href="{{ route('add-food') }}" class="main-link">Add</a></li>
            </ul>
        </li>
        <li>
            <a href="{{route('view-payments')}}" class="main-link"><h3>Payments</h3></a>
            <a href="{{route('tags')}}" class="main-link"><h3>Tags</h3></a>
            <a href="{{route('change_employee_password')}}" class="main-link"><h3>Employees Password</h3></a>
            <a href="{{route('chef')}}" class="main-link"><h3>Kitchen Orders</h3></a>
            <a href="{{route('baresta')}}" class="main-link"><h3>Baresta Orders</h3></a>
        </li>
    </ul>
</div>
