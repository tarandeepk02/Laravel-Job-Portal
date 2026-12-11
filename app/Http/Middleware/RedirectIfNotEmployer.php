<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class RedirectIfNotEmployer
{
    public function handle($request, Closure $next)
    {
        if (!Auth::guard('employer')->check()) {
            return redirect()->route('login');
        }

        if (Auth::guard('employer')->user()->role !== 'employer') {
            abort(403, 'Unauthorized access.');
        }

        return $next($request);
    }
}