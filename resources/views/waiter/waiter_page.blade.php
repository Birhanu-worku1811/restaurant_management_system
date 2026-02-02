@php
    use App\Models\Food;
    use Illuminate\Support\Facades\DB;
    $foodTags = collect();
    $drinkTags = collect();
    foreach ($foods as $food) {
        $tags = $food->tags->pluck('name');
        if ($food->category->name == 'food') {
            $foodTags = $foodTags->merge($tags);
        } elseif ($food->category->name == 'drink') {
            $drinkTags = $drinkTags->merge($tags);
        }
    }
    $foodTags = $foodTags->unique();
    $drinkTags = $drinkTags->unique();
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Orders — {{ $waiter->username }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="{{ asset('css/theme.css') }}" rel="stylesheet">
    <style>
        body { background: var(--bg-page); margin: 0; min-height: 100vh; }
        .waiter-layout { display: flex; flex-wrap: wrap; gap: 0.75rem; padding: 1rem; max-width: 1600px; margin: 0 auto; }
        .panel { flex: 1; min-width: 280px; max-width: 50%; background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius); padding: 1rem; box-shadow: var(--shadow); display: flex; flex-direction: column; }
        .panel-header { display: flex; align-items: center; gap: 0.75rem; margin-bottom: 0.75rem; flex-wrap: wrap; }
        .panel-header .back { display: inline-flex; align-items: center; justify-content: center; width: 40px; height: 40px; background: var(--accent); color: var(--bg); border-radius: var(--radius-sm); text-decoration: none; font-size: 1.25rem; font-weight: bold; transition: background 0.2s; }
        .panel-header .back:hover { background: var(--accent-hover); }
        .panel-header h1 { margin: 0; font-size: 1.1rem; color: var(--text); flex: 1; }
        .panel-header .user { color: var(--accent); font-weight: 600; font-size: 0.95rem; }
        .filters { display: flex; flex-wrap: wrap; gap: 0.5rem; align-items: center; margin-bottom: 0.75rem; }
        .tag-pill { padding: 0.4rem 0.75rem; background: var(--surface-elevated); border: 1px solid var(--border); border-radius: 999px; font-size: 0.85rem; color: var(--text-muted); cursor: pointer; transition: all 0.2s; }
        .tag-pill:hover, .tag-pill.selected { background: var(--accent-muted); border-color: var(--accent); color: var(--accent); }
        .filters .search { flex: 1; min-width: 120px; padding: 0.5rem 0.75rem; font-size: 0.9rem; }
        .items-grid { display: flex; flex-wrap: wrap; gap: 0.75rem; flex-grow: 1; overflow-y: auto; align-content: flex-start; min-height: 200px; }
        .item-card { background: var(--surface-elevated); border: 1px solid var(--border); border-radius: var(--radius-sm); padding: 0.85rem; text-align: center; min-width: 110px; max-width: 140px; transition: border-color 0.2s; }
        .item-card:hover { border-color: var(--accent-muted); }
        .item-card.selected { border-color: var(--accent); background: var(--accent-muted); }
        .item-card h3 { margin: 0 0 0.35rem; font-size: 0.95rem; font-weight: 600; }
        .item-card .price { color: var(--accent); font-weight: 600; font-size: 0.9rem; margin-bottom: 0.25rem; }
        .item-card .code { font-size: 0.75rem; color: var(--text-muted); margin-bottom: 0.5rem; }
        .item-card .qty-wrap { display: flex; align-items: center; justify-content: center; gap: 0.35rem; }
        .item-card .qty-wrap button { width: 32px; height: 32px; border: none; background: var(--surface-hover); color: var(--text); border-radius: var(--radius-sm); cursor: pointer; font-size: 1.1rem; line-height: 1; transition: background 0.2s; }
        .item-card .qty-wrap button:hover { background: var(--accent); color: var(--bg); }
        .item-card .qty-wrap input { width: 42px; text-align: center; padding: 0.35rem; font-size: 0.95rem; border: 1px solid var(--border); border-radius: var(--radius-sm); background: var(--surface); color: var(--text); }
        .add-order-row { margin-top: 1rem; }
        .add-order-row .btn-theme { width: 100%; }
        .recent-orders { margin-top: 1rem; padding: 1rem; background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius); overflow-x: auto; }
        .recent-orders h3 { margin: 0 0 0.75rem; font-size: 1rem; color: var(--text-muted); }
        .recent-orders .table-theme { margin: 0; font-size: 0.9rem; }
        .recent-orders .table-theme th, .recent-orders .table-theme td { padding: 0.5rem 0.75rem; }
        .modal-side { position: fixed; top: 0; bottom: 0; width: 320px; max-width: 90vw; background: var(--surface); border: 1px solid var(--border); box-shadow: var(--shadow-lg); padding: 1.25rem; overflow-y: auto; display: none; z-index: 900; }
        .modal-side.show { display: block; }
        .modal-side.right { right: 0; border-radius: var(--radius) 0 0 var(--radius); }
        .modal-side.left { left: 0; border-radius: 0 var(--radius) var(--radius) 0; }
        .modal-side h2 { margin: 0 0 1rem; font-size: 1.1rem; }
        .modal-side .close-btn { position: absolute; top: 1rem; right: 1rem; background: none; border: none; font-size: 1.5rem; color: var(--text-muted); cursor: pointer; line-height: 1; padding: 0; }
        .modal-side .close-btn:hover { color: var(--danger); }
        .modal-side ul { list-style: none; padding: 0; margin: 0; }
        .modal-side ul li { display: flex; justify-content: space-between; align-items: center; padding: 0.6rem 0; border-bottom: 1px solid var(--border); gap: 0.5rem; }
        .modal-side ul li button { padding: 0.35rem 0.6rem; font-size: 0.8rem; }
        @media (max-width: 768px) { .panel { max-width: 100%; } .waiter-layout { padding: 0.5rem; } }
    </style>
