<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;

class Authenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return string|null
     */
    /*protected function redirectTo($request)
    {
        if (! $request->expectsJson()) {
            return route('login');
        }
    }*/
	
	protected function redirectTo($request)
	{
		if (!$request->expectsJson()) {
	
			if ($request->is('employer') || $request->is('employer/*')) {
				return url('user/login');
			}
	
			if ($request->is('user') || $request->is('user/*')) {
				return url('user/login');
			}
	
			if ($request->is('admin') || $request->is('admin/*')) {
				return url('admin/login');
			}
	
			return url('user/login');
		}
	}
	
	
	
}
