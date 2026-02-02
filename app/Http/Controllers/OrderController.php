<?php

namespace App\Http\Controllers;

use App\Models\Food;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        $waiter_id = $request->get('waiter_id');
        $orders = json_decode($request->input('orders'), true);

        $totalItems = 0;
        $totalPrice = 0;

        foreach ($orders as $order) {
            $totalItems += $order['quantity'];
            $totalPrice += $order['price'] * $order['quantity'];
        }

        $orderRecord = Order::create([
            'waiter_id' => $waiter_id,
            'time' => now(),
            'total_items' => $totalItems,
            'total_price' => $totalPrice,
            'status' => 'pending'
        ]);

        foreach ($orders as $order) {
            $food = Food::with('category')->find($order['food_id']);
            $categoryName = $food?->category?->name;
            $foodType = $food->type ?? 'normal';

            // Drink -> bar (pending); food normal -> kitchen (pending_kitchen); food meat -> butcher (pending_butcher)
            if ($categoryName === 'drink') {
                $status = 'pending';
            } elseif ($categoryName === 'food' && $foodType === 'meat') {
                $status = 'pending_butcher';
            } else {
                $status = 'pending_kitchen';
            }

            DB::table('order_details')->insert([
                'order_id' => $orderRecord->id,
                'food_id' => $order['food_id'],
                'price' => $order['price'],
                'quantity' => $order['quantity'],
                'time' => now(),
                'status' => $status,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        return redirect()->back()->with('success', 'Order placed successfully!');
    }

    public function butcherApprove(Request $request)
    {
        $item_id = $request->get('item_id');
        $order_id = $request->get('order_id');

        if ($item_id) {
            DB::table('order_details')
                ->where('id', $item_id)
                ->update(['status' => 'pending_kitchen', 'updated_at' => now()]);
        }

        return redirect()->route('butcher');
    }

    public function update(Request $request)
    {
        $action = $request->get('action');
        $item_id = $request->get('item_id');
        $order_id = $request->get('order_id');

        if (!empty($item_id)) {
            $newStatus = ($action == 'complete') ? 'completed' : 'cancelled';
            DB::table('order_details')
                ->where('id', $item_id)
                ->update(['status' => $newStatus]);

            $inProgressStatuses = ['pending', 'pending_butcher', 'pending_kitchen'];
            $remainingItems = DB::table('order_details')
                ->where('order_id', $order_id)
                ->whereIn('status', $inProgressStatuses)
                ->count();

            // If no pending items are left, update the order status
            if ($remainingItems == 0) {
                $allItemsStatus = DB::table('order_details')
                    ->where('order_id', $order_id)
                    ->pluck('status')
                    ->toArray();

                if (count(array_unique($allItemsStatus)) === 1) {
                    DB::table('orders')
                        ->where('id', $order_id)
                        ->update(['status' => $allItemsStatus[0]]);
                }
            }
        } else {
            // Update the status of the entire order and all its items
            $newStatus = ($action == 'complete') ? 'completed' : 'cancelled';

            DB::table('orders')
                ->where('id', $order_id)
                ->update(['status' => $newStatus]);

            DB::table('order_details')
                ->where('order_id', $order_id)
                ->update(['status' => $newStatus]);
        }

        return redirect()->back();
    }
}
