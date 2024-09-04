<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class ChefController extends Controller
{
    public function index(Request $request, $am_admin=false)
    {
        $recentOrders = Order::where('status', 'pending')
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        // Check if the request is an AJAX call
        if ($request->ajax()) {
            return view('chef.partials.orders_table', compact('recentOrders'))->render();
        }

        return view('chef.index', compact('recentOrders', 'am_admin'));
    }
}
