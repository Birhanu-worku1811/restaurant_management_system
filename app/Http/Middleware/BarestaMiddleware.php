<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class BarestaMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->cookie('baresta_logged_in') !== 'true') {
            // Redirect to the landing page if the cookie is not set or its value is not 'true'
            return redirect()->route('landing')->with('error', 'You are not authorized to access this page');
        }
        return $next($request);
    }
}
