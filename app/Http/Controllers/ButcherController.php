<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class ButcherController extends Controller
{
    public function index(Request $request)
    {
        $recentOrders = Order::where('status', 'pending')
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        if ($request->ajax()) {
            return view('butcher.partials.orders_table', compact('recentOrders'))->render();
        }

        return view('butcher.index', compact('recentOrders'));
    }
}
