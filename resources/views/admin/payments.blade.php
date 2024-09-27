@php use Illuminate\Support\Facades\DB; @endphp
    <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Page</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            color: #333;
            background-image: url("{{ asset('images/landing_background.png') }}");
        }

        .container {
            display: flex;
            flex-direction: row;
            justify-content: flex-start;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            padding: 20px;
            width: auto; /* Allow the container to expand */
            min-width: 1000px; /* Set a minimum width for the container */
            box-sizing: border-box;
            overflow-x: auto; /* Allow horizontal scrolling if needed */
        }

        .section {
            flex: 1;
            margin: 0 10px;
            position: relative;
        }

        .section:not(:last-child)::after {
            content: '';
            position: absolute;
            right: -15px;
            top: 0;
            width: 1px;
            height: 100%;
            background-color: #ddd;
        }

        .section h2 {
            text-align: center;
            color: #007BFF;
            font-size: 18px;
        }

        .waiters-table, .orders-table, .payments-table {
            width: 100%;
            border-collapse: collapse;
            cursor: pointer;
        }

        .waiters-table {
            width: 20%; /* Percentage-based width for flexibility */
            min-width: 200px; /* Minimum width for the waiters' table */
            table-layout: fixed;
        }

        .waiters-table tbody, .orders-table tbody {
            display: block;
            max-height: 300px;
            overflow-y: auto;
        }

        .waiters-table thead, .waiters-table tbody tr,
        .orders-table thead, .orders-table tbody tr {
            display: table;
            width: 100%;
            table-layout: fixed;
        }

        .waiters-table th, .waiters-table td,
        .orders-table th, .orders-table td,
        .payments-table th, .payments-table td {
            border: 1px solid #ddd;
            text-align: left;
            padding: 8px;
            white-space: nowrap;
        }

        .waiters-table th, .orders-table th, .payments-table th {
            background-color: #007BFF;
            color: #fff;
        }

        .waiters-table td, .orders-table td, .payments-table td {
            background-color: #f9f9f9;
        }

        .orders-table {
            width: 45%; /* Flexible width for the orders table */
            min-width: 350px; /* Minimum width for the orders table */
            border-collapse: collapse;
            table-layout: auto;
        }

        .orders-table th, .orders-table td {
            border: 1px solid #ddd;
            text-align: left;
            padding: 8px;
            min-width: 100px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .orders-table thead, .orders-table tbody, .orders-table tfoot {
            display: table;
            width: 100%;
            table-layout: auto;
        }

        .orders-table tbody {
            max-height: 300px;
            overflow-y: auto;
        }

        .orders-table tbody tr {
            display: table-row;
        }

        .orders-table th {
            background-color: #007BFF;
            color: white;
            position: sticky;
            top: 0;
            z-index: 2;
        }

        .table-responsive {
            width: 100%;
            overflow-x: auto;
        }

        .waiters-table tr:hover td, .orders-table tr:hover td {
            background-color: #f1f1f1;
        }

        .waiters-table tr.selected td, .orders-table tr.selected td {
            background-color: #d1e7ff;
        }

        .form-group {
            margin: 7px 0;
            display: flex;
            flex-direction: column;
        }

        .form-group label {
            padding-right: 5px;
            align-self: center;
            color: #007BFF;
        }

        .form-group input {
            border-radius: 4px;
            border: 1px solid #ddd;
            box-shadow: inset 0 1px 3px rgba(0, 0, 0, 0.1);
            transition: border-color 0.3s;
        }

        .form-group input:focus {
            border-color: #007BFF;
            outline: none;
        }

        .totals-group {
            margin: 15px 0;
        }

        .totals-group label {
            display: block;
            color: #007BFF;
        }

        .totals-group input {
            width: 100%;
            border-radius: 4px;
            border: 1px solid #ddd;
            box-shadow: inset 0 1px 3px rgba(0, 0, 0, 0.1);
            transition: border-color 0.3s;
        }

        .totals-group input:focus {
            border-color: #007BFF;
            outline: none;
        }

        .totals-group input[disabled] {
            background-color: #e9ecef;
            cursor: not-allowed;
        }

        .totals-section {
            width: 15%; /* Percentage-based width for the totals section */
            min-width: 200px; /* Minimum width for the totals section */
            padding-left: 10px;
            box-sizing: border-box;
        }

        .save-button {
            display: flex;
            justify-content: center;
        }

        .save-button button {
            padding: 10px 20px;
            font-size: 16px;
            color: #fff;
            background-color: #007BFF;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .save-button button:hover {
            background-color: #0056b3;
        }

        .error {
            color: red;
            margin-top: 10px;
        }

        .today-total {
            text-align: center;
            font-size: 18px;
            color: #28a745;
        }

        .hidden {
            display: none;
        }

        .date-range-filter {
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .date-range-filter input {
            margin: 10px 0;
            border-radius: 4px;
            border: 1px solid #ddd;
            box-shadow: inset 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        .payments-section {
            background-color: white;
            padding: 30px;
            margin-left: 0;
        }

        .parent {
            display: flex;
            flex-direction: column;
            margin-left: 0;
        }

        .modal-header {
            background-color: #007bff;
            color: #fff;
        }

        .modal-footer .btn-secondary {
            background-color: #6c757d;
        }

        .modal-footer .btn-danger {
            background-color: #dc3545;
        }

        .modal-footer .btn-danger:hover, .modal-footer .btn-secondary:hover {
            opacity: 0.8;
        }

        @media (min-width: 768px) {
            .container {
                flex-direction: row;
            }

            .date-range-filter {
                flex-direction: row;
            }

            .date-range-filter input {
                margin: 0 10px;
            }

            .parent {
                flex-direction: row;
                margin-left: 300px;
            }

            .payments-section {
                margin-left: 290px;
            }
        }

        .table-responsive {
            overflow-x: auto;
        }

        /* Ensure the sidebar is above other elements */
        .sidebar {
            z-index: 1000;
        }

        /* Make the orders table scrollable after 10 rows */
        .orders-table tbody {
            display: block;
            max-height: 280px;
            overflow-y: auto;
        }

        .orders-table thead, .orders-table tbody tr, .orders-table tfoot {
            display: table;
            width: 100%;
            table-layout: auto;
        }
    </style>

</head>
<body>
@include('admin.utils.header')
@include('admin.utils.sidebar')

<div class="parent">
    <div class="container">
        <div class="section">
            <h2>Waiters List</h2>
            <table class="waiters-table" id="waitersTable">
                <thead>
                <tr>
                    <th>First Name</th>
                    <th>Last Name</th>
                </tr>
                </thead>
                <tbody>
                @foreach($waiters as $waiter)
                    <tr data-waiter-id="{{ $waiter->id }}">
                        <td>{{ $waiter->first_name }}</td>
                        <td>{{ $waiter->last_name }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <div class="section">
            <h2>Receive Payment</h2>
            <div class="today-total">
                <label for="todayTotal">Today's Total: </label>
                <input type="text" id="todayTotal" value="ETB 0.00" disabled>
            </div>
            <form id="paymentForm" action="{{ route('pay') }}" method="post">
                @csrf
                <input type="hidden" id="waiterId" name="waiter_id" value="{{ old('waiter_id') }}">
                <div class="form-group">
                    <label for="cash">Cash</label>
                    <input type="text" id="cash" name="cash" value="{{ old('cash') }}">
                </div>
                <div class="form-group">
                    <label for="bank">Bank</label>
                    <input type="text" id="bank" name="bank" value="{{ old('bank') }}">
                </div>
                <div class="form-group">
                    <label for="returned">Returned</label>
                    <input type="text" id="returned" name="returned" value="{{ old('returned') }}">
                </div>
                <div class="form-group">
                    <label for="outcome">Expenses</label>
                    <input type="text" id="outcome" name="outcome" value="{{ old('outcome') }}">
                </div>
                <div class="form-group">
                    <label for="remaining">Remaining</label>
                    <input type="text" id="remaining" name="remaining" value="{{ old('remaining') }}" readonly>
                </div>
                <div class="save-button">
                    <button type="submit">Save</button>
                </div>

                @if(session('success'))
                    <p style="color: green">{{ session('success') }}</p>
                @endif
                @if($errors->any())
                    <div class="error">
                        <ul>
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </form>
        </div>
        <div class="section hidden" id="ordersSection">
            <h2>This Day Orders</h2>
            <label for="date">Date</label>
            <input type="date" id="date" name="date" value="{{ old('date', now()->toDateString()) }}">
            <table class="orders-table" id="ordersTable">
                <thead>
                <tr>
                    <th>Item</th>
                    <th>Quantity</th>
                    <th>Price</th>
                    <th>Total</th>
                </tr>
                </thead>
                <tbody>
                <!-- Orders will be populated here by JavaScript -->
                </tbody>
                <tfoot>
                <tr>
                    <td colspan="4">Total Amount for this day: ETB</td>
                    <td id="ordersTotal"> </td>
                </tfoot>
            </table>
        </div>
        <div class="section">
            <h2>Totals</h2>
            <div class="totals-group">
                <label for="total-cash">Total Cash</label>
                <input type="text" id="total-cash" disabled>
            </div>
            <div class="totals-group">
                <label for="total-bank">Total Bank</label>
                <input type="text" id="total-bank" disabled>
            </div>
            <div class="totals-group">
                <label for="total-returned">Total returned</label>
                <input type="text" id="total-returned" disabled>
            </div>
            <div class="totals-group">
                <label for="total-outcome">Total Expenses</label>
                <input type="text" id="total-outcome" disabled>
            </div>
            <div class="totals-group">
                <label for="total-remaining">Total Remaining</label>
                <input type="text" id="total-remaining" disabled>
            </div>
            <div class="totals-group">
                <label for="all-total">All Total</label>
                <input type="text" id="all-total" disabled>
            </div>
        </div>
    </div>
</div>


<div class="payments-section">
    <p style="text-align: center; font-weight: bold">All Payments</p>
    <div class="date-range-filter">
        <label for="referenceSearch">Search by Reference:</label>
        <input type="text" id="referenceSearch" placeholder="Enter reference...">
        <label for="startDate">Start Date:</label>
        <input type="date" id="startDate">
        <label for="endDate">End Date:</label>
        <input type="date" id="endDate">
        <button id="filterButton">Filter</button>
    </div>
    <div class="table-responsive">
        <table class="payments-table" id="paymentsTable">
            <thead>
            <tr>
                <th>REF</th>
                <th>Waiter</th>
                <th>Date</th>
                <th>Cash</th>
                <th>Bank</th>
                <th>Returned</th>
                <th>Expenses</th>
                <th>Remaining</th>
                <th>Actions</th>
            </tr>
            </thead>
            <tbody>
            @foreach($allPayments as $payment)
                @php
                    $waiter = DB::table('employees')
                    ->where('id', $payment->waiter_id)
                    ->first();
                @endphp
                <tr>
                    <td>{{ $payment->id }}</td>
                    <td>{{ $waiter->username }}</td>
                    <td>{{ $payment->date }}</td>
                    <td>{{ $payment->cash }}</td>
                    <td>{{ $payment->bank }}</td>
                    <td>{{ $payment->returned }}</td>
                    <td>{{ $payment->outcome }}</td>
                    <td>{{ $payment->unpaid }}</td>
                    <td>
                        <button class="btn btn-warning edit-button" data-bs-toggle="modal" data-bs-target="#editTagModal"
                                data-id="{{ $payment->id }}" data-cash="{{ $payment->cash }}"
                                data-bank="{{ $payment->bank }}" data-returned="{{ $payment->returned }}"
                                data-outcome="{{ $payment->outcome }}" data-remaining="{{ $payment->unpaid }}">Edit
                        </button>
                        <button class="btn btn-danger delete-button" data-bs-toggle="modal"
                                data-bs-target="#confirmDeleteModal" data-id="{{ $payment->id }}">Delete
                        </button>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>


<div class="modal fade" id="editTagModal" tabindex="-1" aria-labelledby="editTagModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editTagModalLabel">Edit Payment</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="editForm" action="" method="POST">
                    @csrf
                    @method('PUT')
                    <input type="hidden" id="paymentId" name="payment_id">
                    <div class="mb-3">
                        <label for="editCash" class="form-label">Cash</label>
                        <input type="text" class="form-control" id="editCash" name="cash" required>
                    </div>
                    <div class="mb-3">
                        <label for="editBank" class="form-label">Bank</label>
                        <input type="text" class="form-control" id="editBank" name="bank" required>
                    </div>
                    <div class="mb-3">
                        <label for="editReturned" class="form-label">Returned</label>
                        <input type="text" class="form-control" id="editReturned" name="returned" required>
                    </div>
                    <div class="mb-3">
                        <label for="editOutcome" class="form-label">Outcome</label>
                        <input type="text" class="form-control" id="editOutcome" name="outcome" required>
                    </div>
                    <div class="mb-3">
                        <label for="editRemaining" class="form-label">Remaining</label>
                        <input type="text" class="form-control" id="editRemaining" name="remaining" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                </form>
            </div>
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
                Are you sure you want to delete this payment?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form id="deleteForm" method="POST">
                    @csrf
                    @method('DELETE')
                    <input type="hidden" id="deletePaymentId" name="payment_id">
                    <button type="submit" class="btn btn-danger">DELETE</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap JS and Popper.js -->
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>

<script>

    document.addEventListener('DOMContentLoaded', function () {
        const waitersTable = document.getElementById('waitersTable');
        let selectedRow = null;

        const totals = {
            cash: document.getElementById('total-cash'),
            bank: document.getElementById('total-bank'),
            returned: document.getElementById('total-returned'),
            outcome: document.getElementById('total-outcome'),
            remaining: document.getElementById('total-remaining'),
            allTotal: document.getElementById('all-total')
        };

        const allPayments = @json($allPayments);

        function calculateAllWaitersTotals() {
            let totalCash = 0, totalBank = 0, totalReturned = 0, totalOutcome = 0, totalRemaining = 0, allTotal = 0;

            allPayments.forEach(payment => {
                totalCash += parseFloat(payment.cash) || 0;
                totalBank += parseFloat(payment.bank) || 0;
                totalReturned += parseFloat(payment.returned) || 0;
                totalOutcome += parseFloat(payment.outcome) || 0;
                totalRemaining += parseFloat(payment.unpaid) || 0;
            });

            allTotal = totalCash + totalBank + totalReturned + totalOutcome + totalRemaining;

            totals.cash.value = totalCash.toFixed(2);
            totals.bank.value = totalBank.toFixed(2);
            totals.returned.value = totalReturned.toFixed(2);
            totals.outcome.value = totalOutcome.toFixed(2);
            totals.remaining.value = totalRemaining.toFixed(2);
            totals.allTotal.value = allTotal.toFixed(2);
        }

        waitersTable.addEventListener('click', function (event) {
            const row = event.target.closest('tr');
            if (!row) return;

            if (selectedRow === row) {
                selectedRow.classList.remove('selected');
                selectedRow = null;
                document.getElementById('waiterId').value = '';
                document.getElementById('todayTotal').value = 'ETB 0.00';
                ordersSection.classList.add('hidden');
                resetPaymentsTable();
                toggleEditDeleteButtons(true);
                calculateAllWaitersTotals(); // Recalculate totals when deselecting a waiter
                return;
            }

            if (selectedRow) {
                selectedRow.classList.remove('selected');
            }

            selectedRow = row;
            selectedRow.classList.add('selected');

            const waiterId = row.dataset.waiterId;
            document.getElementById('waiterId').value = waiterId;

            const todayTotal = parseFloat(todayTotals[waiterId]) || 0;
            document.getElementById('todayTotal').value = `ETB ${todayTotal.toFixed(2)}`;

            filterPaymentsByWaiter(waiterId);

            const payments = paymentsByWaiter[waiterId] || [];

            let totalCash = 0, totalBank = 0, totalReturned = 0, totalOutcome = 0, totalRemaining = 0, allTotal = 0;

            payments.forEach(payment => {
                totalCash += parseFloat(payment.cash) || 0;
                totalBank += parseFloat(payment.bank) || 0;
                totalReturned += parseFloat(payment.returned) || 0;
                totalOutcome += parseFloat(payment.outcome) || 0;
                totalRemaining += parseFloat(payment.unpaid) || 0;
            });

            allTotal = totalCash + totalBank + totalReturned + totalOutcome + totalRemaining;

            totals.cash.value = totalCash.toFixed(2);
            totals.bank.value = totalBank.toFixed(2);
            totals.returned.value = totalReturned.toFixed(2);
            totals.outcome.value = totalOutcome.toFixed(2);
            totals.remaining.value = totalRemaining.toFixed(2);
            totals.allTotal.value = allTotal.toFixed(2);

            document.getElementById('returned').value = '';

            updateRemaining(todayTotal);

            const ordersTableBody = document.getElementById('ordersTable').querySelector('tbody');
            ordersTableBody.innerHTML = '';
            const orders = ordersByWaiter[waiterId] || [];
            orders.forEach(order => {
                const row = document.createElement('tr');
                row.innerHTML = `
                <td>${order.id}</td>
                <td>${order.item}</td>
                <td>${order.quantity}</td>
                <td>${order.price}</td>
                <td>${(order.quantity * order.price).toFixed(2)}</td>
            `;
                ordersTableBody.appendChild(row);
            });

            ordersSection.classList.remove('hidden');
            toggleEditDeleteButtons(false);
        });

        calculateAllWaitersTotals();
    });

    // Search by reference input
    document.getElementById('referenceSearch').addEventListener('input', filterByReference);

    function filterByReference() {
        const referenceSearch = this.value; // Get the input as a string
        const table = document.getElementById('paymentsTable');
        const rows = table.getElementsByTagName('tbody')[0].getElementsByTagName('tr');

        for (let i = 0; i < rows.length; i++) {
            const row = rows[i];
            const reference = row.cells[0].textContent; // Get the reference from the table as a string

            // Check if the reference contains the input value (case insensitive)
            const matchesReference = reference.includes(referenceSearch); // Allow empty input to show all

            if (matchesReference) {
                row.style.display = ''; // Show row
            } else {
                row.style.display = 'none'; // Hide row
            }
        }
    }

    // Date range filter functionality
    document.getElementById('startDate').addEventListener('change', filterByDate);
    document.getElementById('endDate').addEventListener('change', filterByDate);

    function filterByDate() {
        const startDate = new Date(document.getElementById('startDate').value);
        const endDate = new Date(document.getElementById('endDate').value);
        const table = document.getElementById('paymentsTable');
        const rows = table.getElementsByTagName('tbody')[0].getElementsByTagName('tr');

        for (let i = 0; i < rows.length; i++) {
            const row = rows[i];
            const date = new Date(row.cells[2].textContent); // Get the date from the table

            // Check if the date is within the range
            const matchesDate = (!startDate || date >= startDate) && (!endDate || date <= endDate);

            if (matchesDate) {
                row.style.display = ''; // Show row
            } else {
                row.style.display = 'none'; // Hide row
            }
        }
    }

    const deleteButtons = document.querySelectorAll('.delete-button');
    const deleteForm = document.getElementById('deleteForm');

    deleteButtons.forEach(button => {
        button.addEventListener('click', function () {
            const paymentId = button.getAttribute('data-id');
            deleteForm.action = `/delete-payment/${paymentId}`;
        });
    });

    document.addEventListener('DOMContentLoaded', function () {
        const waitersTable = document.getElementById('waitersTable');
        let selectedRow = null;

        const totals = {
            cash: document.getElementById('total-cash'),
            bank: document.getElementById('total-bank'),
            returned: document.getElementById('total-returned'),
            outcome: document.getElementById('total-outcome'),
            remaining: document.getElementById('total-remaining'),
            allTotal: document.getElementById('all-total')
        };

        const ordersSection = document.getElementById('ordersSection');
        const ordersTotalElement = document.getElementById('ordersTotal');
        const dateInput = document.getElementById('date');

        const todayTotals = @json($todayTotals);
        const paymentsByWaiter = @json($paymentsByWaiter);
        const ordersByWaiter = @json($ordersByWaiter);
        const allPayments = @json($allPayments);
        const waiters = @json($waiters);

        function resetDateToToday() {
            const today = new Date().toISOString().split('T')[0];
            dateInput.value = today;
        }

        function calculatePendingTotal(waiterId) {
            const orders = ordersByWaiter[waiterId] || [];
            return orders.reduce((total, order) => {
                if (order.payment_status === 'pending') {
                    return total + (order.quantity * order.price);
                }
                return total;
            }, 0);
        }

        waitersTable.addEventListener('click', function (event) {
            const row = event.target.closest('tr');
            if (!row) return;

            if (selectedRow === row) {
                selectedRow.classList.remove('selected');
                selectedRow = null;
                document.getElementById('waiterId').value = '';
                document.getElementById('todayTotal').value = 'ETB 0.00';
                ordersSection.classList.add('hidden');
                resetPaymentsTable();
                toggleEditDeleteButtons(true);
                resetDateToToday();
                return;
            }

            if (selectedRow) {
                selectedRow.classList.remove('selected');
            }

            selectedRow = row;
            selectedRow.classList.add('selected');

            const waiterId = row.dataset.waiterId;
            document.getElementById('waiterId').value = waiterId;

            const pendingTotal = calculatePendingTotal(waiterId);
            document.getElementById('todayTotal').value = `ETB ${pendingTotal.toFixed(2)}`;

            filterPaymentsByWaiter(waiterId);

            const payments = paymentsByWaiter[waiterId] || [];

            let totalCash = 0, totalBank = 0, totalReturned = 0, totalOutcome = 0, totalRemaining = 0, allTotal = 0;

            payments.forEach(payment => {
                totalCash += parseFloat(payment.cash) || 0;
                totalBank += parseFloat(payment.bank) || 0;
                totalReturned += parseFloat(payment.returned) || 0;
                totalOutcome += parseFloat(payment.outcome) || 0;
                totalRemaining += parseFloat(payment.unpaid) || 0;
            });

            allTotal = totalCash + totalBank + totalReturned + totalOutcome + totalRemaining;

            totals.cash.value = totalCash.toFixed(2);
            totals.bank.value = totalBank.toFixed(2);
            totals.returned.value = totalReturned.toFixed(2);
            totals.outcome.value = totalOutcome.toFixed(2);
            totals.remaining.value = totalRemaining.toFixed(2);
            totals.allTotal.value = allTotal.toFixed(2);

            document.getElementById('returned').value = '';

            updateRemaining(pendingTotal);

            const ordersTableBody = document.getElementById('ordersTable').querySelector('tbody');
            ordersTableBody.innerHTML = '';
            const orders = ordersByWaiter[waiterId] || [];
            let ordersTotal = 0;
            orders.forEach(order => {
                const row = document.createElement('tr');
                const orderTotal = order.quantity * order.price;
                ordersTotal += orderTotal;
                row.innerHTML = `
                <td>${order.id}</td>
                <td>${order.item}</td>
                <td>${order.quantity}</td>
                <td>${order.price}</td>
                <td>${orderTotal.toFixed(2)}</td>
            `;
                ordersTableBody.appendChild(row);
            });

            ordersTotalElement.textContent = `ETB ${ordersTotal.toFixed(2)}`;
            ordersSection.classList.remove('hidden');
            toggleEditDeleteButtons(false);
            resetDateToToday();
        });

        function toggleEditDeleteButtons(show) {
            const editButtons = document.querySelectorAll('.edit-button');
            const deleteButtons = document.querySelectorAll('.delete-button');
            editButtons.forEach(button => {
                button.style.display = show ? 'inline-block' : 'none';
            });
            deleteButtons.forEach(button => {
                button.style.display = show ? 'inline-block' : 'none';
            });
        }

        function resetPaymentsTable() {
            const paymentsTableBody = document.getElementById('paymentsTable').querySelector('tbody');
            paymentsTableBody.innerHTML = '';
            allPayments.forEach(payment => {
                const waiter = waiters.find(w => w.id == payment.waiter_id);
                const waiterName = `${waiter.first_name} ${waiter.last_name}`;
                const row = document.createElement('tr');
                row.innerHTML = `
                <td>${payment.id}</td>
                <td>${waiterName}</td>
                <td>${payment.date}</td>
                <td>${payment.cash}</td>
                <td>${payment.bank}</td>
                <td>${payment.returned}</td>
                <td>${payment.outcome}</td>
                <td>${payment.unpaid}</td>
                <td>
                    <button class="btn btn-warning edit-button" data-bs-toggle="modal" data-bs-target="#editTagModal" data-id="${payment.id}" data-cash="${payment.cash}" data-bank="${payment.bank}" data-returned="${payment.returned}" data-outcome="${payment.outcome}" data-remaining="${payment.unpaid}">Edit</button>
                    <button class="btn btn-danger delete-button" data-bs-toggle="modal" data-bs-target="#confirmDeleteModal" data-id="${payment.id}">Delete</button>
                </td>
            `;
                paymentsTableBody.appendChild(row);
            });
        }

        function filterPaymentsByWaiter(waiterId) {
            const paymentsTableBody = document.getElementById('paymentsTable').querySelector('tbody');
            paymentsTableBody.innerHTML = '';
            const filteredPayments = allPayments.filter(payment => payment.waiter_id == waiterId);
            filteredPayments.forEach(payment => {
                const waiter = waiters.find(w => w.id == waiterId);
                const waiterName = `${waiter.first_name} ${waiter.last_name}`;
                const row = document.createElement('tr');
                row.innerHTML = `
                <td>${payment.id}</td>
                <td>${waiterName}</td>
                <td>${payment.date}</td>
                <td>${payment.cash}</td>
                <td>${payment.bank}</td>
                <td>${payment.returned}</td>
                <td>${payment.outcome}</td>
                <td>${payment.unpaid}</td>
                <td>
                    <button class="btn btn-warning edit-button" data-bs-toggle="modal" data-bs-target="#editTagModal" data-id="${payment.id}" data-cash="${payment.cash}" data-bank="${payment.bank}" data-returned="${payment.returned}" data-outcome="${payment.outcome}" data-remaining="${payment.unpaid}">Edit</button>
                    <button class="btn btn-danger delete-button" data-bs-toggle="modal" data-bs-target="#confirmDeleteModal" data-id="${payment.id}">Delete</button>
                </td>
            `;
                paymentsTableBody.appendChild(row);
            });
        }

        function updateRemaining(pendingTotal) {
            const cash = parseFloat(document.getElementById('cash').value) || 0;
            const bank = parseFloat(document.getElementById('bank').value) || 0;
            const returned = parseFloat(document.getElementById('returned').value) || 0;
            const outcome = parseFloat(document.getElementById('outcome').value) || 0;
            const totalReceived = cash + bank + returned;
            const remaining = pendingTotal - (totalReceived + outcome);
            document.getElementById('remaining').value = remaining.toFixed(2);
        }
    });

    document.addEventListener('DOMContentLoaded', function () {
        const waitersTable = document.getElementById('waitersTable');
        let selectedRow = null;

        const totals = {
            cash: document.getElementById('total-cash'),
            bank: document.getElementById('total-bank'),
            returned: document.getElementById('total-returned'),
            outcome: document.getElementById('total-outcome'),
            remaining: document.getElementById('total-remaining'),
            allTotal: document.getElementById('all-total')
        };

        const saveButton = document.querySelector('.save-button button');
        const errorElement = document.createElement('div');
        errorElement.className = 'error';
        errorElement.style.display = 'none';
        document.querySelector('.save-button').appendChild(errorElement);

        const todayTotals = @json($todayTotals);
        const paymentsByWaiter = @json($paymentsByWaiter);
        const ordersByWaiter = @json($ordersByWaiter);
        const allPayments = @json($allPayments);
        const waiters = @json($waiters);

        const ordersSection = document.getElementById('ordersSection');

        function resetPaymentsTable() {
            const paymentsTableBody = document.getElementById('paymentsTable').querySelector('tbody');
            paymentsTableBody.innerHTML = '';  // Clear previous rows

            allPayments.forEach(payment => {
                const waiter = waiters.find(w => w.id == payment.waiter_id);  // Find the waiter object by ID
                const waiterName = `${waiter.first_name} ${waiter.last_name}`;  // Construct the full name

                const row = document.createElement('tr');
                row.innerHTML = `
                <td>${payment.id}</td>
                <td>${waiterName}</td>
                <td>${payment.date}</td>
                <td>${payment.cash}</td>
                <td>${payment.bank}</td>
                <td>${payment.returned}</td>
                <td>${payment.outcome}</td>
                <td>${payment.unpaid}</td>
                <td>
                    <button class="btn btn-warning edit-button" data-bs-toggle="modal" data-bs-target="#editTagModal" data-id="${payment.id}" data-cash="${payment.cash}" data-bank="${payment.bank}" data-returned="${payment.returned}" data-outcome="${payment.outcome}" data-remaining="${payment.unpaid}">Edit</button>
                    <button class="btn btn-danger delete-button" data-bs-toggle="modal" data-bs-target="#confirmDeleteModal" data-id="${payment.id}">Delete</button>
            `;
                paymentsTableBody.appendChild(row);
            });
        }

        waitersTable.addEventListener('click', function (event) {
            const row = event.target.closest('tr');
            if (!row) return;

            // Toggle selection for the clicked row
            if (selectedRow === row) {
                selectedRow.classList.remove('selected');
                selectedRow = null;  // Deselect
                document.getElementById('waiterId').value = '';  // Clear waiter ID
                document.getElementById('todayTotal').value = 'ETB 0.00';  // Reset today's total
                ordersSection.classList.add('hidden');  // Hide orders section
                resetPaymentsTable(); // Show all payments
                // Show all buttons again when no waiter is selected
                toggleEditDeleteButtons(true);
                return;  // Exit the function
            }

            // Deselect the previous row if it exists
            if (selectedRow) {
                selectedRow.classList.remove('selected');
            }

            selectedRow = row;
            selectedRow.classList.add('selected');

            const waiterId = row.dataset.waiterId;
            document.getElementById('waiterId').value = waiterId;

            // Update today's total
            const todayTotal = parseFloat(todayTotals[waiterId]) || 0;
            document.getElementById('todayTotal').value = `ETB ${todayTotal.toFixed(2)}`;

            // Filter the payments table by the selected waiter
            filterPaymentsByWaiter(waiterId);

            // Update payment totals
            const payments = paymentsByWaiter[waiterId] || [];

            let totalCash = 0, totalBank = 0, totalReturned = 0, totalOutcome = 0, totalRemaining = 0, allTotal = 0;

            payments.forEach(payment => {
                totalCash += parseFloat(payment.cash) || 0;
                totalBank += parseFloat(payment.bank) || 0;
                totalReturned += parseFloat(payment.returned) || 0;
                totalOutcome += parseFloat(payment.outcome) || 0;
                totalRemaining += parseFloat(payment.unpaid) || 0;  // Add this line to accumulate remaining
            });

            allTotal = totalCash + totalBank + totalReturned + totalOutcome + totalRemaining;  // Include totalRemaining

            totals.cash.value = totalCash.toFixed(2);
            totals.bank.value = totalBank.toFixed(2);
            totals.returned.value = totalReturned.toFixed(2);
            totals.outcome.value = totalOutcome.toFixed(2);
            totals.remaining.value = totalRemaining.toFixed(2);
            totals.allTotal.value = allTotal.toFixed(2);

            // Clear the returned input field
            document.getElementById('returned').value = '';

            updateRemaining(todayTotal);  // Calculate remaining when waiter is selected

            // Populate today's orders table
            const ordersTableBody = document.getElementById('ordersTable').querySelector('tbody');
            ordersTableBody.innerHTML = ''; // Clear previous orders
            const orders = ordersByWaiter[waiterId] || [];
            orders.forEach(order => {
                const row = document.createElement('tr');
                row.innerHTML = `
                <td class="item-name">${order.item}</td>
                <td>${order.quantity}</td>
                <td>${order.price}</td>
                <td>${(order.quantity * order.price).toFixed(2)}</td>
            `;
                ordersTableBody.appendChild(row);
            });

            // Show the orders section
            ordersSection.classList.remove('hidden');

            // Hide edit and delete buttons when a waiter is selected
            toggleEditDeleteButtons(false);
        });

        function toggleEditDeleteButtons(show) {
            editButtons.forEach(button => {
                button.style.display = show ? 'inline-block' : 'none';
            });

            deleteButtons.forEach(button => {
                button.style.display = show ? 'inline-block' : 'none';
            });
        }

        // Update the remaining field whenever cash, bank, returned, or outcome changes
        ['cash', 'bank', 'returned', 'outcome'].forEach(id => {
            document.getElementById(id).addEventListener('input', () => {
                if (selectedRow) {
                    const todayTotal = parseFloat(todayTotals[selectedRow.dataset.waiterId]) || 0;
                    updateRemaining(todayTotal);
                }
            });
        });

        function filterPaymentsByWaiter(waiterId) {
            const paymentsTableBody = document.getElementById('paymentsTable').querySelector('tbody');
            paymentsTableBody.innerHTML = '';  // Clear previous rows

            const filteredPayments = allPayments.filter(payment => payment.waiter_id == waiterId);
            filteredPayments.forEach(payment => {
                const waiter = waiters.find(w => w.id == waiterId);  // Find the waiter object by ID
                const waiterName = `${waiter.first_name} ${waiter.last_name}`;  // Construct the full name

                const row = document.createElement('tr');
                row.innerHTML = `
                <td>${payment.id}</td>
                <td>${waiterName}</td>
                <td>${payment.date}</td>
                <td>${payment.cash}</td>
                <td>${payment.bank}</td>
                <td>${payment.returned}</td>
                <td>${payment.outcome}</td>
                <td>${payment.unpaid}</td>
                <td>
                    <button class="btn btn-warning edit-button" data-bs-toggle="modal" data-bs-target="#editTagModal" data-id="${payment.id}" data-cash="${payment.cash}" data-bank="${payment.bank}" data-returned="${payment.returned}" data-outcome="${payment.outcome}" data-remaining="${payment.unpaid}">Edit</button>
                    <button class="btn btn-danger delete-button" data-bs-toggle="modal" data-bs-target="#confirmDeleteModal" data-id="${payment.id}">Delete</button>
            `;
                paymentsTableBody.appendChild(row);
            });
        }

        function updateRemaining(todayTotal) {
            const cash = parseFloat(document.getElementById('cash').value) || 0;
            const bank = parseFloat(document.getElementById('bank').value) || 0;
            const returned = parseFloat(document.getElementById('returned').value) || 0;
            const outcome = parseFloat(document.getElementById('outcome').value) || 0;

            const totalReceived = cash + bank + returned;
            const remaining = todayTotal - (totalReceived + outcome);
            document.getElementById('remaining').value = remaining.toFixed(2);
        }
    });

    document.addEventListener('DOMContentLoaded', function () {
        const paymentForm = document.getElementById('paymentForm');
        const waiterIdInput = document.getElementById('waiterId');
        const remainingInput = document.getElementById('remaining');

        // Select waiter row
        const waiterRows = document.querySelectorAll('#waitersTable tbody tr');
        waiterRows.forEach(row => {
            row.addEventListener('click', function () {
                waiterRows.forEach(r => r.classList.remove('selected'));
                row.classList.add('selected');
                waiterIdInput.value = row.getAttribute('data-waiter-id');
            });
        });

        // Form submission event
        paymentForm.addEventListener('submit', function (event) {
            let errorMessage = '';

            // Check if a waiter is selected
            if (!waiterIdInput.value) {
                errorMessage += 'Please select a waiter.\n';
            }

            // Check if remaining value is less than zero
            const remainingValue = parseFloat(remainingInput.value);
            if (!isNaN(remainingValue) && remainingValue < 0) {
                errorMessage += 'Remaining amount cannot be less than zero.\n';
            }

            // If there's any error, prevent form submission and show error messages
            if (errorMessage) {
                event.preventDefault();
                displayError(errorMessage);
            }
        });

        function displayError(message) {
            const errorContainer = document.createElement('div');
            errorContainer.className = 'error';
            errorContainer.textContent = message;
            paymentForm.prepend(errorContainer);

            // Remove the error message after 10 seconds
            setTimeout(() => {
                if (errorContainer) {
                    errorContainer.remove();
                }
            }, 10000);
        }
    });

    document.addEventListener('DOMContentLoaded', function () {
        // Select all inputs where only numbers should be allowed
        const numberInputs = document.querySelectorAll('input[type="text"][id="cash"], input[type="text"][id="bank"], input[type="text"][id="returned"], input[type="text"][id="outcome"], input[type="text"][id="remaining"]');

        numberInputs.forEach(input => {
            input.addEventListener('input', function (e) {
                // Remove any non-numeric characters
                this.value = this.value.replace(/[^0-9.]/g, '');
            });
        });
    });


    document.addEventListener('DOMContentLoaded', function () {
        const dateInput = document.getElementById('date');
        const ordersTableBody = document.getElementById('ordersTable').querySelector('tbody');
        const waiterIdInput = document.getElementById('waiterId');

        dateInput.addEventListener('change', function () {
            const selectedDate = dateInput.value;
            const waiterId = waiterIdInput.value;

            if (waiterId) {
                fetchOrdersByDate(waiterId, selectedDate);
            }
        });

        function fetchOrdersByDate(waiterId, date) {
            fetch(`/get-orders-by-date?waiter_id=${waiterId}&date=${date}`)
                .then(response => response.json())
                .then(orders => {
                    ordersTableBody.innerHTML = ''; // Clear previous orders
                    let ordersTotal = 0;

                    orders.forEach(order => {
                        const row = document.createElement('tr');
                        row.innerHTML = `
                        <td class="item-name">${order.item}</td>
                        <td>${order.quantity}</td>
                        <td>${order.price}</td>
                        <td>${(order.quantity * order.price).toFixed(2)}</td>
                    `;
                        ordersTableBody.appendChild(row);
                        ordersTotal += order.quantity * order.price;
                    });

                    document.getElementById('ordersTotal').textContent = `ETB ${ordersTotal.toFixed(2)}`;
                })
                .catch(error => console.error('Error fetching orders:', error));
        }
    });

</script>


</body>
</html>
