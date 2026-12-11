@extends('includes.base')

@push('styles')
@endpush

@section('content')
<section class="breadcrumb-section text-white rounded-0 m-0 py-4">
    <div class="container d-flex justify-content-between align-items-center">
        <h2 class="fw-semibold mb-0">{{ $job->title }}</h2>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb border-0 mb-0">
                <li class="breadcrumb-item"> <a href="{{ route('home') }}" class="text-white text-decoration-none"> Home </a> </li>
                <li class="breadcrumb-item active text-white" aria-current="page"> {{ $job->title }} </li>
            </ol>
        </nav>
    </div>
</section>
@php
        $companyName = $job->employer?->company_name ?: ($job->employer?->name ?: 'Employer');
        $initials = mb_strtoupper(mb_substr(trim($companyName), 0, 2));
        $location = collect([$job->city, $job->state, $job->country])
            ->filter()
            ->implode(', ');
        $currency = $job->salary_currency ?: 'CAD';
        $salaryAvailable = $job->show_salary && ($job->salary_min !== null || $job->salary_max !== null);
        $salaryText = $salaryAvailable
            ? ($job->salary_min !== null ? number_format($job->salary_min, 0) : '') .
                ($job->salary_min !== null && $job->salary_max !== null ? ' - ' : '') .
                ($job->salary_max !== null ? number_format($job->salary_max, 0) : '')
            : null;
    @endphp
                <section class="py-5">
    <div class="container"> @include('common.notify')
                        <div class="d-flex flex-column flex-md-row gap-3 gap-md-4 align-items-start">
            <div class="bg-success-subtle text-success rounded-3 py-3 px-3 fs-5 fw-bold"> {{ $initials }} </div>
            <div class="flex-grow-1">
                                <div class="d-flex flex-wrap gap-2 mb-2"> <span
                            class="badge bg-success bg-opacity-10 text-success border border-success-subtle">{{ $job->job_type }}</span> @if ($job->is_featured) <span class="badge bg-warning text-dark"><i class="bi bi-star-fill me-1"></i> Featured</span> @endif
                    @if ($job->is_urgent) <span class="badge bg-danger">Urgent Hiring</span> @endif </div>
                                <h3 class="fw-bold mb-2">{{ $job->title }}</h3>
                                <div class="fw-semibold mb-3">{{ $companyName }}</div>
                                <div class="row g-3 small align-items-center">
                    <div class="col-auto"> <i class="bi bi-geo-alt me-0"></i> {{ $location ?: 'Location not specified' }} </div>
                    <div class="col-auto"> <i class="bi bi-laptop me-0"></i> {{ $job->workplace_type ?: 'Not specified' }} </div>
                    @if ($job->published_at)
                    <div class="col-auto"> <i class="bi bi-calendar3 me-0"></i> Posted
                                        {{ \Carbon\Carbon::parse($job->published_at)->diffForHumans() }} </div>
                    @endif </div>
                            </div>
            <div class="d-flex flex-wrap gap-2"> @if (Auth::guard('web')->check())
                                @if (Auth::guard('web')->user()->role === 'jobseeker')
                                <form action="{{ route('user.job.save', $job->id) }}" method="POST">
                    @csrf
                    <button type="submit"
                                    class="btn {{ $isSaved ? 'btn-primary' : 'btn-outline-primary' }}  px-4"
                                    {{ $isSaved ? 'disabled' : '' }}> <i
                                        class="bi {{ $isSaved ? 'bi-bookmark-fill' : 'bi-bookmark' }} me-1"></i> {{ $isSaved ? 'Saved' : 'Save' }} </button>
                </form>
                                @endif
                                @else <a href="{{ url('user/login') }}" class="btn btn-outline-primary  px-4"> <i
                                class="bi bi-bookmark me-1"></i> Save </a> @endif <a href="{{ url('/jobs') }}" class="btn btn-outline-success  px-4"> <i
                            class="bi bi-arrow-left me-1"></i> All Jobs </a> </div>
        </div>
                    </div>