</head>
<body>
<div class="waiter-layout">
    <div class="panel">
        <div class="panel-header">
            <a href="{{ route('waiter') }}" class="back" aria-label="Back">←</a>
            <h1>Foods</h1>
            <span class="user">{{ $waiter->username }}</span>
        </div>
        <div class="filters">
            <span class="tag-pill selected" onclick="filterItemsByTag('', 'food')">All</span>
            @foreach($foodTags as $tag)
                <span class="tag-pill" onclick="filterItemsByTag('{{ $tag }}', 'food')">{{ $tag }}</span>
            @endforeach
            <input type="text" class="input-theme search" placeholder="Search" oninput="searchItems(this.value, 'food')">
        </div>
        <div class="items-grid" id="food-items-container">
            @foreach($foods as $food)
                @if($food->category->name == 'food')
                    <div class="item-card" data-food-id="{{ $food->id }}" data-tags="{{ $food->tags->pluck('name')->implode(', ') }}" data-name="{{ $food->name }}" data-code="{{ $food->code }}">
                        <h3>{{ $food->name }}</h3>
                        <p class="price">ETB {{ $food->price }}</p>
                        <p class="code">{{ $food->code }}</p>
                        <div class="qty-wrap">
                            <button type="button" onclick="decrement(this, 'food')">−</button>
                            <input type="number" value="0" min="0">
                            <button type="button" onclick="increment(this, 'food')">+</button>
                        </div>
                    </div>
                @endif
            @endforeach
        </div>
        <div class="add-order-row">
            <form id="food-order-form" action="/add-orders" method="POST">
                @csrf
                <input type="hidden" name="waiter_id" value="{{ $waiter->id }}">
                <input type="hidden" name="orders" id="food-orders-input">
                <button type="button" class="btn-theme btn-primary" onclick="addOrder('food')">Add order</button>
            </form>
        </div>
    </div>

    <div class="panel">
        <div class="panel-header">
            <a href="{{ route('waiter') }}" class="back" aria-label="Back">←</a>
            <h1>Drinks</h1>
            <span class="user">{{ $waiter->username }}</span>
        </div>
        <div class="filters">
            <span class="tag-pill selected" onclick="filterItemsByTag('', 'drink')">All</span>
            @foreach($drinkTags as $tag)
                <span class="tag-pill" onclick="filterItemsByTag('{{ $tag }}', 'drink')">{{ $tag }}</span>
            @endforeach
            <input type="text" class="input-theme search" placeholder="Search" oninput="searchItems(this.value, 'drink')">
        </div>
        <div class="items-grid" id="drink-items-container">
            @foreach($foods as $food)
                @if($food->category->name == 'drink')
                    <div class="item-card" data-food-id="{{ $food->id }}" data-tags="{{ $food->tags->pluck('name')->implode(', ') }}" data-name="{{ $food->name }}" data-code="{{ $food->code }}">
                        <h3>{{ $food->name }}</h3>
                        <p class="price">ETB {{ $food->price }}</p>
                        <p class="code">{{ $food->code }}</p>
                        <div class="qty-wrap">
                            <button type="button" onclick="decrement(this, 'drink')">−</button>
                            <input type="number" value="0" min="0">
                            <button type="button" onclick="increment(this, 'drink')">+</button>
                        </div>
                    </div>
                @endif
            @endforeach
        </div>
        <div class="add-order-row">
            <form id="drink-order-form" action="/add-orders" method="POST">
                @csrf
                <input type="hidden" name="waiter_id" value="{{ $waiter->id }}">
                <input type="hidden" name="orders" id="drink-orders-input">
                <button type="button" class="btn-theme btn-primary" onclick="addOrder('drink')">Add order</button>
            </form>
        </div>
    </div>
