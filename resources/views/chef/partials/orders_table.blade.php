@php use App\Models\Food; @endphp
<div class="table-container">
    <table class="order-table">
        <thead>
        <tr>
            <th>REF</th>
            <th>Items</th>
            <th>Actions</th>
            <th>Waiter</th>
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
                    ->select('order_details.*')
                    ->get();


                // Check if the buttons should be disabled
                $disableButtons = isset($user);
            @endphp
            @if($pendingItems->isNotEmpty())
                <tr>
                    <td>{{ $order->id }}</td>
                    @php
                        $waiter = DB::table('employees')->where('role', 'waiter')->where('id', $order->waiter_id)->first();
                    @endphp
                    <td>
                        <table class="item-table">
                            @foreach($pendingItems as $item)
                                @php
                                    $food = Food::find($item->food_id);
                                @endphp
                                <tr class="item-row">
                                    <td>{{ $food->name }}</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td>
                                        <form class="action-form" action="{{ route('update-order') }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="order_id" value="{{ $order->id }}">
                                            <input type="hidden" name="item_id" value="{{ $item->id }}">
                                            <input type="hidden" name="action" value="cancel">
                                            <button type="submit"
                                                    class="btn-cancel {{ $disableButtons ? 'btn-disabled' : '' }}" {{ $disableButtons ? 'disabled' : '' }}>
                                                Cancel
                                            </button>
                                        </form>
                                        <form class="action-form" action="{{ route('update-order') }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="order_id" value="{{ $order->id }}">
                                            <input type="hidden" name="item_id" value="{{ $item->id }}">
                                            <input type="hidden" name="action" value="complete">
                                            <button type="submit"
                                                    class="btn-complete {{ $disableButtons ? 'btn-disabled' : '' }}" {{ $disableButtons ? 'disabled' : '' }}>
                                                Completed
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </table>
                    </td>
                    <td>
                        <form class="action-form" action="{{ route('update-order') }}" method="POST">
                            @csrf
                            <input type="hidden" name="order_id" value="{{ $order->id }}">
                            <input type="hidden" name="item_id" value="">
                            <input type="hidden" name="action" value="cancel">
                            <button type="submit"
                                    class="btn-cancel {{ $disableButtons ? 'btn-disabled' : '' }}" {{ $disableButtons ? 'disabled' : '' }}>
                                Cancel
                            </button>
                        </form>
                        <form class="action-form" action="{{ route('update-order') }}" method="POST">
                            @csrf
                            <input type="hidden" name="order_id" value="{{ $order->id }}">
                            <input type="hidden" name="item_id" value="">
                            <input type="hidden" name="action" value="complete">
                            <button type="submit"
                                    class="btn-complete {{ $disableButtons ? 'btn-disabled' : '' }}" {{ $disableButtons ? 'disabled' : '' }}>
                                Completed
                            </button>
                        </form>
                    </td>
                    <td>{{ $waiter->username }}</td>
                    <td>{{ $order->created_at->diffForHumans() }}</td>
                </tr>
            @endif
        @endforeach
        </tbody>
    </table>
</div>
