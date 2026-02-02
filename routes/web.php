<?php

use App\Http\Controllers\BarmanController;
use App\Http\Controllers\ButcherController;
use App\Http\Controllers\ChefController;
use App\Http\Controllers\FoodController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\TagController;
use App\Http\Controllers\WaiterController;
use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\BarmanMiddleware;
use App\Http\Middleware\ButcherMiddleware;
use App\Http\Middleware\ChefMiddleware;
use App\Http\Middleware\WaiterMiddleware;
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

    if ($user) {
        $employee_password = $user->employee_password;
    } else {
        // Handle the case where the user is not found
        $employee_password = null; // Or set a default value
    }

    return view('index', compact('employee_password'));
})->name('landing');

// waiter index page
Route::get('/waiter', [WaiterController::class, 'waiter_selector'])->name('waiter')->middleware(WaiterMiddleware::class);
Route::get('/waiter-page/{id}', [WaiterController::class, 'waiterPage'])->name('waiter-page')->middleware(WaiterMiddleware::class);

// add orders
Route::post('/add-orders', [OrderController::class, 'store'])->name('add-orders');

Route::get('/login-page', [LoginController::class, 'loginPage'])->name('login-page');
Route::post('/login', [LoginController::class, 'login'])->name('login');

Route::get('/chef', [ChefController::class, 'index'])->name('chef')->middleware(ChefMiddleware::class);
Route::post('/update-order', [OrderController::class, 'update'])->name('update-order');

Route::get('/barman', [BarmanController::class, 'index'])->name('barman')->middleware(BarmanMiddleware::class);
Route::get('/butcher', [ButcherController::class, 'index'])->name('butcher')->middleware(ButcherMiddleware::class);
Route::post('/butcher-approve', [OrderController::class, 'butcherApprove'])->name('butcher-approve')->middleware(ButcherMiddleware::class);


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
    Route::get('/confirm-delete-waiter/{id}', [WaiterController::class, 'confirmDestroy'])->name('confirm-delete-waiter')->middleware(AdminMiddleware::class);
    Route::post('/delete-waiter/{id}', [WaiterController::class, 'destroy'])->name('delete-waiter')->middleware(AdminMiddleware::class);

    // Food routes
    Route::get('/foods', [FoodController::class, 'index'])->name('view-foods')->middleware(AdminMiddleware::class);
    Route::get('/add-food', [FoodController::class, 'create'])->name('add-food')->middleware(AdminMiddleware::class);
    Route::post('/add-food', [FoodController::class, 'store'])->name('add-food')->middleware(AdminMiddleware::class);
    Route::get('/edit-food/{id}', [FoodController::class, 'edit'])->name('edit-food')->middleware(AdminMiddleware::class);
    Route::post('/update-food/{id}', [FoodController::class, 'update'])->name('update-food')->middleware(AdminMiddleware::class);
    Route::get('/confirm-delete-food/{id}', [FoodController::class, 'confirmDestroy'])->name('confirm-delete-food')->middleware(AdminMiddleware::class);
    Route::post('/delete-food/{id}', [FoodController::class, 'destroy'])->name('delete-food')->middleware(AdminMiddleware::class);
    Route::get('/payments', [PaymentController::class, 'index'])->name('view-payments')->middleware(AdminMiddleware::class);
    Route::get('/edit-payment/{id}', [PaymentController::class, 'edit'])->name('edit-payment')->middleware(AdminMiddleware::class);
    Route::get('/confirm-delete-payment/{id}', [PaymentController::class, 'confirmDestroy'])->name('confirm-delete-payment')->middleware(AdminMiddleware::class);
    Route::post('/pay', [PaymentController::class, 'store'])->name('pay')->middleware(AdminMiddleware::class);
    Route::get('/change_employee_password', function (){
        return view('admin.change_password');
    })->name('change_employee_password')->middleware(AdminMiddleware::class);
    Route::post('change_employee_password', function (Request $request) {
        $given_current_password = $request->current_password;
        $user = User::where('role', 'admin')->first();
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
    })->name('changePassword')->middleware(AdminMiddleware::class);

    Route::get('/tags', [TagController::class, 'index'])->name('tags')->middleware(AdminMiddleware::class);
    Route::get('/add-tag', [TagController::class, 'create'])->name('add-tag-form')->middleware(AdminMiddleware::class);
    Route::get('/edit-tag/{id}', [TagController::class, 'edit'])->name('edit-tag')->middleware(AdminMiddleware::class);
    Route::post('/add-tag', [TagController::class, 'store'])->name('add-tag')->middleware(AdminMiddleware::class);
    Route::put('/update-tag/{id}', [TagController::class, 'update'])->name('update-tag')->middleware(AdminMiddleware::class);
    Route::get('/confirm-delete-tag/{id}', [TagController::class, 'confirmDestroy'])->name('confirm-delete-tag')->middleware(AdminMiddleware::class);
    Route::delete('/delete-tag/{id}', [TagController::class, 'destroy'])->name('delete-tag')->middleware(AdminMiddleware::class);

    Route::post('change_admin_password', function (Request $request) {
        // Fetch the current password input from the request
        $given_current_password = $request->current_password;

        // Retrieve the admin user by username
        $user = User::where('username', 'admin')->first();

        // Fetch the current encrypted password from the database
        $current_password = $user->password;

        // Compare the MD5 hash of the given current password with the stored password
        if (md5($given_current_password) != $current_password) {
            return back()->with('error', 'Wrong current password!');
        }

        // Validate the new password and confirmation
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|confirmed',
        ]);

        // Encrypt the new password using MD5
        $new_password = md5($request->new_password);

        // Update the password in the database
        $password_updated = User::where('username', 'admin')->update(['password' => $new_password]);

        // Check if the password update was successful
        if ($password_updated) {
            return redirect()->back()->with('success', 'Password has been changed!');
        }

        // Return an error message if something went wrong
        return redirect()->back()->with('error', 'Something went wrong!');
    })->name('change-admin-password')->middleware(AdminMiddleware::class);

    Route::get('/orders/{parameter?}', [ChefController::class, 'index'])->name('view-orders')->middleware(AdminMiddleware::class);
});

Route::get('/payments/filter', [PaymentController::class, 'filterPayments']);
Route::delete('/payments/{id}', [PaymentController::class, 'destroy'])->name('delete-payment');
Route::put('/update-payment/{id}', [PaymentController::class, 'update'])->name('update-payment');


Route::get('/logout', function (){
    session()->flush();
    return redirect('/');
})->name('logout');


Route::get('/get-orders-by-date', [PaymentController::class, 'getOrdersByDate']);