</div>

<div class="modal-side right" id="food-modal" style="display: none;">
    <h2>Selected foods</h2>
    <button type="button" class="close-btn" onclick="closeModal('food')" aria-label="Close">&times;</button>
    <ul id="food-modal-content"></ul>
</div>
<div class="modal-side left" id="drink-modal" style="display: none;">
    <h2>Selected drinks</h2>
    <button type="button" class="close-btn" onclick="closeModal('drink')" aria-label="Close">&times;</button>
    <ul id="drink-modal-content"></ul>
</div>

<div class="recent-orders">
    <h3>Recent orders</h3>
    <table class="table-theme">
        <thead>
        <tr>
            <th>REF</th>
            <th>Time</th>
            <th>Details</th>
            <th>Total (ETB)</th>
        </tr>
        </thead>
        <tbody>
        @foreach($recentOrders as $order)
            @php
                $order_details = DB::table('order_details')->where('order_id', $order->id)->get();
                $inProgressStatuses = ['pending', 'pending_kitchen', 'pending_butcher'];
                $allInProgress = $order_details->every(fn($d) => in_array($d->status, $inProgressStatuses));
                $totalPrice = $order_details->sum(fn($d) => $d->quantity * Food::find($d->food_id)->price);
            @endphp
            @if($allInProgress)
                <tr>
                    <td>{{ $order->id }}</td>
                    <td>{{ $order->created_at->diffForHumans() }}</td>
                    <td>
                        @foreach($order_details as $item)
                            @php $f = Food::find($item->food_id); @endphp
                            {{ $item->quantity }} {{ $f->name }}@if(!$loop->last), @endif
                        @endforeach
                    </td>
                    <td>{{ $totalPrice }}</td>
                </tr>
            @endif
        @endforeach
        </tbody>
    </table>
</div>

