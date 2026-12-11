<?php

namespace App\Http\Controllers\UserAuth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use App\Models\User;

class LoginController extends Controller
{
    /**
     * Create a new controller instance.
     */
    public function __construct() {}
    /**
     * Show the user login form.
     */
    public function showLoginForm()
    {
        return view('user.auth.login');
    }
    /**
     * Get the user authentication guard.
     */
    protected function guard()
    {
        return Auth::guard('web');
    }
    /**
     * Handle user login.
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
            'role' => 'required|in:employer,jobseeker',
        ]);
        $credentials = $request->only('email', 'password');
        $credentials['role'] = $request->role;
        $guard = $request->role == 'employer' ? 'employer' : 'web';
        if (Auth::guard($guard)->attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return $request->role == 'employer' ? redirect('employer/dashboard') : redirect('user/dashboard');
        }
        return back()->withErrors(['email' => 'Invalid email or password.',])->onlyInput('email', 'role');
    }
    protected function authenticated(Request $request, $user)
    {
        if ($user->role === 'employer') {
            return redirect('employer/dashboard');
        }
        return redirect('user/dashboard');
    }
    /**
     * Logout user.
     */
    public function logout(Request $request)
    {
        if (Auth::guard('employer')->check()) {
            Auth::guard('employer')->logout();
        }
        if (Auth::guard('web')->check()) {
            Auth::guard('web')->logout();
        }
        $request->session()->regenerateToken();
        return redirect('user/login');
    }
}
