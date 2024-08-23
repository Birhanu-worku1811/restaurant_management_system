<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class ChefController extends Controller
{
    public function index(){
        $recentOrders = Order::where('status', 'pending')->orderBy('created_at', 'desc')->take(10)->get();
        return view('chef.index', compact('recentOrders'));
    }
}
