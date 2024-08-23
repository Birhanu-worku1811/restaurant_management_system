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
            padding: 20px;
            color: #333;
            background-image: url("{{ asset('images/landing_background.png') }}");
        }
        .container {
            display: flex;
            justify-content: space-between;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            padding: 20px;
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
            margin-bottom: 20px;
            font-size: 24px;
        }
        .waiters-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            cursor: pointer;
        }
        .waiters-table th, .waiters-table td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }
        .waiters-table th {
            background-color: #007BFF;
            color: #fff;
            font-weight: bold;
        }
        .waiters-table td {
            background-color: #f9f9f9;
        }
        .waiters-table tr:hover td {
            background-color: #f1f1f1;
        }
        .waiters-table tr.selected td {
            background-color: #d1e7ff;
        }
        .form-group {
            margin: 10px 0;
            display: flex;
        }
        .form-group label {
            flex: 1;
            padding-right: 5px;
            align-self: center;
            color: #007BFF;
            font-weight: bold;
        }
        .form-group input {
            flex: 2;
            padding: 10px;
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
            margin-bottom: 5px;
            color: #007BFF;
            font-weight: bold;
        }
        .totals-group input {
            width: 100%;
            padding: 10px;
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
        .save-button {
            display: flex;
            justify-content: center;
            margin-top: 20px;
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
            margin-top: 20px;
            font-size: 18px;
            color: #28a745;
        }
    </style>
</head>
<body>
@include('admin.utils.header')
@include('admin.utils.sidebar')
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
        <div class="today-total" id="todayTotal">Today's Total: ETB 0.00</div>
        <form id="paymentForm" action="{{ route('pay') }}" method="post">
            @csrf
            <input type="hidden" id="waiterId" name="waiter_id">
            <div class="form-group">
                <label for="date">Date</label>
                <input type="date" id="date" name="date" value="{{ today() }}">
            </div>
            <div class="form-group">
                <label for="cash">Cash</label>
                <input type="text" id="cash" name="cash">
            </div>
            <div class="form-group">
                <label for="bank">Bank</label>
                <input type="text" id="bank" name="bank">
            </div>
            <div class="form-group">
                <label for="returned">Returned</label>
                <input type="text" id="returned" name="returned" value="" disabled>
            </div>
            <div class="form-group">
                <label for="remaining">Remaining</label>
                <input type="text" id="remaining" name="remaining" disabled>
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
            <label for="total-remaining">Total Remaining</label>
            <input type="text" id="total-remaining" disabled>
        </div>
        <div class="totals-group">
            <label for="all-total">All Total</label>
            <input type="text" id="all-total" disabled>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const waitersTable = document.getElementById('waitersTable');
        let selectedRow = null;

        const totals = {
            cash: document.getElementById('total-cash'),
            bank: document.getElementById('total-bank'),
            returned: document.getElementById('total-returned'),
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
        const cancelledOrdersByWaiter = @json($cancelledOrdersByWaiter); // Added this

        waitersTable.addEventListener('click', function (event) {
            const row = event.target.closest('tr');
            if (!row) return;

            if (selectedRow) {
                selectedRow.classList.remove('selected');
            }

            selectedRow = row;
            selectedRow.classList.add('selected');

            const waiterId = row.dataset.waiterId;
            document.getElementById('waiterId').value = waiterId;

            // Update today's total
            const todayTotal = parseFloat(todayTotals[waiterId]) || 0;
            document.getElementById('todayTotal').textContent = `Today's Total: ETB ${todayTotal.toFixed(2)}`;

            // Update payment totals
            const payments = paymentsByWaiter[waiterId] || [];

            let totalCash = 0, totalBank = 0, totalReturned = 0, totalRemaining = 0, allTotal = 0;

            payments.forEach(payment => {
                totalCash += parseFloat(payment.cash) || 0;
                totalBank += parseFloat(payment.bank) || 0;
                totalReturned += parseFloat(payment.returned) || 0;
            });

            allTotal = totalCash + totalBank + totalReturned + totalRemaining;

            totals.cash.value = totalCash.toFixed(2);
            totals.bank.value = totalBank.toFixed(2);
            totals.returned.value = totalReturned.toFixed(2);
            totals.remaining.value = totalRemaining.toFixed(2);
            totals.allTotal.value = allTotal.toFixed(2);

            // Calculate today's cancelled total for the selected waiter
            const cancelledOrders = cancelledOrdersByWaiter[waiterId] || [];
            const cancelledTotal = cancelledOrders.reduce((sum, order) => {
                return sum + (parseFloat(order.price) * parseFloat(order.quantity));
            }, 0);
            document.getElementById('returned').value = cancelledTotal.toFixed(2);

            updateRemaining(todayTotal);  // Calculate remaining when waiter is selected
        });

        // Update the remaining field whenever cash or bank changes
        ['cash', 'bank'].forEach(id => {
            document.getElementById(id).addEventListener('input', () => {
                if (selectedRow) {
                    const todayTotal = parseFloat(todayTotals[selectedRow.dataset.waiterId]) || 0;
                    updateRemaining(todayTotal);
                }
            });
        });

        function updateRemaining(todayTotal) {
            const cash = parseFloat(document.getElementById('cash').value) || 0;
            const bank = parseFloat(document.getElementById('bank').value) || 0;

            const remaining = todayTotal - (cash + bank);
            document.getElementById('remaining').value = remaining.toFixed(2);

            if (remaining < 0) {
                saveButton.disabled = true;
                errorElement.textContent = 'The total payments exceed today\'s total. Please adjust the amounts.';
                errorElement.style.display = 'block';
            } else if (!selectedRow) {
                saveButton.disabled = true;
                errorElement.textContent = 'Please select a waiter before submitting the form.';
                errorElement.style.display = 'block';
            } else {
                saveButton.disabled = false;
                errorElement.style.display = 'none';
            }
        }

        // Prevent form submission if no waiter is selected
        saveButton.addEventListener('click', function (event) {
            if (!selectedRow) {
                event.preventDefault();
                errorElement.textContent = 'Please select a waiter before submitting the form.';
                errorElement.style.display = 'block';
            }
        });
    });
</script>
</body>
</html>
