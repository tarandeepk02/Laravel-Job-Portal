@extends('includes.base')
@push('styles')
<style>

    </style>
@endpush
@section('content')
<!-- HERO -->
<section class="hero">
    <div class="container text-center"> <span
                class="badge rounded-pill bg-light bg-opacity-10 text-white border border-light border-opacity-25 px-3 py-2 mb-3"> Your career starts here </span>
        <h2>Find Your Next Dream Job</h2>
        <p class="lead mt-3 mb-5"> Discover exciting opportunities and take the next step in your career. </p>
        <form class="search-panel bg-light p-3 rounded mx-auto" style="max-width: 1000px;" method="GET"
                action="{{ url('/jobs') }}">
            <div class="row g-3">
                <div class="col-md-5">
                    <label class="visually-hidden" for="keyword">Job title</label>
                    <input id="keyword" type="text" name="keyword" class="form-control"
                            value="{{ request('keyword') }}" placeholder="Job title or keyword" autocomplete="off">
                </div>
                <div class="col-md-4">
                    <label class="visually-hidden" for="location">Location</label>
                    <input id="location" type="text" name="location" class="form-control"
                            value="{{ request('location') }}" placeholder="City or location" autocomplete="off">
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-success w-100" style="min-height: 46px;"> <i
                                class="bi bi-search"></i> Search Jobs</button>
                </div>
            </div>
        </form>
        <p class="mt-2 mb-0"> Popular searches: Developer, Designer, Marketing, Remote </p>
    </div>
</section>
<!-- JOB CATEGORIES -->
<section id="categories" class="py-5 bg-white">
    <div class="container">
        <div class="text-center mb-4">
            <h3 class="section-title fw-bold"> Explore Job Categories </h3>
            <p> Find opportunities in your field of expertise. </p>
        </div>
        <div class="row g-3"> @foreach ($categories as $category)
            <div class="col-6 col-sm-6 col-lg-3"> <a href="{{ url('jobs') }}?category={{ $category->id }}" class="text-decoration-none d-block h-100">
                <div class="card border rounded-3 h-100">
                    <div class="card-body p-3">
                        <div class="d-flex align-items-center gap-3">
                            <!-- Icon -->
                            <div class="flex-shrink-0 bg-success bg-opacity-10 text-success rounded-3 d-none d-md-flex align-items-center justify-content-center py-2 px-3"> <i class="bi {{ $category->icon ?: 'bi-briefcase' }} fs-4"></i> </div>
                            <!-- Category Info -->
                            <div class="flex-grow-1 min-width-0">
                                <h6 class="fw-bold text-dark mb-1"> {{ $category->name }} </h6>
                                <small class="text-dark"> {{ $category->jobs_count }}
                                {{ $category->jobs_count == 1 ? 'Job' : 'Jobs' }} Available </small> </div>
                            <!-- Arrow -->
                            <i class="bi bi-arrow-up-right text-success small"></i> </div>
                    </div>
                </div>
                </a> </div>
            @endforeach </div>
    </div>
</section>
<!-- FEATURED JOBS -->
<section id="jobs" class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h3 class="section-title fw-bold">Explore Latest Jobs</h3>
            <p> Discover opportunities that match your career goals. </p>
        </div>
        <div class="row g-4"> @forelse($jobs as $job)
            @php
            $companyName = $job->employer?->company_name ?: $job->employer?->name ?: 'Employer';
            $initials = strtoupper(mb_substr(trim($companyName), 0, 2));
            @endphp
            <div class="col-6 col-sm-6 col-lg-3"> <a href="{{ url('/jobs/' . $job->slug) }}" class="text-decoration-none d-block w-100 h-100">
                <div class="card border rounded-3 job-listing-card h-100 d-flex">
                    <!-- Badges -->
                    <div class="d-flex justify-content-between align-items-center gap-2 mb-2"> <span class="badge bg-primary job-type-pill"> {{ $job->job_type }} </span> @if ($job->is_urgent) <span class="badge bg-danger job-urgent-pill"> Urgent </span> @elseif($job->is_featured) <span class="badge bg-warning job-featured-pill"> <i class="bi bi-star-fill me-1"></i> Featured </span> @endif </div>
                    <div class="job-listing-card-inner py-0 px-3 flex-grow-1 d-flex flex-column">
                        <!-- Title -->
                        <h6 class="fw-bold text-dark my-2"> {{ $job->title }} </h6>
                        <!-- Job Details -->
                        <div class="row g-2 mb-3 small">
                            <!-- Full Address -->
                            <div class="col-12"> <i class="bi bi-geo-alt text-success"></i> {{ collect([$job->address ?? null, $job->city, $job->state])->filter()->implode(', ') ?:'Not specified' }} </div>
                            <!-- Workplace -->
                            <div class="col-5"> <i class="bi bi-laptop text-success"></i> {{ $job->workplace_type ?? 'Not specified' }} </div>
                            <!-- Experience -->
                            <div class="col-7"> <i class="bi bi-briefcase text-success"></i> @if ($job->min_experience !== null && $job->max_experience !== null)
                                {{ $job->min_experience }}-{{ $job->max_experience }} Yrs
                                @else
                                {{ $job->experience_level ?? 'Not specified' }}
                                @endif </div>
                        </div>
                        <!-- Employer -->
                        <div class="listing-employer rounded mt-auto text-success listing-employer d-flex align-items-center gap-2 py-2 px-2 mb-3 mt-auto bg-success-subtle">
                            <div class="bg-dark text-light rounded-3 py-1 px-2 listing-company-avatar"> {{ $initials }} </div>
                            <div class="listing-company-info">
                                <h6 class="mb-0 fw-bold text-dark" title="{{ $companyName }}"> {{ $companyName }} </h6>
                                <small> <i class="bi bi-building me-0"></i> Hiring Company </small> </div>
                        </div>
                    </div>
                </div>
                </a> </div>
            @empty
            <div class="col-12 text-center py-5"> <i class="bi bi-briefcase fs-1 text-muted"></i>
                <h5 class="mt-3">No Jobs Found</h5>
                <p class="text-muted">Try searching with another keyword or location.</p>
            </div>
            @endforelse </div>
        <!-- Explore More Jobs -->
        <div class="text-center mt-5"> <a href="{{ url('/jobs') }}" class="btn btn-success rounded-pill px-4 py-2 fw-semibold"> Explore More Jobs <i class="bi bi-arrow-right ms-2"></i> </a> </div>
    </div>
