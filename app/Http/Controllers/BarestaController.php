<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class BarestaController extends Controller
{
    public function index(Request $request)
    {
        $recentOrders = Order::where('status', 'pending')
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        // Check if the request is an AJAX call
        if ($request->ajax()) {
            return view('baresta.partials.orders_table', compact('recentOrders'))->render();
        }

        return view('baresta.index', compact('recentOrders'));
    }
}
