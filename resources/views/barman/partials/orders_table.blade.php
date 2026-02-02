@php use App\Models\Food; @endphp
<table class="table-theme">
    <thead>
    <tr>
        <th>Ref</th>
        <th>Waiter</th>
        <th>Items</th>
        <th>Actions</th>
        <th>Time</th>
    </tr>
    </thead>
    <tbody>
    @foreach($recentOrders as $order)
        @php
            $pendingItems = DB::table('order_details')
                ->join('foods', 'order_details.food_id', '=', 'foods.id')
                ->join('categories', 'foods.category_id', '=', 'categories.id')
                ->where('order_details.order_id', $order->id)
                ->where('order_details.status', 'pending')
                ->where('categories.name', 'drink')
                ->select('order_details.*')
                ->get();
            $disableButtons = isset($user);
        @endphp
        @if($pendingItems->isNotEmpty())
            <tr>
                <td>{{ $order->id }}</td>
                @php $waiter = DB::table('employees')->where('role', 'waiter')->where('id', $order->waiter_id)->first(); @endphp
                <td>{{ $waiter->username ?? '—' }}</td>
                <td>
                    <table class="item-table">
                        @foreach($pendingItems as $item)
                            @php $food = Food::find($item->food_id); @endphp
                            <tr>
                                <td>{{ $food->name ?? '—' }}</td>
                                <td>× {{ $item->quantity }}</td>
                                <td>
                                    <div class="order-actions">
                                        <form action="{{ route('update-order') }}" method="POST" style="display:inline;">
                                            @csrf
                                            <input type="hidden" name="order_id" value="{{ $order->id }}">
                                            <input type="hidden" name="item_id" value="{{ $item->id }}">
                                            <input type="hidden" name="action" value="cancel">
                                            <button type="submit" class="btn-theme btn-danger" {{ $disableButtons ? 'disabled' : '' }}>Cancel</button>
                                        </form>
                                        <form action="{{ route('update-order') }}" method="POST" style="display:inline;">
                                            @csrf
                                            <input type="hidden" name="order_id" value="{{ $order->id }}">
                                            <input type="hidden" name="item_id" value="{{ $item->id }}">
                                            <input type="hidden" name="action" value="complete">
                                            <button type="submit" class="btn-theme btn-success" {{ $disableButtons ? 'disabled' : '' }}>Done</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </table>
                </td>
                <td>
                    <div class="order-actions">
                        <form action="{{ route('update-order') }}" method="POST" style="display:inline;">
                            @csrf
                            <input type="hidden" name="order_id" value="{{ $order->id }}">
                            <input type="hidden" name="item_id" value="">
                            <input type="hidden" name="action" value="cancel">
                            <button type="submit" class="btn-theme btn-danger" {{ $disableButtons ? 'disabled' : '' }}>Cancel order</button>
                        </form>
                        <form action="{{ route('update-order') }}" method="POST" style="display:inline;">
                            @csrf
                            <input type="hidden" name="order_id" value="{{ $order->id }}">
                            <input type="hidden" name="item_id" value="">
                            <input type="hidden" name="action" value="complete">
                            <button type="submit" class="btn-theme btn-success" {{ $disableButtons ? 'disabled' : '' }}>Complete order</button>
                        </form>
                    </div>
                </td>
                <td style="color: var(--text-muted); font-size: 0.9rem;">{{ $order->created_at->diffForHumans() }}</td>
            </tr>
        @endif
    @endforeach
    </tbody>
</table>