<script>
function filterItemsByTag(tag, category) {
    const container = category === 'food' ? document.getElementById('food-items-container') : document.getElementById('drink-items-container');
    const pills = (category === 'food' ? document.querySelectorAll('.panel:first-child .tag-pill') : document.querySelectorAll('.panel:nth-child(2) .tag-pill'));
    pills.forEach(function(p, i) { p.classList.toggle('selected', tag === '' ? i === 0 : p.textContent.trim() === tag); });
    container.querySelectorAll('.item-card').forEach(function(el) {
        const tags = (el.getAttribute('data-tags') || '').split(',').map(function(t) { return t.trim(); });
        el.style.display = tag === '' || tags.indexOf(tag) !== -1 ? 'block' : 'none';
    });
}
function searchItems(query, category) {
    const container = category === 'food' ? document.getElementById('food-items-container') : document.getElementById('drink-items-container');
    query = query.toLowerCase();
    container.querySelectorAll('.item-card').forEach(function(el) {
        const name = (el.getAttribute('data-name') || '').toLowerCase();
        const code = (el.getAttribute('data-code') || '').toLowerCase();
        el.style.display = name.indexOf(query) !== -1 || code.indexOf(query) !== -1 ? 'block' : 'none';
    });
}
function increment(btn, category) {
    var input = btn.previousElementSibling;
    input.value = parseInt(input.value, 10) + 1;
    updateModal(category);
}
function decrement(btn, category) {
    var input = btn.nextElementSibling;
    if (parseInt(input.value, 10) > 0) { input.value = parseInt(input.value, 10) - 1; updateModal(category); }
}
function updateModal(category) {
    var container = category === 'food' ? document.getElementById('food-items-container') : document.getElementById('drink-items-container');
    var modal = category === 'food' ? document.getElementById('food-modal') : document.getElementById('drink-modal');
    var list = category === 'food' ? document.getElementById('food-modal-content') : document.getElementById('drink-modal-content');
    list.innerHTML = '';
    var hasItems = false;
    container.querySelectorAll('.item-card').forEach(function(card) {
        var qty = parseInt(card.querySelector('.qty-wrap input').value, 10) || 0;
        if (qty > 0) {
            var name = card.getAttribute('data-name');
            var li = document.createElement('li');
            li.innerHTML = '<span>' + name + ': ' + qty + '</span> <button type="button" class="btn-theme btn-danger" onclick="removeItem(\'' + name.replace(/'/g, "\\'") + '\', \'' + category + '\')">Remove</button>';
            list.appendChild(li);
            hasItems = true;
        }
    });
    modal.style.display = hasItems ? 'block' : 'none';
}
function removeItem(name, category) {
    var container = category === 'food' ? document.getElementById('food-items-container') : document.getElementById('drink-items-container');
    container.querySelectorAll('.item-card').forEach(function(card) {
        if (card.getAttribute('data-name') === name) { card.querySelector('.qty-wrap input').value = 0; }
    });
    updateModal(category);
}
function closeModal(category) {
    (category === 'food' ? document.getElementById('food-modal') : document.getElementById('drink-modal')).style.display = 'none';
}
function addOrder(category) {
    var container = category === 'food' ? document.getElementById('food-items-container') : document.getElementById('drink-items-container');
    var orders = [];
    container.querySelectorAll('.item-card').forEach(function(card) {
        var qty = parseInt(card.querySelector('.qty-wrap input').value, 10) || 0;
        if (qty > 0) {
            var price = parseFloat(card.querySelector('.price').textContent.replace('ETB ', ''), 10);
            orders.push({ food_id: card.getAttribute('data-food-id'), quantity: qty, price: price });
        }
    });
    var input = category === 'food' ? document.getElementById('food-orders-input') : document.getElementById('drink-orders-input');
    input.value = JSON.stringify(orders);
    if (orders.length > 0) {
        var form = category === 'food' ? document.getElementById('food-order-form') : document.getElementById('drink-order-form');
        var btn = form.querySelector('button[type="button"]');
        btn.disabled = true;
        btn.classList.add('disabled');
        form.submit();
    } else {
        alert('Please add at least one item.');
    }
}
</script>
</body>
</html>
