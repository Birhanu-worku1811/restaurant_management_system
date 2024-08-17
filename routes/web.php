<?php

use App\Http\Controllers\WaiterController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
});

Route::get('/waiter', [WaiterController::class, 'index'])->name('waiter');