</section>
<section class="py-5 bg-white" id="employers">
    <div class="container">
        <div class="text-center mb-4">
            <h3 class="section-title fw-bold">Top Employers</h3>
            <p class=""> Explore companies offering career opportunities. </p>
        </div>
        <div class="row g-4"> @forelse($employers as $employer)
            <div class="col-6 col-sm-6 col-lg-4">
                <div class="card border-1 shadow-sm h-100 rounded-4">
                    <div class="card-body text-center p-4"> <a href="{{ url('employer/' . $employer->id) }}" class="text-decoration-none d-block w-100 h-100">
                        <!-- Company Logo -->
                        <div class="mb-3"> @if ($employer->company_logo) <img src="{{ asset('storage/' . $employer->company_logo) }}" alt="{{ $employer->company_name }}" class="img-fluid" style="width:80px;height:80px;object-fit:contain;"> @else
                            <div class="bg-light rounded-circle d-flex align-items-center justify-content-center mx-auto" style="width:80px;height:80px;"> <i class="bi bi-building fs-1 text-primary"></i> </div>
                            @endif </div>
                        <!-- Company Name -->
                        <h6 class="fw-bold mb-2 text-dark"> {{ $employer->company_name }} </h6>
                        <!-- Company Location -->
                        <p class="text-muted small mb-0"> <i class="bi bi-geo-alt me-1"></i> {{ $employer->company_address ?? 'Location not available' }} </p>
                        </a> </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center py-4">
                <p class="text-muted mb-0">No employers available.</p>
            </div>
            @endforelse </div>
    </div>
</section>
<!-- STATS -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row text-center g-4">
            <div class="col-6 col-md-3">
                <h2 class="text-success fw-bold">{{ number_format($stats['jobs']) }}</h2>
                <p class="text-muted">Available Jobs</p>
            </div>
            <div class="col-6 col-md-3">
                <h2 class="text-success fw-bold">{{ number_format($stats['companies']) }}</h2>
                <p class="text-muted">Employers</p>
            </div>
            <div class="col-6 col-md-3">
                <h2 class="text-success fw-bold">{{ number_format($stats['categories']) }}</h2>
                <p class="text-muted">Job Categories</p>
            </div>
            <div class="col-6 col-md-3">
                <h2 class="text-success fw-bold">{{ number_format($stats['jobseekers']) }}</h2>
                <p class="text-muted">Jobseekers</p>
            </div>
        </div>
    </div>
</section>
<section class="py-5 pb-3 bg-white">
    <div class="container">
        <div class="text-center mb-4">
            <h3 class="section-title fw-bold">How It Works</h3>
            <p class="">Connecting job seekers and employers in three simple steps.</p>
        </div>
        <div class="row g-4 text-center">
            <!-- Step 1 -->
            <div class="col-md-4">
                <div class="p-4">
                    <div class="bg-success-subtle text-success rounded-3 d-inline-block px-3 py-2 mb-3"> <i class="bi bi-person-plus fs-1"></i> </div>
                    <p class="text-success fw-bold small mb-2">STEP 01</p>
                    <h5 class="text-dark fw-bold mb-2">Create an Account</h5>
                    <p class="text-muted mb-0"> Sign up as a job seeker or employer and complete your profile. </p>
                </div>
            </div>
            <!-- Step 2 -->
            <div class="col-md-4">
                <div class="p-4">
                    <div class="bg-success-subtle text-success rounded-3 d-inline-block px-3 py-2 mb-3"> <i class="bi bi-briefcase fs-1"></i> </div>
                    <p class="text-success fw-bold small mb-2">STEP 02</p>
                    <h5 class="text-dark fw-bold mb-2">Explore or Post Jobs</h5>
                    <p class="text-muted mb-0"> Discover opportunities that match your skills or publish job openings
                        to attract talent. </p>
                </div>
            </div>
            <!-- Step 3 -->
            <div class="col-md-4">
                <div class="p-4">
                    <div class="bg-success-subtle text-success rounded-3 d-inline-block px-3 py-2 mb-3"> <i class="bi bi-people fs-1"></i> </div>
                    <p class="text-success fw-bold small mb-2">STEP 03</p>
                    <h5 class="text-dark fw-bold mb-2">Connect & Succeed</h5>
                    <p class="text-muted mb-0"> Apply for jobs or review applications to connect with the right people. </p>
                </div>
            </div>
        </div>
    </div>
</section>
@include('includes.cta')
@endsection

@push('scripts')
@endpush 