@php use Illuminate\Support\Facades\DB; @endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payments — {{ config('app.name', 'Restaurant') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="{{ asset('css/theme.css') }}" rel="stylesheet">
    <style>
        body { background: var(--bg-page); }
        .admin-main { margin-left: 260px; margin-top: 56px; padding: 1.5rem 2rem 2rem; }
        .payments-row { display: flex; flex-wrap: wrap; gap: 1rem; margin-bottom: 2rem; overflow-x: auto; }
        .payments-row .section { flex: 1; min-width: 180px; background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius); padding: 1.25rem; box-shadow: var(--shadow); }
        .payments-row .section h2 { margin: 0 0 1rem; font-size: 1rem; color: var(--text-muted); text-align: center; }
        .payments-row .section.hidden { display: none !important; }
        .waiters-table, .orders-table { width: 100%; border-collapse: collapse; font-size: 0.9rem; }
        .waiters-table th, .waiters-table td, .orders-table th, .orders-table td { padding: 0.6rem 0.75rem; text-align: left; border-bottom: 1px solid var(--border); }
        .waiters-table th, .orders-table th { color: var(--text-muted); font-weight: 600; font-size: 0.75rem; text-transform: uppercase; }
        .waiters-table tbody { max-height: 260px; overflow-y: auto; display: block; }
        .waiters-table thead, .waiters-table tbody tr { display: table; table-layout: fixed; width: 100%; }
        .waiters-table tr { cursor: pointer; }
        .waiters-table tbody tr:hover, .orders-table tbody tr:hover { background: var(--surface-hover); }
        .waiters-table tbody tr.selected { background: var(--accent-muted); }
        .orders-table tbody { max-height: 260px; overflow-y: auto; display: block; }
        .orders-table thead, .orders-table tbody tr, .orders-table tfoot { display: table; table-layout: auto; width: 100%; }
        .today-total { text-align: center; margin-bottom: 1rem; }
        .today-total label { color: var(--text-muted); margin-right: 0.5rem; }
        .today-total input { max-width: 120px; }
        .form-group { margin-bottom: 0.85rem; }
        .form-group label { display: block; font-size: 0.85rem; color: var(--text-muted); margin-bottom: 0.35rem; }
        .form-group .input-theme { width: 100%; }
        .form-group input[readonly] { opacity: 0.9; cursor: default; }
        .totals-group { margin-bottom: 0.75rem; }
        .totals-group label { display: block; font-size: 0.85rem; color: var(--text-muted); margin-bottom: 0.25rem; }
        .totals-group .input-theme { width: 100%; }
        .totals-group input[disabled] { opacity: 0.85; cursor: default; }
        .save-button { margin-top: 1rem; }
        .save-button .btn-theme { width: 100%; }
        .payments-section { background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius); padding: 1.5rem; margin-left: 260px; margin-top: 0; margin-bottom: 2rem; box-shadow: var(--shadow); }
        .payments-section > p { text-align: center; font-weight: 600; margin: 0 0 1rem; }
        .date-range-filter { display: flex; flex-wrap: wrap; gap: 0.75rem; align-items: center; margin-bottom: 1rem; }
        .date-range-filter label { font-size: 0.85rem; color: var(--text-muted); }
        .date-range-filter .input-theme { max-width: 140px; padding: 0.5rem 0.75rem; }
        .date-range-filter .btn-theme { padding: 0.5rem 1rem; }
        .payments-table { width: 100%; border-collapse: collapse; font-size: 0.9rem; }
        .payments-table th, .payments-table td { padding: 0.65rem 0.75rem; text-align: left; border-bottom: 1px solid var(--border); }
        .payments-table th { color: var(--text-muted); font-weight: 600; font-size: 0.75rem; text-transform: uppercase; }
        .payments-table .action-btns { display: flex; gap: 0.5rem; flex-wrap: wrap; }
        .payments-table .btn-theme { padding: 0.35rem 0.6rem; font-size: 0.8rem; }
        .table-responsive { overflow-x: auto; }
        .error { color: var(--danger); margin-top: 0.5rem; font-size: 0.9rem; }
        .flash-success { color: var(--success); margin-bottom: 0.5rem; }
        @media (max-width: 768px) { .admin-main { margin-left: 0; } .payments-section { margin-left: 0; } }
    </style>
