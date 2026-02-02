@php use App\Models\Food; @endphp
<table class="table-theme">
    <thead>
    <tr>
        <th>Ref</th>
        <th>Items</th>
        <th>Actions</th>
        <th>Waiter</th>
        <th>Time</th>
    </tr>
    </thead>
    <tbody>
    @foreach($recentOrders as $order)
        @php
            $pendingItems = DB::table('order_details')->join('foods', 'order_details.food_id', '=', 'foods.id')->where('order_details.order_id', $order->id)->whereIn('order_details.status', ['pending', 'pending_butcher', 'pending_kitchen'])->select('order_details.*')->get();
            $disableButtons = 0;
        @endphp
        @if($pendingItems->isNotEmpty())
            <tr>
                <td>{{ $order->id }}</td>
                @php $waiter = DB::table('employees')->where('role', 'waiter')->where('id', $order->waiter_id)->first(); @endphp
                <td>
                    <table style="width:100%; border-collapse:collapse; font-size:0.95rem;">
                        @foreach($pendingItems as $item)
                            @php $food = Food::find($item->food_id); @endphp
                            <tr><td style="padding:0.35rem 0; border-bottom:1px solid var(--border); color:var(--text);">{{ $food->name ?? '—' }} × {{ $item->quantity }}</td><td style="padding:0.35rem 0; border-bottom:1px solid var(--border);">
                                <form action="{{ route('update-order') }}" method="POST" style="display:inline;">@csrf<input type="hidden" name="order_id" value="{{ $order->id }}"><input type="hidden" name="item_id" value="{{ $item->id }}"><input type="hidden" name="action" value="cancel"><button type="submit" class="btn-theme btn-danger" style="padding:0.35rem 0.6rem; font-size:0.8rem;">Cancel</button></form>
                                <form action="{{ route('update-order') }}" method="POST" style="display:inline;">@csrf<input type="hidden" name="order_id" value="{{ $order->id }}"><input type="hidden" name="item_id" value="{{ $item->id }}"><input type="hidden" name="action" value="complete"><button type="submit" class="btn-theme btn-success" style="padding:0.35rem 0.6rem; font-size:0.8rem;">Done</button></form>
                            </td></tr>
                        @endforeach
                    </table>
                </td>
                <td>
                    <form action="{{ route('update-order') }}" method="POST" style="display:inline;">@csrf<input type="hidden" name="order_id" value="{{ $order->id }}"><input type="hidden" name="item_id" value=""><input type="hidden" name="action" value="cancel"><button type="submit" class="btn-theme btn-danger" style="padding:0.4rem 0.75rem; font-size:0.85rem;">Cancel order</button></form>
                    <form action="{{ route('update-order') }}" method="POST" style="display:inline;">@csrf<input type="hidden" name="order_id" value="{{ $order->id }}"><input type="hidden" name="item_id" value=""><input type="hidden" name="action" value="complete"><button type="submit" class="btn-theme btn-success" style="padding:0.4rem 0.75rem; font-size:0.85rem;">Complete order</button></form>
                </td>
                <td>{{ $waiter->username ?? '—' }}</td>
                <td style="color:var(--text-muted); font-size:0.9rem;">{{ $order->created_at->diffForHumans() }}</td>
            </tr>
        @endif
    @endforeach
    </tbody>
</table>
