<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function loginPage()
    {
        return view('login');
    }

    public function login(Request $request){
        $credentials = $request->only('username', 'password');
        $query = DB::table('employees')
            ->where('username', $credentials['username'])
            ->where('password', $credentials['password'])
            ->first();

        if (!$query) {
            $query = DB::table('users')
                ->where('username', $credentials['username'])
                ->where('password', $credentials['password'])
                ->first();
            $user_is_admin = true;
        }

        if ($query){
            session(['user_id' => $query->id]);
            if (isset($user_is_admin)){
                return redirect()->route('admin.index');
            } elseif ($query->role == 'waiter'){
                return redirect()->route('waiter');
            } elseif ($query->role == 'barman'){
                return redirect()->route('barman');
            } elseif ($query->role == 'butcher'){
                return redirect()->route('butcher');
            }else {
                return redirect()->route('chef');
            }
        }

        return redirect()->back()->with('error', 'Invalid username or password');

    }
}
