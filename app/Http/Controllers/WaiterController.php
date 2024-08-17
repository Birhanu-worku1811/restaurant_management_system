<?php

namespace App\Http\Controllers;

use App\Models\Food;
use Illuminate\Http\Request;

class WaiterController extends Controller
{
    public function index()
    {
        $foods = Food::all();
        return view('waiter.index', ['foods' => $foods]);
    }
}
