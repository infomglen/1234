<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class SuperAdminOnly
{
    public function handle($request, Closure $next)
    {
        if (!Auth::check() || Auth::user()->role !== 'super_admin') {
            return redirect()->back()->with('error', 'Access denied. Super Admin privileges required.');
        }
        return $next($request);
    }
}
