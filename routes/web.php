<?php

use App\Http\Controllers\BarestaController;
use App\Http\Controllers\ChefController;
use App\Http\Controllers\FoodController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\WaiterController;
use App\Http\Middleware\AdminMiddleware;
use App\Models\Food;
use App\Models\Payment;
use App\Models\User;
use App\Models\Waiter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $user = User::where('username', 'admin')->first();
    $employee_password = $user->employee_password;
    return view('index', compact('employee_password'));
})->name('landing');

// waiter index page
Route::get('/waiter', [WaiterController::class, 'waiterPage'])->name('waiter');

// add orders
Route::post('/add-orders', [OrderController::class, 'store'])->name('add-orders');

Route::get('/login-page', [LoginController::class, 'loginPage'])->name('login-page');
Route::post('/login', [LoginController::class, 'login'])->name('login');

Route::get('/chef', [ChefController::class, 'index'])->name('chef');
Route::post('/update-order', [OrderController::class, 'update'])->name('update-order');

Route::get('/baresta', [BarestaController::class, 'index'])->name('baresta');


Route::prefix('admin')->group(function () {
    Route::get('/', function () {
        // Get all payments
        $payments = Payment::all();

        // Count the total number of waiters
        $waiters = DB::table('employees')->where('role', 'waiter')->count();

        // Calculate food and drink counts
        $foods_count = Food::whereHas('category', function($query) {
            $query->where('name', 'food');
        })->count();

        $drinks_count = Food::whereHas('category', function($query) {
            $query->where('name', 'drink');
        })->count();

        // Get top selling waiters (sum of payments) with waiter names
        $topSellingWaiters = Payment::select('waiter_id', DB::raw('SUM(cash + bank + unpaid) as total_sales'))
            ->groupBy('waiter_id')
            ->orderBy('total_sales', 'desc')
            ->take(5)
            ->get()
            ->map(function($payment) {
                $payment->waiter_name = DB::table('employees')->where('id', $payment->waiter_id)->value('username');
                return $payment;
            });

        // Get top selling foods (based on the count of order_details)
        $topSellingFoods = DB::table('order_details')
            ->join('foods', 'order_details.food_id', '=', 'foods.id')
            ->select('foods.name', DB::raw('COUNT(order_details.id) as orders_count'))
            ->groupBy('foods.name')
            ->orderBy('orders_count', 'desc')
            ->take(5)
            ->get();

        return view('admin.index', [
            'payments' => $payments,
            'waiters' => $waiters,
            'foods_count' => $foods_count,
            'drinks_count' => $drinks_count,
            'topSellingWaiters' => $topSellingWaiters,
            'topSellingFoods' => $topSellingFoods,
        ]);
    })->name('admin.index')->middleware(AdminMiddleware::class);

    // Waiter routes
    Route::get('/add-waiter', [WaiterController::class, 'create'])->name('add-waiter')->middleware(AdminMiddleware::class);
    Route::post('/add-waiter', [WaiterController::class, 'store'])->name('add-waiter')->middleware(AdminMiddleware::class);
    Route::get('/waiters', [WaiterController::class, 'index'])->name('view-waiters')->middleware(AdminMiddleware::class);
    Route::get('/edit-waiter/{id}', [WaiterController::class, 'edit'])->name('edit-waiter')->middleware(AdminMiddleware::class);
    Route::post('/update-waiter/{id}', [WaiterController::class, 'update'])->name('update-waiter')->middleware(AdminMiddleware::class);
    Route::post('/delete-waiter/{id}', [WaiterController::class, 'destroy'])->name('delete-waiter')->middleware(AdminMiddleware::class);

    // Food routes
    Route::get('/foods', [FoodController::class, 'index'])->name('view-foods')->middleware(AdminMiddleware::class);
    Route::get('/add-food', [FoodController::class, 'create'])->name('add-food')->middleware(AdminMiddleware::class);
    Route::post('/add-food', [FoodController::class, 'store'])->name('add-food')->middleware(AdminMiddleware::class);
    Route::get('/edit-food/{id}', [FoodController::class, 'edit'])->name('edit-food')->middleware(AdminMiddleware::class);
    Route::post('/update-food/{id}', [FoodController::class, 'update'])->name('update-food')->middleware(AdminMiddleware::class);
    Route::post('/delete-food/{id}', [FoodController::class, 'destroy'])->name('delete-food')->middleware(AdminMiddleware::class);
    Route::get('/payments', [PaymentController::class, 'index'])->name('view-payments')->middleware(AdminMiddleware::class);
    Route::post('/pay', [PaymentController::class, 'store'])->name('pay')->middleware(AdminMiddleware::class);
    Route::get('/change_employee_password', function (){
        return view('admin.change_employee_password');
    })->name('change_employee_password')->middleware(AdminMiddleware::class);
    Route::post('change_employee_password', function (Request $request) {
        $given_current_password = $request->current_password;
        $user = User::where('username', 'admin')->first();
        $current_password = $user->employee_password;

        if ($current_password != $given_current_password) {
            return back()->with('error', 'Wrong current password!');
        }

        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|confirmed',
        ]);
        $new_password = $request->new_password;
        $password_updated = User::where('username', 'admin')->update(['employee_password' => $new_password]);
        if ($password_updated) {
            return redirect()->back()->with('success', 'Password has been changed!');
        }
        return redirect()->back()->with('error', 'Something went wrong!');
    })->name('changePassword');
});

Route::get('/logout', function (){
    session()->flush();
    return redirect('/');
})->name('logout');
