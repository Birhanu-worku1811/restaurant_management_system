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
    public function index()
    {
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
            ->where('orders.payment_status', 'pending') // Filter for orders with pending payment status
            ->groupBy('waiter_id')
            ->pluck('total', 'waiter_id');

        $ordersByWaiter = [];

        foreach ($waiters as $waiter) {
            // Fetch today's orders for each waiter and group by food name
            $ordersByWaiter[$waiter->id] = DB::table('orders')
                ->join('order_details', 'orders.id', '=', 'order_details.order_id')
                ->join('foods', 'order_details.food_id', '=', 'foods.id')
                ->where('orders.waiter_id', $waiter->id)
                ->whereDate('orders.created_at', Carbon::today()) // Add this line to filter by today's date
                ->select('foods.name as item', DB::raw('SUM(order_details.quantity) as quantity'), 'order_details.price')
                ->groupBy('foods.name', 'order_details.price')
                ->get();
        }

        $allPayments = Payment::all();

        return view('admin.payments', [
            'waiters' => $waiters,
            'paymentsByWaiter' => $paymentsByWaiter,
            'todayTotals' => $todayTotals,
            'ordersByWaiter' => $ordersByWaiter,
            'allPayments' => $allPayments,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'cash' => 'nullable|numeric',
            'bank' => 'nullable|numeric',
            'remaining' => 'nullable|numeric',
            'returned' => 'nullable|numeric',
            'outcome' => 'numeric',
        ]);

        $payment_date = $request->date;
        $cash = $request->cash ?? 0;
        $bank = $request->bank ?? 0;
        $remaining = $request->remaining ?? 0;
        $returned = $request->returned ?? 0;
        $outcome = $request->outcome ?? 0;
        $waiter_id = $request->waiter_id;

        $today = Carbon::now()->toDateString();

        Payment::create([
            'waiter_id' => $waiter_id,
            'outcome' => $outcome,
            'date' => $today,
            'cash' => $cash,
            'bank' => $bank,
            'returned' => $returned,
            'unpaid' => $remaining,
        ]);

        Order::where('waiter_id', $waiter_id)->update(['payment_status' => 'paid']);

        return redirect()->back()->with('success', 'Payment added successfully!');
    }

    public function filterPayments(Request $request)
    {
        $startDate = $request->query('start_date');
        $endDate = $request->query('end_date');

        $filteredPayments = Payment::whereBetween('date', [$startDate, $endDate])->get();

        return response()->json($filteredPayments);
    }

    public function edit($id)
    {
        $payment = Payment::findOrFail($id);
        return view('admin.edit_payment', compact('payment'));
    }

    public function confirmDestroy($id)
    {
        $payment = Payment::findOrFail($id);
        return view('admin.confirm_delete_payment', compact('payment'));
    }

    public function destroy($id)
    {
        $payment = Payment::findOrFail($id);
        $payment->delete();
        return redirect()->route('view-payments')->with('success', 'Payment deleted successfully.');
    }

    public function update(Request $request, $id)
    {
        // Validate the incoming request data
        $validatedData = $request->validate([
            'cash' => 'required|numeric',
            'bank' => 'required|string|max:255',
            'returned' => 'required|numeric',
            'outcome' => 'required|numeric',
            'remaining' => 'required|numeric',
        ]);

        // Find the payment by ID
        $payment = Payment::find($id);

        // Check if the payment exists
        if (!$payment) {
            return redirect()->back()->withErrors(['error' => 'Payment not found.']);
        }

        // Update the payment with validated data
        $payment->cash = $validatedData['cash'];
        $payment->bank = $validatedData['bank'];
        $payment->returned = $validatedData['returned'];
        $payment->outcome = $validatedData['outcome'];
        $payment->unpaid = $validatedData['remaining'];

        // Save the changes to the database
        $payment->save();

        // Redirect back with success message
        return redirect()->route('view-payments')->with('success', 'Payment updated successfully.');
    }


    public function getOrdersByDate(Request $request)
    {
        $date = $request->query('date');
        $waiterId = $request->query('waiter_id');

        $orders = DB::table('orders')
            ->join('order_details', 'orders.id', '=', 'order_details.order_id')
            ->join('foods', 'order_details.food_id', '=', 'foods.id')
            ->where('orders.waiter_id', $waiterId)
            ->whereDate('orders.created_at', $date)
            ->select('foods.name as item', DB::raw('SUM(order_details.quantity) as quantity'), 'order_details.price')
            ->groupBy('foods.name', 'order_details.price')
            ->get();

        return response()->json($orders);
    }
}