</head>
<body>
@include('admin.utils.header')
@include('admin.utils.sidebar')

<div class="admin-main">
    <div class="payments-row">
        <div class="section">
            <h2>Waiters</h2>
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
            <h2>Receive payment</h2>
            <div class="today-total">
                <label for="todayTotal">Today's total</label>
                <input type="text" id="todayTotal" class="input-theme" value="ETB 0.00" disabled>
            </div>
            <form id="paymentForm" action="{{ route('pay') }}" method="post">
                @csrf
                <input type="hidden" id="waiterId" name="waiter_id" value="{{ old('waiter_id') }}">
                <div class="form-group">
                    <label for="cash">Cash</label>
                    <input type="text" id="cash" name="cash" class="input-theme" value="{{ old('cash') }}">
                </div>
                <div class="form-group">
                    <label for="bank">Bank</label>
                    <input type="text" id="bank" name="bank" class="input-theme" value="{{ old('bank') }}">
                </div>
                <div class="form-group">
                    <label for="returned">Returned</label>
                    <input type="text" id="returned" name="returned" class="input-theme" value="{{ old('returned') }}">
                </div>
                <div class="form-group">
                    <label for="outcome">Expenses</label>
                    <input type="text" id="outcome" name="outcome" class="input-theme" value="{{ old('outcome') }}">
                </div>
                <div class="form-group">
                    <label for="remaining">Remaining</label>
                    <input type="text" id="remaining" name="remaining" class="input-theme" value="{{ old('remaining') }}" readonly>
                </div>
                <div class="save-button">
                    <button type="submit" class="btn-theme btn-primary">Save</button>
                </div>
                @if(session('success'))
                    <p class="flash-success">{{ session('success') }}</p>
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
            <h2>This day orders</h2>
            <div class="form-group">
                <label for="date">Date</label>
                <input type="date" id="date" name="date" class="input-theme" value="{{ old('date', now()->toDateString()) }}">
            </div>
            <table class="orders-table" id="ordersTable">
                <thead>
                <tr>
                    <th>Item</th>
                    <th>Qty</th>
                    <th>Price</th>
                    <th>Total</th>
                </tr>
                </thead>
                <tbody></tbody>
                <tfoot>
                <tr>
                    <td colspan="3">Total (ETB)</td>
                    <td id="ordersTotal"></td>
                </tfoot>
            </table>
        </div>
        <div class="section">
            <h2>Totals</h2>
            <div class="totals-group">
                <label for="total-cash">Total cash</label>
                <input type="text" id="total-cash" class="input-theme" disabled>
            </div>
            <div class="totals-group">
                <label for="total-bank">Total bank</label>
                <input type="text" id="total-bank" class="input-theme" disabled>
            </div>
            <div class="totals-group">
                <label for="total-returned">Total returned</label>
                <input type="text" id="total-returned" class="input-theme" disabled>
            </div>
            <div class="totals-group">
                <label for="total-outcome">Total expenses</label>
                <input type="text" id="total-outcome" class="input-theme" disabled>
            </div>
            <div class="totals-group">
                <label for="total-remaining">Total remaining</label>
                <input type="text" id="total-remaining" class="input-theme" disabled>
            </div>
            <div class="totals-group">
                <label for="all-total">All total</label>
                <input type="text" id="all-total" class="input-theme" disabled>
            </div>
        </div>
    </div>
</div>

