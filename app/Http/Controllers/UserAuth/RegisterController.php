<?php

namespace App\Http\Controllers\UserAuth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Auth\Events\Registered;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use App\Models\User;

class RegisterController extends Controller
{
    use RegistersUsers;

    protected $redirectTo = '/user/dashboard';

    public function __construct()
    {
        $this->middleware('guest:web');
    }

    protected function validator(array $data)
	{
		return Validator::make($data, [
			'role' => ['required', Rule::in(['jobseeker', 'employer'])],
			'name' => 'required|string|max:255',
			'email' => 'required|string|email|max:255|unique:users,email',
			'phone' => ['required', 'regex:/^[0-9]{10}$/'],
			'password' => 'required|string|min:8|confirmed',
		], [
			'phone.regex' => 'Please enter a valid 10-digit phone number.',
		]);
	}

    protected function create(array $data)
    {
        return User::create([
            'name' => $data['name'],
            'email' => $data['email'],
			'phone' => $data['phone'],
            'role' => $data['role'],
            'password' => Hash::make($data['password']),
        ]);
    }

    protected function guard()
    {
        return Auth::guard('web');
    }

    public function showRegistrationForm()
    {
        return view('user.auth.register');
    }

    public function register(Request $request)
    {
        $this->validator($request->all())->validate();

        event(new Registered(
            $user = $this->create($request->all())
        ));

        $this->guard()->login($user);

        $request->session()->regenerate();

        if ($user->role === 'employer') {
            return redirect('/employer/dashboard');
        }

        return redirect('/user/dashboard');
    }
}