</section>
@if (
        (Auth::guard('admin')->check() || Auth::guard('employer')->check()) &&
            in_array($job->status, ['Draft', 'Pending', 'Rejected']))
        @if (in_array($job->status, ['Draft', 'Pending', 'Rejected']) &&
                (Auth::guard('admin')->check() || Auth::guard('employer')->check()))
                <section class="mb-3">
    <div class="container"> @php
                        $statusConfig = [
                        'Draft' => [
                        'class' => 'secondary',
                        'icon' => 'bi-file-earmark-text',
                        'title' => 'Draft — Preview Mode',
                        'message' => 'This job is saved as a draft and is not visible to the public.',
                        ],
                        'Pending' => [
                        'class' => 'warning',
                        'icon' => 'bi-clock-history',
                        'title' => 'Pending — Awaiting Approval',
                        'message' => 'This job is awaiting administrator approval and is not publicly visible.',
                        ],
                        'Rejected' => [
                        'class' => 'danger',
                        'icon' => 'bi-x-circle',
                        'title' => 'Rejected — Not Published',
                        'message' => 'This job has been rejected and is not visible to the public.',
                        ],
                        ];
                        
                        $status = $statusConfig[$job->status];
                        @endphp
                        <div class="alert alert-{{ $status['class'] }} 
                rounded-0 border-0 mb-0 py-3"
                        role="alert">
            <div class="container d-flex align-items-center gap-3"> <i class="bi {{ $status['icon'] }} fs-3"></i>
                                <div>
                    <div class="fw-bold"> {{ $status['title'] }} </div>
                    <div class="small"> {{ $status['message'] }} </div>
                </div>
                            </div>
        </div>
                    </div>
</section>
@endif
    @endif
