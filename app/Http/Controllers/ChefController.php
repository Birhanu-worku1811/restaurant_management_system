<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class ChefController extends Controller
{
    public function index(Request $request, $admin = false)
    {
        $recentOrders = Order::where('status', 'pending')
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        // Check if the request is an AJAX call
        if ($request->ajax()) {
            if ($admin){
                return view('admin.orders.partials.orders_table', compact('recentOrders'));
            }
            return view('chef.partials.orders_table', compact('recentOrders'))->render();
        }

        if ($admin){
            return view('admin.orders.index', compact('recentOrders'));
        }

        return view('chef.index', compact('recentOrders'));
    }
}
