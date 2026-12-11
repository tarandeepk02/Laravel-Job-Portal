<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Helpers\Helper;
use Auth;
use Exception;
use \Carbon\Carbon;
use DB;
use App\Models\Job;
use App\Models\User;
use App\Models\JobApplication;
use App\Models\Admin;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        //$this->middleware('admin');
    }
    /**
     * Dashboard.
     *
     * @param  \App\Provider  $provider
     * @return \Illuminate\Http\Response
     */
    public function dashboard()
    {
        $totalJobs = Job::count();
        $activeJobs = Job::where('status', 'Published')->count();
        $employers = User::where('role', 'employer')->count();
        $jobseekers = User::where('role', 'jobseeker')->count();
        $applications = JobApplication::count();
        $pendingApprovals = Job::where('status', 'Pending')->count();
        $recentJobs = Job::with('employer')->latest()->take(5)->get();
        return view('admin.dashboard', compact(
            'totalJobs',
            'activeJobs',
            'employers',
            'jobseekers',
            'applications',
            'pendingApprovals',
            'recentJobs'
        ));
    }
    public function history()
    {
        $activities = LoginActivity::where('admin_id', Auth::guard('admin')->user()->id)->orderBy('created_at', 'desc')->paginate(15);
        return view('admin.account.history', compact('activities'));
    }
    /**
     * Update Profile
     *
     * @param  \App\Provider  $provider
     * @return \Illuminate\Http\Response
     */
    public function profile()
    {
        $admin = Auth::guard('admin')->user();
        return view('admin.account.profile', compact('admin'));
    }
    /**
     * Update Profile
     *
     * @param  \App\Provider  $provider
     * @return \Illuminate\Http\Response
     */
    public function profile_update(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', 'max:255', Rule::unique('admins', 'email')->ignore(Auth::guard('admin')->id()),],
            'phone' => 'nullable|string|max:30',
            'picture' => 'nullable|image|mimes:jpeg,jpg,png,webp|max:2048',
        ]);
        $adminId = Auth::guard('admin')->id();
        $admin = DB::table('admins')->where('id', $adminId)->first();
        if (!$admin) {
            return back()->with('flash_error', 'Admin not found.');
        }
        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'updated_at' => now(),
        ];
        if ($request->hasFile('picture')) {
            $data['picture'] = $request->file('picture')->store('admin/profile', 'public');
        }
        DB::table('admins')->where('id', $adminId)->update($data);
        return back()->with('flash_success', 'Profile updated successfully.');
    }
    /**
     * Update Password
     *
     * @param  \App\Provider  $provider
     * @return \Illuminate\Http\Response
     */
    public function password()
    {
        $admin = Auth::guard('admin')->user();
        return view('admin.account.change-password', compact('admin'));
    }
    /**
     * Update Password
     *
     * @param  \App\Provider  $provider
     * @return \Illuminate\Http\Response
     */
    public function password_update(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|min:8|confirmed',
        ]);
        $admin = Admin::findOrFail(Auth::guard('admin')->id());
        if (!Hash::check($request->current_password, $admin->password)) {
            return back()->with('flash_error', 'Current password is incorrect.');
        }
        $admin->password = Hash::make($request->password);
        $admin->save();
        return back()->with('flash_success', 'Password updated successfully.');
    }
}