<section class="py-5 bg-light">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card border rounded-3 p-4 p-md-5 mb-4">
                    <h5 class="text-dark fw-bold">Job Overview</h5>
                    <div class="row g-4 mb-4">
                        <div class="col-sm-6">
                            <div class="text-muted small mb-1">Job Type</div>
                            <div class="fw-semibold text-dark">{{ $job->job_type }}</div>
                        </div>
                        <div class="col-sm-6">
                            <div class="text-muted small mb-1">Workplace</div>
                            <div class="fw-semibold text-dark">{{ $job->workplace_type ?: 'Not specified' }}</div>
                        </div>
                        <div class="col-sm-6">
                            <div class="text-muted small mb-1">Experience</div>
                            <div class="fw-semibold text-dark"> @if ($job->min_experience !== null && $job->max_experience !== null)
                                {{ $job->min_experience }}-{{ $job->max_experience }} years
                                @else{{ $job->experience_level ?: 'Not specified' }}
                                @endif </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="text-muted small mb-1">Education</div>
                            <div class="fw-semibold text-dark">{{ $job->education_level ?: 'Not specified' }}</div>
                        </div>
                        <div class="col-sm-6">
                            <div class="text-muted small mb-1">Vacancies</div>
                            <div class="fw-semibold text-dark">{{ $job->vacancies ?? 'Not specified' }}</div>
                        </div>
                        <div class="col-sm-6">
                            <div class="text-muted small mb-1">Job Code</div>
                            <div class="fw-semibold text-dark">{{ $job->job_code ?: 'Not specified' }}</div>
                        </div>
                    </div>
                    <hr class="my-4">
                    <h5 class="text-dark fw-bold">Job Description</h5>
                    <div class="job-details-content">{!! nl2br(e($job->description)) !!}</div>
                </div>
                @if ($relatedJobs->isNotEmpty())
                <h5 class="text-dark fw-bold mb-3">Similar Jobs</h5>
                <div class="row g-3"> @foreach ($relatedJobs as $related)
                    <div class="col-md-6"> <a href="{{ url('/jobs/' . $related->slug) }}"
                                        class="text-decoration-none d-block h-100">
                        <div class="card border rounded-3  h-100">
                            <div class="d-flex justify-content-between align-items-center gap-2 mb-2"> <span
                                                    class="badge bg-primary job-type-pill"> {{ $related->job_type }} </span> @if ($related->is_urgent) <span class="badge bg-danger job-urgent-pill"> Urgent </span> @elseif($related->is_featured) <span class="badge bg-warning job-featured-pill"> <i
                                                            class="bi bi-star-fill me-1"></i> Featured </span> @endif </div>
                            <div class="p-4">
                                <h4 class="h6 fw-bold mb-2">{{ $related->title }}</h4>
                                <div class="small text-muted mb-2"> {{ $related->employer?->company_name ?: ($related->employer?->name ?: 'Employer') }} </div>
                                <div class="small text-muted"><i
                                                        class="bi bi-geo-alt me-1"></i>{{ collect([$related->city, $related->state])->filter()->implode(', ') ?:'Not specified' }} </div>
                            </div>
                        </div>
                        </a> </div>
                    @endforeach </div>
                @endif </div>
            <div class="col-lg-4">
                <div class="sticky-sidebar">
                    <div class="card border rounded-3 p-4 mb-4">
                        <h5 class="text-dark fw-bold">Job Summary</h5>
                        @if ($salaryAvailable)
                        <div class="p-3 rounded-3 bg-success bg-opacity-10 mb-4">
                            <div class="small text-muted">Salary</div>
                            <div class="h5 fw-bold text-success mb-0">{{ $currency }} {{ $salaryText }} <span class="fs-6 fw-normal">/
                                {{ strtolower($job->salary_period ?: 'year') }}</span> </div>
                        </div>
                        @endif
                        <div class="d-flex flex-column gap-3">
                            <div>
                                <div class="text-muted small mb-1">Company</div>
                                <div class="fw-semibold text-dark">{{ $companyName }}</div>
                            </div>
                            <div>
                                <div class="text-muted small mb-1">Location</div>
                                <div class="fw-semibold text-dark">{{ $location ?: 'Not specified' }}</div>
                            </div>
                            @if ($job->address)
                            <div>
                                <div class="text-muted small mb-1">Address</div>
                                <div class="fw-semibold text-dark">{{ $job->address }}</div>
                            </div>
                            @endif
                            @if ($job->expires_at)
                            <div>
                                <div class="text-muted small mb-1">Application Closing Date</div>
                                <div class="fw-semibold text-dark"> {{ \Carbon\Carbon::parse($job->expires_at)->format('M d, Y') }}</div>
                            </div>
                            @endif </div>
                        <hr class="my-4">
                        @if (Auth::guard('web')->check())
                        
                        @if (Auth::guard('web')->user()->role === 'jobseeker')
                        @php
                        $hasApplied = \App\Models\JobApplication::where('job_id', $job->id)
                        ->where('user_id', Auth::guard('web')->id())
                        ->exists();
                        @endphp
                        
                        @if ($hasApplied)
                        <button type="button" class="btn btn-primary disabled btn-lg w-100 " disabled> <i
                                                class="bi bi-check-circle-fill me-2"></i> Applied </button>
                        @else
                        <button type="button" class="btn btn-primary btn-lg w-100 "
                                            data-bs-toggle="modal" data-bs-target="#applyJobModal"> <i
                                                class="bi bi-send me-2"></i> Apply Now </button>
                        @endif
                        @endif
                        @else <a href="{{ url('user/login') }}" class="btn btn-primary btn-lg w-100 "> <i
                                        class="bi bi-send me-2"></i> Apply Now </a> @endif </div>
                    <div class="card border rounded-3 p-4">
                        <h5 class="text-dark fw-bold">Share This Job</h5>
                        <div>
                            <!-- LinkedIn -->
                            <a class="btn text-white me-1" style="background-color: #0A66C2;" target="_blank"
                                    rel="noopener noreferrer"
                                    href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode(url()->current()) }}"
                                    aria-label="Share on LinkedIn"> <i class="bi bi-linkedin"></i> </a>
                            <!-- Facebook -->
                            <a class="btn text-white me-1" style="background-color: #1877F2;" target="_blank"
                                    rel="noopener noreferrer"
                                    href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}"
                                    aria-label="Share on Facebook"> <i class="bi bi-facebook"></i> </a>
                            <!-- Email -->
                            <a class="btn btn-danger"
                                    href="mailto:?subject={{ rawurlencode($job->title) }}&body={{ rawurlencode(url()->current()) }}"
                                    aria-label="Share by email"> <i class="bi bi-envelope"></i> </a> </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Apply Job Modal -->
