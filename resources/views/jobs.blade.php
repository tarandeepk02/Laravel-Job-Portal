@extends('includes.base')
@push('styles')
@endpush
@section('content')
<section class="breadcrumb-section text-white rounded-0 m-0 py-4">
    <div class="container d-flex justify-content-between align-items-center">
        <h2 class="fw-semibold mb-0">Find Jobs</h2>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb border-0 mb-0">
                <li class="breadcrumb-item"> <a href="{{ route('home') }}" class="text-white text-decoration-none"> Home </a> </li>
                <li class="breadcrumb-item active text-white" aria-current="page"> Find Jobs </li>
            </ol>
        </nav>
    </div>
</section>
<section class="py-5">
    <div class="container"> @include('common.notify')
        <div class="row g-4 align-items-start">
            <aside class="col-lg-3 sticky-sidebar">
                <div class="bg-light rounded-3 px-3 py-4">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h2 class="h5 fw-bold mb-0"><i class="bi bi-sliders text-success me-2"></i>Filters</h2>
                        <a href="{{ route('jobs') }}" class="small text-success text-decoration-none">Clear all</a> </div>
                    <form action="{{ route('jobs') }}" method="GET">
                        <div class="mb-3">
                            <label for="keyword" class="form-label small fw-semibold">Job title or keyword</label>
                            <input type="search" class="form-control rounded-3" id="keyword" name="keyword" value="{{ request('keyword') }}">
                        </div>
                        <div class="mb-3">
                            <label for="location" class="form-label small fw-semibold">Location</label>
                            <input type="text" class="form-control rounded-3" id="location" name="location" value="{{ request('location') }}">
                        </div>
                        <div class="mb-3">
                            <label for="category" class="form-label small fw-semibold">Category</label>
                            <select class="form-select" id="category" name="category">
                                <option value="">All categories</option>
                                     @foreach ($categories as $category)
                                 <option value="{{ $category->id }}" @selected((string) request('category') === (string) $category->id)> {{ $category->name }}</option>
                                     @endforeach
                                
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="job_type" class="form-label small fw-semibold">Job type</label>
                            <select class="form-select" id="job_type" name="job_type">
                                <option value="">All job types</option>
                                    @foreach (['Full Time', 'Part Time', 'Contract', 'Temporary', 'Internship', 'Freelance'] as $type)
                                <option value="{{ $type }}" @selected(request('job_type') === $type)>{{ $type }} </option>
                                    @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="workplace_type" class="form-label small fw-semibold">Workplace</label>
                            <select class="form-select" id="workplace_type" name="workplace_type">
                                <option value="">All workplaces</option>
                                    @foreach (['On Site', 'Remote', 'Hybrid'] as $type)
                                <option value="{{ $type }}" @selected(request('workplace_type') === $type)> {{ $type }}</option>
                                    @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="experience_level" class="form-label small fw-semibold">Experience level</label>
                            <select class="form-select" id="experience_level" name="experience_level">
                                <option value="">All experience levels</option>
                                    @foreach (['Entry Level', 'Junior', 'Mid Level', 'Senior', 'Manager', 'Director'] as $level)
                                <option value="{{ $level }}" @selected(request('experience_level') === $level)> {{ $level }}</option>
                                    @endforeach
                                
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="salary_min" class="form-label small fw-semibold">Minimum salary</label>
                            <input type="number" class="form-control rounded-3" id="salary_min" name="salary_min" value="{{ request('salary_min') }}" min="0" step="0.01" placeholder="e.g. 25">
                        </div>
                        <div class="mb-4">
                            <label for="salary_period" class="form-label small fw-semibold">Salary period</label>
                            <select class="form-select" id="salary_period" name="salary_period">
                                <option value="">Any period</option>
                                    @foreach (['Hourly', 'Monthly', 'Yearly'] as $period)
                                <option value="{{ $period }}" @selected(request('salary_period') === $period)> {{ $period }}</option>
                                    @endforeach
                            </select>
                        </div>
                        <button class="btn btn-success w-100 fw-semibold" type="submit"><i class="bi bi-search me-2"></i>Apply Filters</button>
                    </form>
                </div>
            </aside>
            <div class="col-lg-9">
                <!-- Heading and Sorting -->
                <div class="row align-items-center g-3 mb-4">
                    <div class="col-md">
                        <h2 class="h5 fw-bold text-dark mb-1">Available Jobs</h2>
                        <p class="text-muted small mb-0"> @if ($jobs->total())
                            Showing {{ $jobs->firstItem() }}-{{ $jobs->lastItem() }} of {{ $jobs->total() }} jobs
                            @else
                            No jobs match your filters
                            @endif </p>
                    </div>
                    <div class="col-md-auto">
                        <form action="{{ route('jobs') }}" method="GET">
                            @foreach (request()->except(['sort', 'page']) as $key => $value)
                            @if (is_scalar($value))
                            <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                            @endif
                            @endforeach
                            <div class="input-group input-group-sm">
                                <label class="input-group-text" for="sort">Sort by</label>
                                <select id="sort" name="sort" class="form-select" onchange="this.form.submit()">
                                    <option value="latest" @selected(request('sort', 'latest') === 'latest')> Newest first </option>
                                    <option value="oldest" @selected(request('sort') === 'oldest')> Oldest first </option>
                                    <option value="title" @selected(request('sort') === 'title')> Job title A-Z </option>
                                </select>
                            </div>
                        </form>
                    </div>
                </div>
                <!-- Job Listings -->
                <div class="d-grid gap-3"> @forelse ($jobs as $job)
                    @php
                    $companyName = $job->employer?->company_name ?: $job->employer?->name ?: 'Employer';
                    $initials = mb_strtoupper(mb_substr(trim($companyName), 0, 2));
                    $locationText = collect([$job->city, $job->state, $job->country])
                    ->filter()
                    ->implode(', ');
                    @endphp
                    <article class="card jobs-result border rounded-3 p-3">
                        <div class="row g-3">
                            <div class="col-auto">
                                <div class="bg-success-subtle text-success rounded-3 py-3 px-3 fs-5 fw-bold"> {{ $initials }} </div>
                            </div>
                            <!-- Job Information -->
                            <div class="col">
                                <div class="row g-2 align-items-start">
                                    <div class="col">
                                        <h3 class="h5 fw-bold mb-1"> <a href="{{ route('jobs.show', $job->slug) }}"  class="text-dark text-decoration-none"> {{ $job->title }} </a> </h3>
                                        <div class="text-muted small"> {{ $companyName }} </div>
                                    </div>
                                    <div class="col-auto"> @if ($job->is_featured) <span class="badge text-bg-warning"> <i
                                                            class="bi bi-star-fill me-1"></i>Featured </span> @endif
                                        @if ($job->is_urgent) <span class="badge text-bg-danger"> Urgent </span> @endif </div>
                                </div>
                                <!-- Job Meta -->
                                <div class="row g-2 mt-1 mb-2 small text-muted">
                                    <div class="col-auto"> <i class="bi bi-geo-alt"></i> {{ $locationText ?: 'Location not specified' }} </div>
                                    <div class="col-auto"> <i class="bi bi-laptop"></i> {{ $job->workplace_type ?: 'Not specified' }} </div>
                                    @if ($job->experience_level)
                                    <div class="col-auto"> <i class="bi bi-briefcase"></i> {{ $job->experience_level }} </div>
                                    @endif </div>
                                <!-- Job Type, Salary and Actions -->
                                <div class="row align-items-center g-2">
                                    <div class="col-auto"> <span class="badge bg-light text-dark border"> <i
                                                        class="bi bi-clock me-1"></i> {{ $job->job_type }} </span> </div>
                                    @if ($job->show_salary && ($job->salary_min !== null || $job->salary_max !== null))
                                    <div class="col-auto"> <span class="fw-semibold text-success small"> {{ $job->salary_currency ?: 'CAD' }}
                                        @if ($job->salary_min !== null && $job->salary_max !== null)
                                        {{ number_format($job->salary_min, 0) }}-{{ number_format($job->salary_max, 0) }}
                                        @elseif ($job->salary_min !== null)
                                        From {{ number_format($job->salary_min, 0) }}
                                        @else
                                        Up to {{ number_format($job->salary_max, 0) }}
                                        @endif
                                        / {{ strtolower($job->salary_period ?: 'period') }} </span> </div>
                                    @endif
                                    <!-- Buttons -->
                                    <div class="col-12 col-sm-auto ms-sm-auto"> @if (Auth::guard('web')->check())
                                        @if (Auth::guard('web')->user()->role === 'jobseeker')
                                        @php
                                        $isSaved = \Illuminate\Support\Facades\DB::table(
                                        'saved_jobs',
                                        )
                                        ->where('user_id', Auth::guard('web')->id())
                                        ->where('job_id', $job->id)
                                        ->exists();
                                        @endphp
                                        @if ($isSaved)
                                        <button type="button" class="btn btn-primary btn-sm" disabled> <i class="bi bi-bookmark-fill me-1"></i> Saved </button>
                                        @else
                                        <form action="{{ route('user.job.save', $job->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-outline-primary btn-sm"> <i class="bi bi-bookmark me-1"></i> Save </button>
                                        </form>
                                        @endif
                                        @endif
                                        @else <a href="{{ url('user/login') }}" class="btn btn-outline-primary btn-sm"> <i class="bi bi-bookmark me-1"></i> Save </a> @endif <a href="{{ route('jobs.show', $job->slug) }}" class="btn btn-outline-success btn-sm"> View Details <i class="bi bi-arrow-right ms-1"></i> </a> </div>
                                </div>
                            </div>
                        </div>
                    </article>
                    @empty
                    <div class="jobs-result border rounded-3 p-5 text-center"> <i class="bi bi-search fs-1 text-muted"></i>
                        <h3 class="h5 fw-bold mt-3">No jobs found</h3>
                        <p class="text-muted"> Try adjusting your filters or searching another keyword. </p>
                        <a href="{{ route('jobs') }}" class="btn btn-success"> View All Jobs </a> </div>
                    @endforelse </div>
                <!-- Pagination -->
                @if ($jobs->hasPages())
                <div class="mt-4"> {{ $jobs->links('pagination::bootstrap-5') }} </div>
                @endif </div>
        </div>
    </div>
</section>
@endsection 