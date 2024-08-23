<?php

namespace App\Http\Controllers;

use App\Models\Food;
use App\Models\Order;
use App\Models\Waiter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class WaiterController extends Controller
{

    public function index()
    {
        $waiters = DB::table('employees')
            ->where('role', 'waiter')
            ->get();
        return view('admin.view_waiters', compact('waiters'));
    }

    public function waiterPage()
    {
        $foods = Food::all();
        $waiters = DB::table('employees')
            ->where('role', 'waiter')
            ->get();
        $recentOrders = Order::orderBy('created_at', 'desc')->where('status', 'pending')->take(10)->get();
        $completedOrders = Order::orderBY('created_at', 'desc')->where('status', 'completed')->take(10)->get();
        $cancelledOrders = Order::orderBy('created_at', 'desc')->where('status', 'cancelled')->take(10)->get();
        return view('waiter.index', [
            'foods' => $foods,
            'waiters' => $waiters,
            'recentOrders' => $recentOrders,
            'completedOrders' => $completedOrders,
            'cancelledOrders' => $cancelledOrders,
        ]);
    }

    public function create()
    {
        return view('admin.add_waiter');
    }
    public function store(Request $request)
    {
        // Validate the incoming request data
        $validatedData = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:employees,username',
            'gender' => 'required|in:Male,Female',
            'age' => 'required|integer|min:18',
            'contact' => 'required|string|max:15|unique:employees,contact',
        ]);

        // Insert the new waiter data into the employees table
        DB::table('employees')->insert([
            'first_name' => $validatedData['first_name'],
            'last_name' => $validatedData['last_name'],
            'username' => $validatedData['username'],
            'hired_date' => today(),
            'gender' => $validatedData['gender'],
            'age' => $validatedData['age'],
            'contact' => $validatedData['contact'],
            'role' => 'waiter',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Redirect back with a success message
        return redirect()->route('view-waiters')->with('success', 'Waiter added successfully!');
    }

    public function edit($id)
    {
        $waiter_id = $id;
        $waiter = DB::table('employees')
            ->where('role', 'waiter')
            ->where('id', $waiter_id)
            ->first();
        return view('admin.edit_waiter', ['waiter' => $waiter]);
    }

    public function update(Request $request, $id)
    {
        // Validate the incoming request data
        $validatedData = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:employees,username,' . $id,
            'gender' => 'required|string|in:Male,Female',
            'age' => 'required|integer|min:18',
            'contact' => 'required|string|max:255',
        ]);

        // Prepare the data for update
        $data = [
            'first_name' => $validatedData['first_name'],
            'last_name' => $validatedData['last_name'],
            'username' => $validatedData['username'],
            'gender' => $validatedData['gender'],
            'age' => $validatedData['age'],
            'contact' => $validatedData['contact'],
        ];

        // Check if password is provided, then hash it before updating
        if (!empty($validatedData['password'])) {
            $data['password'] = bcrypt($validatedData['password']);
        }

        // Update the waiter information in the employees table
        DB::table('employees')
            ->where('id', $id)
            ->update($data);

        // Redirect back with a success message
        return redirect()->route('view-waiters')->with('success', 'Waiter updated successfully.');
    }

    public function destroy($id)
    {
        // Attempt to delete the waiter with the given id
        $deleted = DB::table('employees')
            ->where('id', $id)
            ->where('role', 'waiter')
            ->delete();

        // Check if the deletion was successful
        if ($deleted) {
            return redirect()->route('view-waiters')->with('success', 'Waiter deleted successfully.');
        } else {
            return redirect()->route('view-waiters')->with('error', 'Failed to delete waiter. Please try again.');
        }
    }


}
