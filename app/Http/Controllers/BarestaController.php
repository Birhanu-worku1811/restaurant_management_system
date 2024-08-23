<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class BarestaController extends Controller
{
    public function index()
    {
        $recentOrders = Order::where('status', 'pending')->orderBy('created_at', 'desc')->take(10)->get();
        return view('baresta.index', compact('recentOrders'));
    }
}
