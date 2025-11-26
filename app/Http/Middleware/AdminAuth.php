<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminAuth {
    /**
     * Handle an incoming request.
     * If admin session isn't present, redirect to admin login.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next) {
        if (!session('admin_logged_in')) {
            if ($request->expectsJson()) {
                return response()->json(['error' => 'Unauthenticated.'], 401);
            }

            return redirect()->route('admin.login')->withErrors(['login' => 'Please login to access admin area.']);
        }

        return $next($request);
    }
}
