@extends('includes.base_user')
@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/user_style.css') }}">
@endpush

@section('content')
<div class="container">
  <!-- Page Heading -->
  <div class="d-flex justify-content-between align-items-center mb-4">
    <div>
      <h4 class="fw-bold mb-1">Application Details</h4>
      <p class="text-muted mb-0"> View your submitted application and track its progress. </p>
    </div>
    <a href="{{ route('user.application') }}" class="btn btn-outline-secondary"> <i class="bi bi-arrow-left me-2"></i> Back to Applications </a> </div>
  @include('common.notify')
  
  @php
  $statusClasses = [
  'Pending' => 'bg-warning text-dark',
  'Reviewed' => 'bg-info text-dark',
  'Shortlisted' => 'bg-primary',
  'Interview' => 'bg-info text-dark',
  'Accepted' => 'bg-success',
  'Rejected' => 'bg-danger',
  ];
  @endphp
  <!-- Job Information -->
  <div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white py-3">
      <h5 class="fw-bold mb-0"> <i class="bi bi-briefcase me-2 text-primary"></i> Job Information </h5>
    </div>
    <div class="card-body p-4">
      <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-4">
        <div>
          <h5 class="fw-bold mb-2"> {{ $application->job?->title ?? 'Job Unavailable' }} </h5>
          <div class="text-muted"> <i class="bi bi-building me-1"></i> {{ $application->job?->employer?->company_name ?? 'N/A' }} </div>
        </div>
        <span class="badge {{ $statusClasses[$application->status] ?? 'bg-secondary' }} px-3 py-2"> {{ $application->status }} </span> </div>
      <div class="row g-4">
        <div class="col-md-6">
          <label class="text-muted small mb-1"> Application ID </label>
          <div class="fw-semibold"> #{{ $application->id }} </div>
        </div>
        <div class="col-md-6">
          <label class="text-muted small mb-1"> Applied On </label>
          <div class="fw-semibold"> {{ $application->created_at->format('d M Y, h:i A') }} </div>
        </div>
        <div class="col-md-6">
          <label class="text-muted small mb-1"> Application Status </label>
          <div> <span class="badge {{ $statusClasses[$application->status] ?? 'bg-secondary' }}"> {{ $application->status }} </span> </div>
        </div>
        <div class="col-md-6">
          <label class="text-muted small mb-1"> Last Updated </label>
          <div class="fw-semibold"> {{ $application->updated_at->format('d M Y') }} </div>
        </div>
      </div>
    </div>
  </div>
  <!-- Applicant Information -->
  <div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white py-3">
      <h5 class="fw-bold mb-0"> <i class="bi bi-person-circle me-2 text-primary"></i> Personal Information </h5>
    </div>
    <div class="card-body p-4">
      <div class="row g-4">
        <div class="col-md-6">
          <label class="text-muted small mb-1"> Full Name </label>
          <div class="fw-semibold"> {{ $application->name }} </div>
        </div>
        <div class="col-md-6">
          <label class="text-muted small mb-1"> Email Address </label>
          <div> {{ $application->email }} </div>
        </div>
        <div class="col-md-6">
          <label class="text-muted small mb-1"> Phone Number </label>
          <div> {{ $application->phone ?: 'N/A' }} </div>
        </div>
        <div class="col-md-6">
          <label class="text-muted small mb-1 d-block"> Submitted Resume </label>
          @if($application->resume) <a href="{{ route('user.application.resume', $application->id) }}"
                           class="btn btn-sm btn-outline-primary"> <i class="bi bi-download me-1"></i> Download Resume </a> @else <span class="text-muted">Not provided</span> @endif </div>
      </div>
    </div>
  </div>
  <!-- Cover Letter -->
  <div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white py-3">
      <h5 class="fw-bold mb-0"> <i class="bi bi-file-earmark-text me-2 text-primary"></i> Cover Letter </h5>
    </div>
    <div class="card-body p-4">
      <div class="bg-light rounded p-3"
                 style="white-space: pre-line; line-height: 1.8;">{{ $application->cover_letter ?: 'No cover letter submitted.' }}</div>
    </div>
  </div>
  <!-- Status Information -->
  <div class="card border-0 shadow-sm">
    <div class="card-body p-4">
      <div class="d-flex align-items-start gap-3"> <i class="bi bi-info-circle text-primary fs-4"></i>
        <div>
          <h6 class="fw-bold mb-2"> Application Status </h6>
          <p class="text-muted mb-0"> Your application is currently marked as <strong>{{ $application->status }}</strong>.
            The employer may update this status as your
            application progresses through the hiring process. </p>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection 