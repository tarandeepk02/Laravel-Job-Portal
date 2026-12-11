<?php

namespace App\Http\Controllers\Resource;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Job;
use App\Models\JobApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserResource extends Controller
{
    /**
     * Display all users with optional role filtering.
     */
    public function index(Request $request)
    {
        $role = $request->query('role');
        $users = User::query()
            ->when($role, function ($query) use ($role) {
                $query->where('role', $role);
            })
            ->latest()
            ->get();
        return view('admin.user.index', compact('users', 'role'));
    }
    /**
     * Show create user form.
     */
    public function create(Request $request) {}
    /**
     * Store new user.
     */
    public function store(Request $request) {}
    /**
     * Display user details.
     */
    public function show($id)
    {
        $user = User::findOrFail($id);
        $jobs = collect();
        $applications = collect();
        if ($user->role === 'employer') {
            $jobs = Job::where('employer_id', $user->id)
                ->withCount('applications')
                ->latest()
                ->get();
        } elseif ($user->role === 'jobseeker') {
            $applications = JobApplication::with('job')
                ->where('user_id', $user->id)
                ->latest()
                ->get();
        }
        return view('admin.user.show', compact('user', 'jobs', 'applications'));
    }
    /**
     * Show edit user form.
     */
    public function edit($id) {}
    /**
     * Update user details.
     */
    public function update(Request $request, $id) {}
    /**
     * Delete user.
     */
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        // Prevent deleting the currently logged-in account.
        if (auth()->id() === $user->id) {
            return back()->with('error', 'You cannot delete your own account.');
        }
        $role = $user->role;
        $user->delete();
        return redirect()->route('admin.user.index', ['role' => $role])->with('success', 'User deleted successfully.');
    }
}
