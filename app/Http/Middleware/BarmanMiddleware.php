<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class BarmanMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->cookie('barman_logged_in') !== 'true') {
            return redirect()->route('landing')->with('error', 'You are not authorized to access this page');
        }
        return $next($request);
    }
}
