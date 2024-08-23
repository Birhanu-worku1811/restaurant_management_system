<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use App\Models\Waiter;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    public function index() {
        $waiters = DB::table('employees')
            ->where('role', 'waiter')
            ->get();

        $payments = Payment::all();

        // Group payments by waiter ID
        $paymentsByWaiter = $payments->groupBy('waiter_id');

        // Get today's date
        $today = now()->toDateString();

        // Calculate today's total orders for each waiter
        $todayTotals = DB::table('orders')
            ->select('waiter_id', DB::raw('SUM(order_details.quantity * order_details.price) as total'))
            ->join('order_details', 'orders.id', '=', 'order_details.order_id')
            ->whereDate('orders.created_at', $today)
            ->where('order_details.status', 'completed') // Filter for completed order details
            ->where('orders.payment_status', 'pending') // Filter for orders with pending payment status
            ->groupBy('waiter_id')
            ->pluck('total', 'waiter_id');

        $cancelledOrdersByWaiter = [];

        foreach ($waiters as $waiter) {
            $cancelledOrdersByWaiter[$waiter->id] = DB::table('order_details')
                ->join('orders', 'order_details.order_id', '=', 'orders.id')
                ->join('foods', 'order_details.food_id', '=', 'foods.id')
                ->where('orders.waiter_id', $waiter->id)
                ->where('order_details.status', 'cancelled')
                ->whereDate('orders.created_at', Carbon::today())
                ->select('foods.price', 'order_details.quantity')
                ->get();
        }

        return view('admin.payments', [
            'waiters' => $waiters,
            'paymentsByWaiter' => $paymentsByWaiter,
            'todayTotals' => $todayTotals,
            'cancelledOrdersByWaiter' => $cancelledOrdersByWaiter,
        ]);
    }

    public function store(Request $request){
//        dd($request->all());
        $request->validate([
            'date' => 'required|date',
            'cash' => 'numeric',
            'bank' => 'numeric',
            'remaining' => 'numeric',
            'returned' => 'numeric',
        ]);

        $payment_date = $request->date;
        $cash = $request->cash;
        $bank = $request->bank;
        $remaining = $request->remaining;
        $returned = $request->returned;
        $waiter_id = $request->waiter_id;


        Payment::create([
            'waiter_id' =>$waiter_id,
            'date' => $payment_date,
            'cash' => $cash,
            'bank' => $bank,
            'returned' => $returned,
            'unpaid' => $remaining,
        ]);

        Order::where('waiter_id', $waiter_id)->update(['payment_status' => 'paid']);

        return redirect()->back()->with('success', 'Payment added successfully!');
    }
}




