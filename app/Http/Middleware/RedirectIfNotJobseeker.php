<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class RedirectIfNotJobseeker
{
    public function handle($request, Closure $next)
    {
        if (!Auth::guard('web')->check()) {
            return redirect()->route('login');
        }

        if (Auth::guard('web')->user()->role !== 'jobseeker') {
            abort(403, 'Unauthorized access.');
        }

        return $next($request);
    }
}