<div class="payments-section">
    <p>All payments</p>
    <div class="date-range-filter">
        <label for="referenceSearch">Reference</label>
        <input type="text" id="referenceSearch" class="input-theme" placeholder="Search reference...">
        <label for="startDate">Start date</label>
        <input type="date" id="startDate" class="input-theme">
        <label for="endDate">End date</label>
        <input type="date" id="endDate" class="input-theme">
        <button type="button" id="filterButton" class="btn-theme btn-ghost">Filter</button>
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
                    $waiter = DB::table('employees')->where('id', $payment->waiter_id)->first();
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
                        <div class="action-btns">
                            <a href="{{ route('edit-payment', $payment->id) }}" class="btn-theme btn-ghost edit-payment">Edit</a>
                            <a href="{{ route('confirm-delete-payment', $payment->id) }}" class="btn-theme btn-danger delete-payment">Delete</a>
                        </div>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const todayTotals = @json($todayTotals ?? []);
    const paymentsByWaiter = @json($paymentsByWaiter ?? []);
    const ordersByWaiter = @json($ordersByWaiter ?? []);
    const allPayments = @json($allPayments ?? []);
    const waiters = @json($waiters ?? []);

    function waiterDisplayName(waiter) {
        if (!waiter) return '';
        const parts = [waiter.first_name, waiter.last_name].filter(Boolean);
        return parts.length ? parts.join(' ') : (waiter.username || '');
    }

    const waitersTable = document.getElementById('waitersTable');
    const ordersSection = document.getElementById('ordersSection');
    const ordersTotalElement = document.getElementById('ordersTotal');
    const dateInput = document.getElementById('date');
    const paymentForm = document.getElementById('paymentForm');
    const waiterIdInput = document.getElementById('waiterId');
    const remainingInput = document.getElementById('remaining');
    const paymentsTable = document.getElementById('paymentsTable');
    const paymentsTbody = paymentsTable ? paymentsTable.querySelector('tbody') : null;

    if (!waitersTable || !paymentForm || !paymentsTbody) {
        console.error('Payments page: missing required DOM elements');
        return;
    }

    let selectedRow = null;

    const totals = {
        cash: document.getElementById('total-cash'),
        bank: document.getElementById('total-bank'),
        returned: document.getElementById('total-returned'),
        outcome: document.getElementById('total-outcome'),
        remaining: document.getElementById('total-remaining'),
        allTotal: document.getElementById('all-total')
    };

    function filterByReference() {
        const refEl = document.getElementById('referenceSearch');
        if (!refEl) return;
        const referenceSearch = String(refEl.value);
        if (!paymentsTbody) return;
        const rows = paymentsTbody.getElementsByTagName('tr');
        for (let i = 0; i < rows.length; i++) {
            const ref = String(rows[i].cells[0].textContent).trim();
            rows[i].style.display = !referenceSearch || ref.includes(referenceSearch) ? '' : 'none';
        }
    }

    function filterByDate() {
        const startVal = document.getElementById('startDate').value;
        const endVal = document.getElementById('endDate').value;
        const startDate = startVal ? new Date(startVal) : null;
        const endDate = endVal ? new Date(endVal) : null;
        if (!paymentsTbody) return;
        const rows = paymentsTbody.getElementsByTagName('tr');
        for (let i = 0; i < rows.length; i++) {
            const rowDate = new Date(rows[i].cells[2].textContent);
            if (isNaN(rowDate.getTime())) { rows[i].style.display = ''; continue; }
            const ok = (!startDate || rowDate >= startDate) && (!endDate || rowDate <= endDate);
            rows[i].style.display = ok ? '' : 'none';
        }
    }

    function applyAllFilters() {
        filterByReference();
        filterByDate();
    }

    const refSearch = document.getElementById('referenceSearch');
    const startDateEl = document.getElementById('startDate');
    const endDateEl = document.getElementById('endDate');
    const filterBtn = document.getElementById('filterButton');
    if (refSearch) refSearch.addEventListener('input', filterByReference);
    if (startDateEl) startDateEl.addEventListener('change', filterByDate);
    if (endDateEl) endDateEl.addEventListener('change', filterByDate);
    if (filterBtn) filterBtn.addEventListener('click', applyAllFilters);

    const editPaymentBaseUrl = '{{ url("admin/edit-payment") }}';
    const confirmDeletePaymentBaseUrl = '{{ url("admin/confirm-delete-payment") }}';

    function resetDateToToday() {
        dateInput.value = new Date().toISOString().split('T')[0];
    }

    function toggleEditDeleteButtons(show) {
        document.querySelectorAll('.edit-payment').forEach(btn => { btn.style.display = show ? 'inline-block' : 'none'; });
        document.querySelectorAll('.delete-payment').forEach(btn => { btn.style.display = show ? 'inline-block' : 'none'; });
    }

    function updateRemaining(pendingTotal) {
        const cash = parseFloat(document.getElementById('cash').value) || 0;
        const bank = parseFloat(document.getElementById('bank').value) || 0;
        const returned = parseFloat(document.getElementById('returned').value) || 0;
        const outcome = parseFloat(document.getElementById('outcome').value) || 0;
        const remaining = (pendingTotal || 0) - (cash + bank + returned + outcome);
        document.getElementById('remaining').value = remaining.toFixed(2);
    }

    function resetPaymentsTable() {
        if (!paymentsTbody) return;
        paymentsTbody.innerHTML = '';
        allPayments.forEach(payment => {
            const waiter = waiters.find(w => w.id == payment.waiter_id);
            const row = document.createElement('tr');
            row.innerHTML = `<td>${payment.id}</td><td>${waiterDisplayName(waiter)}</td><td>${payment.date}</td><td>${payment.cash}</td><td>${payment.bank}</td><td>${payment.returned}</td><td>${payment.outcome}</td><td>${payment.unpaid}</td><td><div class="action-btns"><a href="${editPaymentBaseUrl}/${payment.id}" class="btn-theme btn-ghost edit-payment">Edit</a><a href="${confirmDeletePaymentBaseUrl}/${payment.id}" class="btn-theme btn-danger delete-payment">Delete</a></div></td>`;
            paymentsTbody.appendChild(row);
        });
    }

    function filterPaymentsByWaiter(waiterId) {
        if (!paymentsTbody) return;
        paymentsTbody.innerHTML = '';
        const filtered = allPayments.filter(p => p.waiter_id == waiterId);
        const waiter = waiters.find(w => w.id == waiterId);
        const name = waiterDisplayName(waiter);
        filtered.forEach(payment => {
            const row = document.createElement('tr');
            row.innerHTML = `<td>${payment.id}</td><td>${name}</td><td>${payment.date}</td><td>${payment.cash}</td><td>${payment.bank}</td><td>${payment.returned}</td><td>${payment.outcome}</td><td>${payment.unpaid}</td><td><div class="action-btns"><a href="${editPaymentBaseUrl}/${payment.id}" class="btn-theme btn-ghost edit-payment">Edit</a><a href="${confirmDeletePaymentBaseUrl}/${payment.id}" class="btn-theme btn-danger delete-payment">Delete</a></div></td>`;
            paymentsTbody.appendChild(row);
        });
    }

    const todayTotalEl = document.getElementById('todayTotal');
    waitersTable.addEventListener('click', function (event) {
        const row = event.target.closest('tr');
        if (!row) return;
        const waiterId = row.dataset.waiterId;
        if (!waiterId) return;
        if (selectedRow === row) {
            selectedRow.classList.remove('selected');
            selectedRow = null;
            if (waiterIdInput) waiterIdInput.value = '';
            if (todayTotalEl) todayTotalEl.value = 'ETB 0.00';
            if (ordersSection) ordersSection.classList.add('hidden');
            resetPaymentsTable();
            toggleEditDeleteButtons(true);
            resetDateToToday();
            return;
        }
        if (selectedRow) selectedRow.classList.remove('selected');
        selectedRow = row;
        selectedRow.classList.add('selected');
        waiterIdInput.value = waiterId;
        const pendingTotal = parseFloat(todayTotals[waiterId] ?? todayTotals[String(waiterId)]) || 0;
        if (todayTotalEl) todayTotalEl.value = 'ETB ' + pendingTotal.toFixed(2);
        filterPaymentsByWaiter(waiterId);
        const payments = paymentsByWaiter[waiterId] ?? paymentsByWaiter[String(waiterId)] ?? [];
        let totalCash = 0, totalBank = 0, totalReturned = 0, totalOutcome = 0, totalRemaining = 0;
        payments.forEach(p => {
            totalCash += parseFloat(p.cash) || 0;
            totalBank += parseFloat(p.bank) || 0;
            totalReturned += parseFloat(p.returned) || 0;
            totalOutcome += parseFloat(p.outcome) || 0;
            totalRemaining += parseFloat(p.unpaid) || 0;
        });
        const allTotal = totalCash + totalBank + totalReturned + totalOutcome + totalRemaining;
        if (totals.cash) totals.cash.value = totalCash.toFixed(2);
        if (totals.bank) totals.bank.value = totalBank.toFixed(2);
        if (totals.returned) totals.returned.value = totalReturned.toFixed(2);
        if (totals.outcome) totals.outcome.value = totalOutcome.toFixed(2);
        if (totals.remaining) totals.remaining.value = totalRemaining.toFixed(2);
        if (totals.allTotal) totals.allTotal.value = allTotal.toFixed(2);
        document.getElementById('returned').value = '';
        updateRemaining(pendingTotal);
        const ordersTableBody = document.getElementById('ordersTable') && document.getElementById('ordersTable').querySelector('tbody');
        if (ordersTableBody) {
            ordersTableBody.innerHTML = '';
            let ordersTotal = 0;
            const orders = ordersByWaiter[waiterId] ?? ordersByWaiter[String(waiterId)] ?? [];
            orders.forEach(order => {
                const orderTotal = order.quantity * order.price;
                ordersTotal += orderTotal;
                const tr = document.createElement('tr');
                tr.innerHTML = `<td>${order.item}</td><td>${order.quantity}</td><td>${order.price}</td><td>${orderTotal.toFixed(2)}</td>`;
                ordersTableBody.appendChild(tr);
            });
            if (ordersTotalElement) ordersTotalElement.textContent = 'ETB ' + ordersTotal.toFixed(2);
        }
        if (ordersSection) ordersSection.classList.remove('hidden');
        toggleEditDeleteButtons(false);
        resetDateToToday();
    });

    ['cash', 'bank', 'returned', 'outcome'].forEach(id => {
        const el = document.getElementById(id);
        if (el) {
            el.addEventListener('input', () => {
                if (selectedRow) updateRemaining(parseFloat(todayTotals[selectedRow.dataset.waiterId]) || 0);
            });
            el.addEventListener('input', function() { this.value = this.value.replace(/[^0-9.]/g, ''); });
        }
    });

    dateInput.addEventListener('change', function () {
        const waiterId = waiterIdInput.value;
        if (!waiterId) return;
        const selectedDate = dateInput.value;
        fetch('/get-orders-by-date?waiter_id=' + encodeURIComponent(waiterId) + '&date=' + encodeURIComponent(selectedDate))
            .then(r => r.json())
            .then(orders => {
                const tbody = document.getElementById('ordersTable').querySelector('tbody');
                tbody.innerHTML = '';
                let total = 0;
                orders.forEach(order => {
                    const orderTotal = order.quantity * order.price;
                    total += orderTotal;
                    const tr = document.createElement('tr');
                    tr.innerHTML = `<td>${order.item}</td><td>${order.quantity}</td><td>${order.price}</td><td>${orderTotal.toFixed(2)}</td>`;
                    tbody.appendChild(tr);
                });
                document.getElementById('ordersTotal').textContent = 'ETB ' + total.toFixed(2);
            })
            .catch(err => console.error('Error fetching orders:', err));
    });

    paymentForm.addEventListener('submit', function (event) {
        if (!waiterIdInput.value) {
            event.preventDefault();
            const err = document.createElement('div');
            err.className = 'error';
            err.textContent = 'Please select a waiter.';
            paymentForm.prepend(err);
            setTimeout(() => err.remove(), 10000);
            return;
        }
        const remainingValue = parseFloat(remainingInput.value);
        if (!isNaN(remainingValue) && remainingValue < 0) {
            event.preventDefault();
            const err = document.createElement('div');
            err.className = 'error';
            err.textContent = 'Remaining amount cannot be less than zero.';
            paymentForm.prepend(err);
            setTimeout(() => err.remove(), 10000);
        }
    });
});
</script>


</body>
</html>
