<?php

namespace App\Http\Controllers\Resource;

use App\Models\Job;
use App\Models\JobApplication;
use App\Models\Admin;
use Illuminate\Http\Request;
use App\Helpers\Helper;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use App\Http\Controllers\Controller;
use Exception;
use Storage;
use DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use App\Http\Requests\StoreJobRequest;
use App\Services\JobService;
use Illuminate\Support\Facades\Validator;

class JobResource extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct() {}
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $jobs = Job::orderBy('created_at', 'desc')->get();
        return view('admin.job.index', [
            'jobs' => $jobs,
            'totalJobs' => Job::count(),
            'publishedJobs' => Job::where('status', 'Published')->count(),
            'pendingJobs' => Job::where('status', 'Pending')->count(),
            'closedJobs' => Job::where('status', 'Closed')->count(),
        ]);
    }
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $categories = collect();
        $employers = collect();
        return view('admin.job.create', compact('categories', 'employers'));
    }
    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */

    public function store(StoreJobRequest $request, JobService $jobService)
    {
        $adminData = Validator::make($request->all(), [
            'employer_id' => 'required|integer',
            'status' => 'required|in:Draft,Pending,Published,Rejected,Closed,Expired',
            'is_featured' => 'required|boolean',
            'is_urgent' => 'required|boolean',
        ])->validate();
        try {
            $data = array_merge($request->validated(), $adminData);
            $data['show_salary'] = $request->boolean('show_salary');
            $data['is_featured'] = $request->boolean('is_featured');
            $data['is_urgent'] = $request->boolean('is_urgent');
            // Publishing date
            if ($data['status'] == 'Published') {
                $data['published_at'] = $data['published_at'] ?? now();
                $data['approved_by'] = auth()->guard('admin')->id();
                $data['approved_at'] = now();
            } else {
                $data['published_at'] = $data['published_at'] ?? null;
                $data['approved_by'] = null;
                $data['approved_at'] = null;
            }
            $jobService->create($data);
            return redirect()->route('admin.job.index')->with('flash_success', 'Job Details Saved Successfully');
        } catch (\Exception $e) {
            report($e);
            return back()->withInput()->with('flash_error', 'Something went wrong. Please try again later');
        }
    }
    /**
     * Display the specified resource.
     *
     * @param  \App\User  $user
     * @return \Illuminate\Http\Response
     */
    public function show($id) {}
    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\User  $user
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        try {
            $job = Job::findOrFail($id);
            return view('admin.job.edit', compact('job'));
        } catch (ModelNotFoundException $e) {
            return $e;
        }
    }
    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\User  $user
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id, JobService $jobService)
    {
        $job = Job::findOrFail($id);
        // Validate common job fields
        $validated = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'job_code' => ['nullable', 'string', 'max:255', Rule::unique('jobs', 'job_code')->ignore($job->id),],
            'category_id' => 'nullable|integer|exists:categories,id',
            'description' => 'required|string',
            'job_type' => 'required|in:Full Time,Part Time,Contract,Temporary,Internship,Freelance',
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
            'employer_id' => 'nullable|integer|exists:users,id',
            'status' => 'required|in:Draft,Pending,Published,Rejected,Closed,Expired',
            'is_featured' => 'required|boolean',
            'is_urgent' => 'required|boolean',
            'published_at' => 'nullable|date',
            'expires_at' => 'nullable|date|after:published_at',
        ])->validate();
        try {
            $validated['show_salary'] = $request->boolean('show_salary');
            $validated['is_featured'] = $request->boolean('is_featured');
            $validated['is_urgent'] = $request->boolean('is_urgent');
            // Set publishing information
            if ($validated['status'] === 'Published') {
                $validated['published_at'] =
                    $validated['published_at'] ?? $job->published_at ?? now();
                if (!$job->approved_at) {
                    $validated['approved_by'] = auth()->guard('admin')->id();
                    $validated['approved_at'] = now();
                }
            } else {
                $validated['published_at'] = null;
                $validated['approved_by'] = null;
                $validated['approved_at'] = null;
            }
            // Update job using shared service
            $jobService->update($job, $validated);
            return redirect()->route('admin.job.index')->with('flash_success', 'Job Details Updated Successfully');
        } catch (\Exception $e) {
            report($e);
            return back()->withInput()->with('flash_error', 'Something went wrong. Please try again later');
        }
    }
    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\User  $user
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        try {
            Job::find($id)->delete();
            return back()->with('message', 'Job deleted successfully');
        } catch (Exception $e) {
            return back()->with('flash_error', 'Job Not Found');
        }
    }
    public function job_application()
    {
        $applications = JobApplication::with('job')->latest()->get();
        return view('admin.job.application', compact('applications'));
    }
    public function download_resume(JobApplication $application)
    {
        if (!$application->resume || !Storage::disk('local')->exists($application->resume)) {
            abort(404, 'Resume not found.');
        }
        return Storage::disk('local')->download($application->resume);
    }
    public function show_application(JobApplication $application)
    {
        $application->load('job');
        return view('admin.job.show_application', compact('application'));
    }
}
