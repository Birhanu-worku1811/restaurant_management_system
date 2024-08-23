<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        $waiter_id = $request->get('waiter_id');
        $orders = json_decode($request->input('orders'), true);

        // Initialize variables to hold the total quantity and total price
        $totalItems = 0;
        $totalPrice = 0;

        // Loop through each order item to calculate the total quantity and price
        foreach ($orders as $order) {
            $totalItems += $order['quantity'];
            $totalPrice += $order['price'] * $order['quantity'];
        }

        // Create a new order record with the aggregated data
        $orderRecord = Order::create([
            'waiter_id' => $waiter_id,
            'time' => now(),
            'total_items' => $totalItems,
            'total_price' => $totalPrice,
            'status' => 'pending'
        ]);

        // Store each order item in the order_details table using raw SQL
        foreach ($orders as $order) {
            DB::insert('
                INSERT INTO order_details (order_id, food_id, price, quantity, time, created_at, updated_at)
                VALUES (?, ?, ?, ?, ?, NOW(), NOW())
            ', [
                $orderRecord->id, // order_id
                $order['food_id'], // food_id (ensure this is passed in the request data)
                $order['price'], // price
                $order['quantity'], // quantity
                now(), // time
            ]);
        }

        // Redirect back with a success message
        return redirect()->back()->with('success', 'Order placed successfully!');
    }

    public function update(Request $request)
    {
        $action = $request->get('action');
        $item_id = $request->get('item_id');
        $order_id = $request->get('order_id');

        if (!empty($item_id)) {
            // Update the status of the individual item
            $newStatus = ($action == 'complete') ? 'completed' : 'cancelled';
            DB::table('order_details')
                ->where('id', $item_id)
                ->update(['status' => $newStatus]);

            // Check if all items in the order are now either completed or cancelled
            $remainingItems = DB::table('order_details')
                ->where('order_id', $order_id)
                ->where('status', 'pending')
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
