<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use App\Models\Job;
use App\Models\Category;
use App\Models\JobApplication;
use App\Http\Requests\StoreJobRequest;
use App\Services\JobService;
use Illuminate\Support\Facades\Validator;
use Storage;

class EmployerController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:employer');
    }
    // Check employer authorization
    private function employer()
    {
        $user = Auth::guard('employer')->user();
        abort_unless($user && $user->role === 'employer', 403);
        return $user;
    }
    // Find only jobs belonging to the employer
    private function findJob($id)
    {
        return Job::where('employer_id', $this->employer()->id)->findOrFail($id);
    }
    // Validate job information
    private function validateJob(Request $request)
    {
        return $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'description' => 'required|string',
            'responsibilities' => 'nullable|string',
            'requirements' => 'nullable|string',
            'benefits' => 'nullable|string',
            'job_type' => 'required|string|max:50',
            'workplace_type' => 'required|string|max:50',
            'experience_level' => 'nullable|string|max:50',
            'education_level' => 'nullable|string|max:100',
            'min_experience' => 'nullable|integer|min:0',
            'max_experience' => 'nullable|integer|gte:min_experience',
            'salary_min' => 'nullable|numeric|min:0',
            'salary_max' => 'nullable|numeric|gte:salary_min',
            'salary_currency' => 'nullable|string|size:3',
            'salary_period' => 'nullable|string|max:30',
            'show_salary' => 'nullable|boolean',
            'address' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'country' => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:20',
            'vacancies' => 'nullable|integer|min:1',
            'application_email' => 'nullable|email|max:255',
            'application_url' => 'nullable|url|max:2048',
            'application_deadline' => 'nullable|date|after_or_equal:today',
        ]);
    }
    // Employer Dashboard
    public function dashboard()
    {
        $employer = $this->employer();
        $jobs = Job::where('employer_id', $employer->id);
        $totalJobs = (clone $jobs)->count();
        $activeJobs = (clone $jobs)
            ->where('status', 'Published')
            ->where(function ($query) {
                $query->whereNull('published_at')->orWhere('published_at', '<=', now());
            })
            ->where(function ($query) {
                $query->whereNull('expires_at')->orWhere('expires_at', '>', now());
            })
            ->count();
        $recentJobs = (clone $jobs)->latest()->paginate(10);
        $applications = JobApplication::whereHas('job', fn($q) => $q->where('employer_id', auth()->id()))->count();
        return view('employer.dashboard', compact('totalJobs', 'activeJobs', 'recentJobs', 'applications'));
    }
    // List Employer Jobs
    public function job()
    {
        $employer = $this->employer();
        $jobs = Job::with('category')->where('employer_id', $employer->id)->latest()->paginate(10);
        return view('employer.job.index', compact('jobs'));
    }
    // Add Job Form
    public function createJob()
    {
        $this->employer();
        $categories = Category::orderBy('name')->get();
        return view('employer.job.create', compact('categories'));
    }
    // Store Job
    public function storeJob11111(Request $request)
    {
        $employer = $this->employer();
        $data = $this->validateJob($request);
        $data['employer_id'] = $employer->id;
        $data['slug'] = Str::slug($data['title']) . '-' . Str::lower(Str::random(8));
        $data['job_code'] = 'JOB-' . strtoupper(Str::random(10));
        $data['show_salary'] = $request->boolean('show_salary');
        $data['vacancies'] = $data['vacancies'] ?? 1;
        $data['status'] = 'Pending';
        $data['is_featured'] = false;
        $data['is_urgent'] = false;
        $data['views'] = 0;
        $data['approved_by'] = null;
        $data['approved_at'] = null;
        $data['rejection_reason'] = null;
        $data['published_at'] = null;
        $data['expires_at'] = null;
        Job::create($data);
        return redirect()->route('employer.job')->with('flash_success', 'Job submitted for approval successfully.');
    }
    public function storeJob(StoreJobRequest $request, JobService $jobService)
    {
        $employer = $this->employer();
        $data = $request->validated();
        // Employer information
        $data['employer_id'] = $employer->id;
        // Salary
        $data['show_salary'] = $request->boolean('show_salary');
        // Employer jobs require admin approval
        $data['status'] = 'Pending';
        // Employer cannot set these fields
        $data['is_featured'] = false;
        $data['is_urgent'] = false;
        // Approval information
        $data['approved_by'] = null;
        $data['approved_at'] = null;
        $data['rejection_reason'] = null;
        // Publishing
        $data['published_at'] = null;
        $data['expires_at'] = null;
        // Save using shared service
        $jobService->create($data);
        return redirect()->route('employer.job')->with('flash_success', 'Job submitted for approval successfully.');
    }
    // View Job
    public function showJob($id)
    {
        $job = $this->findJob($id);
        return view('employer.job.show', compact('job'));
    }
    // Edit Job Form
    public function editJob($id)
    {
        $job = $this->findJob($id);
        abort_unless(in_array($job->status, ['Draft', 'Pending', 'Rejected']), 403);
        $categories = Category::orderBy('name')->get();
        return view('employer.job.edit', compact('job', 'categories'));
    }
    // Update Job
    public function updateJob(Request $request, $id, JobService $jobService)
    {
        $employer = $this->employer();
        // Employer can update only their own job
        $job = Job::where('employer_id', $employer->id)->findOrFail($id);
        $validated = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'category_id' => 'nullable|integer|exists:categories,id',
            'description' => 'required|string',
            'job_type' => ['required', Rule::in(['Full Time', 'Part Time', 'Contract', 'Temporary', 'Internship', 'Freelance',]),],
            'workplace_type' => 'required|in:On Site,Remote,Hybrid',
            'experience_level' => 'nullable|string|max:255',
            'education_level' => 'nullable|string|max:255',
            'min_experience' => 'nullable|integer|min:0|max:255',
            'max_experience' => 'nullable|integer|min:0|max:255|gte:min_experience',
            'salary_min' => 'nullable|numeric|min:0',
            'salary_max' => 'nullable|numeric|min:0|gte:salary_min',
            'salary_currency' => 'required|size:3',
            'salary_period' => 'required|in:Hourly,Monthly,Yearly',
            'show_salary' => 'required|boolean',
            'address' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:255',
            'state' => 'nullable|string|max:255',
            'country' => 'nullable|string|max:255',
            'postal_code' => 'nullable|string|max:255',
            'vacancies' => 'required|integer|min:1',
        ])->validate();
        try {
            $validated['show_salary'] = $request->boolean('show_salary');
            // Re-submit for approval
            $validated['status'] = 'Pending';
            // Prevent employer from modifying admin settings
            $validated['is_featured'] = false;
            $validated['is_urgent'] = false;
            // Clear previous approval
            $validated['approved_by'] = null;
            $validated['approved_at'] = null;
            $validated['rejection_reason'] = null;
            // Clear publishing information
            $validated['published_at'] = null;
            $validated['expires_at'] = null;
            // Update using shared service
            $jobService->update($job, $validated);
            return redirect()->route('employer.job')->with('flash_success', 'Job updated and submitted for approval successfully.');
        } catch (\Exception $e) {
            report($e);
            return back()->withInput()->with('flash_error', 'Something went wrong. Please try again.');
        }
    }
    // Delete Job
    public function deleteJob($id)
    {
        $job = $this->findJob($id);
        abort_unless(in_array($job->status, ['Draft', 'Pending', 'Rejected']), 403);
        $job->delete();
        return redirect()->route('employer.job')->with('flash_success', 'Job deleted successfully.');
    }
    /*Applications*/
    // View Applications Received
    public function applications()
    {
        $employer = $this->employer();
        $applications = JobApplication::with(['job', 'user'])
            ->whereHas('job', function ($query) use ($employer) {
                $query->where('employer_id', $employer->id);
            })
            ->latest()
            ->paginate(10);
        return view('employer.job.applications', compact('applications'));
    }
    public function applicationShow($id)
    {
        $employer = $this->employer();
        $application = JobApplication::with('job')
            ->whereHas('job', function ($query) use ($employer) {
                $query->where('employer_id', $employer->id);
            })
            ->findOrFail($id);
        return view('employer.job.application-details', compact('application'));
    }
    public function applicationStatus(Request $request, $id)
    {
        $employer = $this->employer();
        $validated = $request->validate(['status' => ['required', Rule::in(['Pending', 'Reviewed', 'Shortlisted', 'Interview', 'Accepted', 'Rejected'])]]);
        $application = JobApplication::whereHas(
            'job',
            function ($query) use ($employer) {
                $query->where('employer_id', $employer->id);
            }
        )->findOrFail($id);
        $application->status = $validated['status'];
        $application->save();
        return back()->with('flash_success', 'Application status updated successfully.');
    }
    public function applicationResume($id)
    {
        $employer = $this->employer();
        $application = JobApplication::with('job')
            ->whereHas('job', function ($query) use ($employer) {
                $query->where('employer_id', $employer->id);
            })
            ->findOrFail($id);
        abort_unless($application->resume && Storage::disk('local')->exists($application->resume), 404);
        return Storage::disk('local')->download($application->resume);
    }
}
