<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Job;
use App\Models\User;
use App\Models\Contact;
use DB;
use Auth;

class HomeController extends Controller
{
    public function home(Request $request)
    {
        $categories = Category::withCount('jobs')->where('status', 'Active')->orderBy('sort_order', 'asc')->get();
        $jobs = Job::with('employer')->where('status', 'Published')->orderByDesc('published_at')->take(8)->get();
        $employers = User::where('role', 'employer')
            ->whereNotNull('company_name')
            ->latest()
            ->take(6)
            ->get();

        $stats = [
            'jobs' => \App\Models\Job::where('status', 'Published')->count(),
            'companies' => \App\Models\User::where('role', 'employer')->count(),
            'categories' => \App\Models\Category::count(),
            'jobseekers' => \App\Models\User::where('role', 'jobseeker')->count(),
        ];
        return view('home', compact('categories', 'jobs', 'employers', 'stats'));
    }
    public function job_details($slug)
    {
        $isAdmin = Auth::guard('admin')->check();
        $isEmployer = Auth::guard('employer')->check();
        $job = Job::with('employer')
            ->where('slug', $slug)
            ->where(function ($query) use ($isAdmin, $isEmployer) {
                // Publicly available jobs
                $query->where(function ($q) {
                    $q->where('status', 'Published')
                        ->where(function ($q) {
                            $q->whereNull('published_at')->orWhere('published_at', '<=', now());
                        })
                        ->where(function ($q) {
                            $q->whereNull('expires_at')->orWhere('expires_at', '>', now());
                        });
                });
                // Admin or employer preview
                if ($isAdmin || $isEmployer) {
                    $query->orWhere(function ($q) use ($isAdmin) {
                        $q->whereIn('status', ['Draft', 'Pending', 'Rejected']);
                        // Employer can only preview their own jobs
                        if (!$isAdmin) {
                            $q->where('employer_id', Auth::guard('employer')->id());
                        }
                    });
                }
            })
            ->firstOrFail();
        $relatedJobs = Job::with('employer')
            ->where('id', '!=', $job->id)
            ->where('status', 'Published')
            ->where('category_id', $job->category_id)
            ->where(function ($query) {
                $query->whereNull('published_at')->orWhere('published_at', '<=', now());
            })
            ->where(function ($query) {
                $query->whereNull('expires_at')->orWhere('expires_at', '>', now());
            })
            ->latest('published_at')
            ->take(4)
            ->get();
        $isSaved = auth('web')->check()
            ? DB::table('saved_jobs')
            ->where('user_id', auth('web')->id())
            ->where('job_id', $job->id)
            ->exists()
            : false;
        return view('job_details', compact('job', 'relatedJobs', 'isSaved'));
    }
    public function jobs(Request $request)
    {
        $categories = Category::orderBy('name')->get();
        $query = Job::with('employer')
            ->where('status', 'Published')
            ->where(function ($q) {
                $q->whereNull('published_at')->orWhere('published_at', '<=', now());
            })
            ->where(function ($q) {
                $q->whereNull('expires_at')->orWhere('expires_at', '>', now());
            });
        // Keyword
        if ($request->filled('keyword')) {
            $keyword = $request->keyword;
            $query->where(function ($q) use ($keyword) {
                $q->where('title', 'like', "%{$keyword}%")
                    ->orWhere('description', 'like', "%{$keyword}%")
                    ->orWhereHas('employer', function ($employer) use ($keyword) {
                        $employer->where('name', 'like', "%{$keyword}%")->orWhere('company_name', 'like', "%{$keyword}%");
                    });
            });
        }
        // Location
        if ($request->filled('location')) {
            $location = $request->location;
            $query->where(function ($q) use ($location) {
                $q->where('city', 'like', "%{$location}%")
                    ->orWhere('state', 'like', "%{$location}%")
                    ->orWhere('country', 'like', "%{$location}%");
            });
        }
        // Category
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }
        // Job Type
        if ($request->filled('job_type')) {
            $query->where('job_type', $request->job_type);
        }
        // Workplace Type
        if ($request->filled('workplace_type')) {
            $query->where('workplace_type', $request->workplace_type);
        }
        // Experience Level
        if ($request->filled('experience_level')) {
            $query->where('experience_level', $request->experience_level);
        }
        // Salary Period
        if ($request->filled('salary_period')) {
            $query->where('salary_period', $request->salary_period);
        }
        // Minimum Salary
        if ($request->filled('salary_min')) {
            $request->validate([
                'salary_min' => 'numeric|min:0'
            ]);
            $query->where('show_salary', true)
                ->where(function ($q) use ($request) {
                    $q->where('salary_max', '>=', $request->salary_min)
                        ->orWhere(function ($sub) use ($request) {
                            $sub->whereNull('salary_max')->where('salary_min', '>=', $request->salary_min);
                        });
                });
        }
        // Sorting
        switch ($request->get('sort', 'latest')) {
            case 'oldest':
                $query->orderBy('published_at', 'asc');
                break;
            case 'title':
                $query->orderBy('title', 'asc');
                break;
            default:
                $query->orderByDesc('published_at');
                break;
        }
        $jobs = $query->orderByDesc('id')->paginate(8)->withQueryString();
        return view('jobs', compact('jobs', 'categories'));
    }
    public function employer_details($id)
    {
        $employer = User::where('role', 'employer')
            ->whereNotNull('company_name')
            ->findOrFail($id);
        $jobs = Job::where('employer_id', $employer->id)
            ->where('status', 'Published')
            ->where(function ($query) {
                $query->whereNull('published_at')->orWhere('published_at', '<=', now());
            })
            ->where(function ($query) {
                $query->whereNull('expires_at')->orWhere('expires_at', '>=', now());
            })
            ->orderByDesc('published_at')
            ->paginate(8);
        return view('employer-details', compact('employer', 'jobs'));
    }
    public function contact()
    {
        return view('contact');
    }
    public function contactStore(Request $request)
    {
        $this->validate($request, [
            'name' => 'required|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|max:20',
            'subject' => 'required|max:20',
            'message' => 'nullable|max:500',
        ]);
        try {
            $contactSave = $request->all();
            $contact = Contact::create($contactSave);
            return back()->with('flash_success', 'Your query has been submitted successfully');
        } catch (Exception $e) {
            return back()->with('flash_error', 'Something went wrong. Please try again later');
        }
    }
    public function about()
    {
        return view('about');
    }
    public function terms_conditions()
    {
        return view('terms_conditions');
    }
    public function privacy_policy()
    {
        return view('privacy_policy');
    }
}
