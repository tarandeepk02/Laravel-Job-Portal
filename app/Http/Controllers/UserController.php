<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Helpers\Helper;
use Auth;
use Exception;
use \Carbon\Carbon;
use App\Models\Job;
use DB;
use App\Models\JobApplication;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class UserController extends Controller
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
        $user = Auth::guard('web')->user();
        $appliedJobs = JobApplication::where('user_id', $user->id)->count();
        $savedJobs = DB::table('saved_jobs')
            ->where('user_id', $user->id)
            ->count();
        $interviews = JobApplication::where('user_id', $user->id)
            ->where('status', 'interview')
            ->count();
        $recentApplications = \App\Models\JobApplication::with('job.employer')
            ->where('user_id', $user->id)
            ->latest()
            ->take(5)
            ->get();
        return view('user.dashboard', compact('appliedJobs', 'savedJobs', 'interviews', 'recentApplications'));
    }
    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Provider  $provider
     * @return \Illuminate\Http\Response
     */
    public function profile()
    {
        return view('user.account.profile');
    }
    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Provider  $provider
     * @return \Illuminate\Http\Response
     */
    public function profile_update(Request $request)
    {
        $user = auth('web')->user();
        $rules = [
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id),],
            'phone' => 'required|string|max:30',
        ];
        if ($user->role === 'employer') {
            $rules = array_merge($rules, [
                'company_name' => 'required|string|max:255',
                'company_email' => 'required|email|max:255',
                'company_phone' => 'required|string|max:30',
                'company_address' => 'required|string|max:1000',
                'company_logo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            ]);
        }
        $validated = $request->validate($rules);
        $newLogo = null;
        $oldLogo = null;
        if ($user->role === 'employer' && $request->hasFile('company_logo')) {
            $newLogo = $request->file('company_logo')->store('company-logos', 'public');
        }
        try {
            DB::transaction(function () use ($user, $validated, &$oldLogo, $newLogo) {
                $user->name = $validated['name'];
                $user->email = $validated['email'];
                $user->phone = $validated['phone'];
                if ($user->role === 'employer') {
                    $user->company_name = $validated['company_name'];
                    $user->company_email = $validated['company_email'];
                    $user->company_phone = $validated['company_phone'];
                    $user->company_address = $validated['company_address'];
                    if ($newLogo) {
                        $oldLogo = $user->company_logo;
                        $user->company_logo = $newLogo;
                    }
                }
                $user->save();
            });
        } catch (\Throwable $e) {
            if ($newLogo) {
                Storage::disk('public')->delete($newLogo);
            }
            throw $e;
        }
        if ($newLogo && $oldLogo) {
            Storage::disk('public')->delete($oldLogo);
        }
        return back()->with('flash_success', 'Profile updated successfully.');
    }
    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Provider  $provider
     * @return \Illuminate\Http\Response
     */
    public function password()
    {
        return view('user.account.change-password');
    }
    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Provider  $provider
     * @return \Illuminate\Http\Response
     */
    public function password_update(Request $request)
    {
        $this->validate($request, [
            'old_password' => ['required', 'current_password:web'],
            'new_password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);
        try {
            $Admin = User::find(Auth::guard('web')->user()->id);
            if (password_verify($request->old_password, $Admin->password)) {
                $Admin->password = bcrypt($request->new_password);
                $Admin->save();
                return redirect()->back()->with('flash_success', 'Password Updated');
            }
        } catch (Exception $e) {
            return back()->with('flash_error', 'Something Went Wrong!');
        }
    }
    public function job_apply(Request $request, Job $job)
    {
        $user = auth('web')->user();
        abort_unless($user && $user->role === 'jobseeker', 403);
        $validated = $request->validate([
            'cover_letter' => 'required|string|max:5000',
            'resume' => 'required|file|mimes:pdf,doc,docx|max:5120',
        ]);
        if ($job->status !== 'Published' || ($job->published_at && $job->published_at->isFuture()) || ($job->expires_at && $job->expires_at->isPast())) {
            return back()->with('flash_error', 'This job is no longer accepting applications.');
        }
        if (JobApplication::where('job_id', $job->id)
            ->where('user_id', $user->id)
            ->exists()
        ) {
            return back()->with('flash_error', 'You have already applied for this job.');
        }
        $resumePath = $request->file('resume')
            ->store('job-resumes', 'local');
        try {
            DB::transaction(function () use ($user, $job, $validated, $resumePath) {
                JobApplication::create([
                    'job_id' => $job->id,
                    'user_id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'phone' => $user->phone,
                    'cover_letter' => $validated['cover_letter'],
                    'resume' => $resumePath,
                    'status' => 'Pending',
                ]);
            });
        } catch (\Throwable $e) {
            Storage::disk('local')->delete($resumePath);
            throw $e;
        }
        return back()->with('flash_success', 'Your application has been submitted successfully.');
    }
    public function applications()
    {
        $applications = JobApplication::with(['job.employer'])
            ->where('user_id', Auth::guard('web')->id())
            ->latest()
            ->paginate(10);
        return view('user.job.applications', compact('applications'));
    }
    public function applicationShow($id)
    {
        //dd('Controller reached', $id, auth('web')->id());
        $application = JobApplication::with(['job.employer'])
            ->where('user_id', auth('web')->id())
            ->findOrFail($id);
        return view('user.job.application-details', compact('application'));
    }
    public function applicationResume($id)
    {
        $user = auth('web')->user();
        abort_unless($user && $user->role === 'jobseeker', 403);
        $application = JobApplication::where('user_id', $user->id)->findOrFail($id);
        abort_unless($application->resume && Storage::disk('local')->exists($application->resume), 404);
        return Storage::disk('local')->download($application->resume);
    }
    public function saveJob($id)
    {
        abort_unless(auth('web')->check() && auth('web')->user()->role === 'jobseeker', 403);
        $job = Job::where('status', 'Published')->findOrFail($id);
        DB::table('saved_jobs')->insertOrIgnore([
            'user_id' => auth('web')->id(),
            'job_id' => $job->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        return back()->with('flash_success', 'Job saved successfully.');
    }
    public function savedJobs()
    {
        abort_unless(auth('web')->check() && auth('web')->user()->role === 'jobseeker', 403);
        $savedJobs = Job::with('employer')
            ->join('saved_jobs', 'jobs.id', '=', 'saved_jobs.job_id')
            ->where('saved_jobs.user_id', auth('web')->id())
            ->select('jobs.*')
            ->orderByDesc('saved_jobs.created_at')
            ->paginate(10);
        return view('user.job.saved-jobs', compact('savedJobs'));
    }
    public function removeSavedJob($id)
    {
        abort_unless(auth('web')->check() && auth('web')->user()->role === 'jobseeker', 403);
        DB::table('saved_jobs')
            ->where('user_id', auth('web')->id())
            ->where('job_id', $id)
            ->delete();
        return back()->with('flash_success', 'Job removed from saved jobs successfully.');
    }
}