<div class="modal fade" id="applyJobModal" tabindex="-1" aria-labelledby="applyJobModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow rounded-4">
            <div class="modal-header border-bottom px-4 py-3">
                <div>
                    <h5 class="modal-title fw-bold" id="applyJobModalLabel"> <i
                                class="bi bi-send text-success me-2"></i> Apply for this Job </h5>
                    <p class="text-muted small mb-0"> Complete the information below to submit your application. </p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('user.job.apply', $job->id) }}" method="POST" enctype="multipart/form-data"
                    id="jobApplicationForm">
                @csrf
                <div class="modal-body px-4 py-4">
                    <div class="row g-3">
                        <!-- Full Name -->
                        <div class="col-md-12">
                            <label class="form-label fw-semibold"> Full Name </label>
                            <input type="text" class="form-control" value="{{ auth('web')->user()->name ?? '' }}"
                                    readonly>
                        </div>
                        <!-- Email -->
                        <div class="col-md-6">
                            <label class="form-label fw-semibold"> Email Address </label>
                            <input type="email" class="form-control"
                                    value="{{ auth('web')->user()->email ?? '' }}" readonly>
                        </div>
                        <!-- Phone -->
                        <div class="col-md-6">
                            <label class="form-label fw-semibold"> Phone Number </label>
                            <input type="tel" class="form-control"
                                    value="{{ auth('web')->user()->phone ?? '' }}" readonly>
                        </div>
                        <!-- Cover Letter -->
                        <div class="col-md-12">
                            <label for="cover_letter" class="form-label fw-semibold"> Cover Letter <span
                                        class="text-danger">*</span> </label>
                            <textarea name="cover_letter" id="cover_letter" class="form-control @error('cover_letter') is-invalid @enderror"
                                    rows="5" placeholder="Explain why you are a good fit for this position..." required>{{ old('cover_letter') }}</textarea>
                            @error('cover_letter')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror </div>
                        <!-- Resume -->
                        <div class="col-md-12">
                            <label for="resume" class="form-label fw-semibold"> Upload Resume <span
                                        class="text-danger">*</span> </label>
                            <input type="file" name="resume" id="resume"
                                    class="form-control @error('resume') is-invalid @enderror" accept=".pdf,.doc,.docx"
                                    required>
                            <small class="text-muted"> Accepted formats: PDF, DOC, DOCX. Maximum size: 5MB. </small> @error('resume')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror </div>
                    </div>
                </div>
                <div class="modal-footer border-top px-4 py-3">
                    <button type="button" class="btn btn-light px-4 " data-bs-dismiss="modal"> Cancel </button>
                    <button type="submit" id="submitApplicationBtn" class="btn btn-success px-4 "> <span
                                id="submitBtnText"> <i class="bi bi-send me-2"></i>Submit Application </span> <span
                                id="submitBtnLoading" class="d-none"> <span class="spinner-border spinner-border-sm me-2"
                                    role="status" aria-hidden="true"></span> Submitting... </span> </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
@push('scripts')
    @if ($errors->has('cover_letter') || $errors->has('resume'))
    <script>
            document.addEventListener('DOMContentLoaded', function() {
                const modalElement = document.getElementById('applyJobModal');
                if (modalElement) {
                    bootstrap.Modal.getOrCreateInstance(modalElement).show();
                }
            });
        </script>
@endif
<script>
        document.addEventListener('DOMContentLoaded', function() {

            const form = document.getElementById('jobApplicationForm');
            const button = document.getElementById('submitApplicationBtn');
            const buttonText = document.getElementById('submitBtnText');
            const buttonLoading = document.getElementById('submitBtnLoading');

            if (!form || !button) return;

            form.addEventListener('submit', function(e) {

                if (!form.checkValidity()) {
                    return;
                }

                if (form.dataset.submitting === 'true') {
                    e.preventDefault();
                    return;
                }

                form.dataset.submitting = 'true';

                button.disabled = true;
                buttonText.classList.add('d-none');
                buttonLoading.classList.remove('d-none');

            });

        });
    </script>
@endpush 