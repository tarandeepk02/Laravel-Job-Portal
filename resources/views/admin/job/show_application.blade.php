
@extends('admin.includes.base')

@section('content')
<div class="container-fluid py-4">

    <!-- Page Header -->
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Application Details</h4>
            <p class="text-muted mb-0">
                Review applicant information and submitted documents.
            </p>
        </div>

        <a href="{{ route('admin.job.application') }}"
           class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-2"></i> Back to Applications
        </a>
    </div>

    @include('common.notify')

    @php
        $status = strtolower($application->status ?? 'pending');

        $statusClass = match($status) {
            'pending' => 'bg-warning text-dark',
            'reviewed' => 'bg-info text-dark',
            'shortlisted' => 'bg-primary',
            'interview' => 'bg-info text-dark',
            'hired' => 'bg-success',
            'rejected' => 'bg-danger',
            default => 'bg-secondary',
        };
    @endphp

    <div class="row g-4">

        <!-- Left Column -->
        <div class="col-lg-8">

            <!-- Applicant Information -->
            <div class="card border-0 shadow-sm mb-4">

                <div class="card-header bg-white py-3">
                    <h5 class="fw-bold mb-0">
                        <i class="bi bi-person-lines-fill me-2 text-primary"></i>
                        Applicant Information
                    </h5>
                </div>

                <div class="card-body p-4">

                    <div class="d-flex align-items-center gap-3 mb-4">

                        <div class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center"
                             style="width:65px;height:65px;flex-shrink:0;">
                            <i class="bi bi-person-fill text-primary fs-2"></i>
                        </div>

                        <div>
                            <h4 class="fw-bold mb-1">
                                {{ $application->name }}
                            </h4>
                            <span class="badge {{ $statusClass }}">
                                {{ ucfirst($application->status ?? 'Pending') }}
                            </span>
                        </div>

                    </div>

                    <div class="row g-4">

                        <div class="col-md-6">
                            <small class="text-muted d-block mb-1">
                                <i class="bi bi-envelope me-1"></i> Email Address
                            </small>

                            <a href="mailto:{{ $application->email }}"
                               class="text-decoration-none fw-semibold">
                                {{ $application->email }}
                            </a>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted d-block mb-1">
                                <i class="bi bi-telephone me-1"></i> Phone Number
                            </small>

                            <div class="fw-semibold">
                                {{ $application->phone ?: 'Not Provided' }}
                            </div>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted d-block mb-1">
                                <i class="bi bi-calendar-check me-1"></i> Applied On
                            </small>

                            <div class="fw-semibold">
                                {{ $application->created_at?->format('d M Y, h:i A') ?? '-' }}
                            </div>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted d-block mb-1">
                                <i class="bi bi-hash me-1"></i> Application ID
                            </small>

                            <div class="fw-semibold">
                                #{{ $application->id }}
                            </div>
                        </div>

                    </div>

                </div>
            </div>

            <!-- Job Information -->
            <div class="card border-0 shadow-sm mb-4">

                <div class="card-header bg-white py-3">
                    <h5 class="fw-bold mb-0">
                        <i class="bi bi-briefcase me-2 text-primary"></i>
                        Job Information
                    </h5>
                </div>

                <div class="card-body p-4">

                    <small class="text-muted d-block mb-2">
                        Applied Position
                    </small>

                    <h5 class="fw-bold mb-3">
                        {{ $application->job?->title ?? 'Job Unavailable' }}
                    </h5>

                    <div class="row g-3">

                        <div class="col-md-6">
                            <small class="text-muted d-block mb-1">
                                Job ID
                            </small>
                            <div class="fw-semibold">
                                #{{ $application->job_id }}
                            </div>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted d-block mb-1">
                                Application Status
                            </small>

                            <span class="badge {{ $statusClass }}">
                                {{ ucfirst($application->status ?? 'Pending') }}
                            </span>
                        </div>

                    </div>

                </div>
            </div>

            <!-- Cover Letter -->
            <div class="card border-0 shadow-sm mb-4">

                <div class="card-header bg-white py-3">
                    <h5 class="fw-bold mb-0">
                        <i class="bi bi-file-earmark-text me-2 text-primary"></i>
                        Cover Letter
                    </h5>
                </div>

                <div class="card-body p-4">

                    @if($application->cover_letter)

                        <div class="bg-light rounded p-4"
                             style="white-space:pre-wrap;line-height:1.8;">{{ $application->cover_letter }}</div>

                    @else

                        <div class="text-center py-4">
                            <i class="bi bi-file-earmark-x fs-1 text-muted"></i>
                            <p class="text-muted mt-2 mb-0">
                                No cover letter was submitted.
                            </p>
                        </div>

                    @endif

                </div>
            </div>

        </div>

        <!-- Right Column -->
        <div class="col-lg-4">

            <!-- Application Status -->
            <div class="card border-0 shadow-sm mb-4">

                <div class="card-header bg-white py-3">
                    <h5 class="fw-bold mb-0">
                        <i class="bi bi-clipboard-check me-2 text-primary"></i>
                        Application Status
                    </h5>
                </div>

                <div class="card-body p-4">

                    <div class="text-center mb-3">
                        <span class="badge {{ $statusClass }} px-4 py-2 fs-6">
                            {{ ucfirst($application->status ?? 'Pending') }}
                        </span>
                    </div>

                    <p class="text-muted text-center small mb-0">
                        Current recruitment status of this application.
                    </p>

                </div>
            </div>

            <!-- Resume -->
            <div class="card border-0 shadow-sm mb-4">

                <div class="card-header bg-white py-3">
                    <h5 class="fw-bold mb-0">
                        <i class="bi bi-file-earmark-pdf me-2 text-primary"></i>
                        Resume / CV
                    </h5>
                </div>

                <div class="card-body p-4 text-center">

                    @if($application->resume)

                        <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                             style="width:75px;height:75px;">
                            <i class="bi bi-file-earmark-arrow-down fs-1 text-primary"></i>
                        </div>

                        <h6 class="fw-bold mb-2">
                            Applicant Resume
                        </h6>

                        <p class="text-muted small mb-3">
                            Download the applicant's submitted resume.
                        </p>

                        <a href="{{ route('admin.application.resume', $application->id) }}"
                           class="btn btn-primary w-100">
                            <i class="bi bi-download me-2"></i>
                            Download Resume
                        </a>

                    @else

                        <i class="bi bi-file-earmark-x fs-1 text-muted"></i>

                        <p class="text-muted mt-2 mb-0">
                            No resume uploaded.
                        </p>

                    @endif

                </div>
            </div>

            <!-- Application Summary -->
            <div class="card border-0 shadow-sm">

                <div class="card-header bg-white py-3">
                    <h5 class="fw-bold mb-0">
                        <i class="bi bi-info-circle me-2 text-primary"></i>
                        Application Summary
                    </h5>
                </div>

                <div class="card-body p-4">

                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-muted">Application ID</span>
                        <span class="fw-semibold">
                            #{{ $application->id }}
                        </span>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-muted">Job ID</span>
                        <span class="fw-semibold">
                            #{{ $application->job_id }}
                        </span>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-muted">Submitted</span>
                        <span class="fw-semibold">
                            {{ $application->created_at?->format('d M Y') ?? '-' }}
                        </span>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between">
                        <span class="text-muted">Last Updated</span>
                        <span class="fw-semibold">
                            {{ $application->updated_at?->format('d M Y') ?? '-' }}
                        </span>
                    </div>

                </div>
            </div>

        </div>

    </div>
</div>
@endsection
