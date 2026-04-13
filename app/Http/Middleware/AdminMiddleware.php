<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        // Check if user is logged in
        if (Auth::check()) {
            // Check if user role is 'admin'
            if (Auth::user()->role === 'admin') {
                return $next($request); // allow access
            } else {
                // user is logged in but not admin
                abort(403, 'Access denied. You are not an admin.');
            }
        }

        // user not logged in, redirect to login page
        return redirect()->route('login');
    }
}