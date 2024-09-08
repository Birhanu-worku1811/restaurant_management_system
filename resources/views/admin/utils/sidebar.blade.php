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
        border-right: 1px solid #ddd;
        transition: transform 0.3s ease;
        z-index: 1000; /* Ensure the sidebar is above other elements */
    }

    .sidebar ul {
        list-style-type: none;
        padding-left: 0;
        margin: 0;
    }

    .sidebar ul ul {
        margin-left: 15px;
        margin-top: 5px;
    }

    .sidebar li {
        margin-bottom: 15px;
    }

    .sidebar li h3 {
        margin-bottom: 5px;
        font-size: 16px;
        color: #333;
    }

    .sidebar a {
        text-decoration: none;
        color: #007bff;
        font-size: 14px;
    }

    .sidebar a.main-link {
        display: block;
        padding: 5px 10px;
        background-color: #e9ecef;
        border-radius: 5px;
        margin-bottom: 5px;
        font-weight: bold;
        font-size: 16px;
    }

    .sidebar a.main-link:hover,
    .sidebar a:hover {
        background-color: #bbb;
        color: #fff;
        border-radius: 4px;
    }

    .sidebar h2,
    .sidebar h3 {
        color: #333;
        margin-bottom: 15px;
    }

    /* Hamburger menu button */
    .hamburger {
        display: none;
        position: fixed;
        top: 10px;
        left: 10px;
        background-color: #333;
        color: white;
        border: none;
        padding: 10px;
        font-size: 18px;
        cursor: pointer;
        z-index: 1001;
    }

    @media (max-width: 768px) {
        .sidebar {
            transform: translateX(-100%); /* Hide sidebar by default on mobile */
        }

        .sidebar.open {
            transform: translateX(0); /* Slide sidebar into view */
        }

        .hamburger {
            display: block; /* Show hamburger button on mobile */
        }
    }
</style>

<!-- Hamburger Menu Button -->
<button class="hamburger" id="hamburgerBtn">☰</button>

<div class="sidebar" id="sidebar">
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
            <a href="{{route('view-orders', true)}}" class="main-link"><h3>View Orders</h3></a>
        </li>
    </ul>
</div>

<script>
    document.getElementById('hamburgerBtn').addEventListener('click', function() {
        var sidebar = document.getElementById('sidebar');
        sidebar.classList.toggle('open'); // Toggle the 'open' class to show/hide sidebar
    });
</script>
