@extends('includes.base_user')
@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/user_style.css') }}">
@endpush

@section('content')
<div>
  <!-- Welcome -->
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
      <h4 class="fw-bold mb-1"> Welcome Back, {{ Auth::guard('web')->user()->name }}! </h4>
      <p class="text-muted mb-0"> Manage your job search and discover new opportunities. </p>
    </div>
    <a href="{{ url('/jobs') }}" class="btn btn-primary"> <i class="bi bi-search me-2"></i> Browse Jobs </a> </div>
  <!-- Statistics -->
  <div class="row g-3 mb-4">
    <div class="col-md-4">
      <div class="dashboard-card p-4">
        <div class="d-flex justify-content-between align-items-center">
          <div>
            <p class="text-muted mb-1"> Applied Jobs </p>
            <h3 class="fw-bold mb-0">{{ $appliedJobs }}</h3>
          </div>
          <div class="stat-icon bg-primary bg-opacity-10 text-primary"> <i class="bi bi-send-check"></i> </div>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="dashboard-card p-4">
        <div class="d-flex justify-content-between align-items-center">
          <div>
            <p class="text-muted mb-1"> Saved Jobs </p>
            <h3 class="fw-bold mb-0">{{ $savedJobs }}</h3>
          </div>
          <div class="stat-icon bg-success bg-opacity-10 text-success"> <i class="bi bi-bookmark-heart"></i> </div>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="dashboard-card p-4">
        <div class="d-flex justify-content-between
                                align-items-center">
          <div>
            <p class="text-muted mb-1"> Interviews </p>
            <h3 class="fw-bold mb-0">{{ $interviews }}</h3>
          </div>
          <div class="stat-icon bg-warning bg-opacity-10
                                    text-warning"> <i class="bi bi-calendar-check"></i> </div>
        </div>
      </div>
    </div>
  </div>
  <!-- Recommended Jobs -->
  <div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
      <h5 class="fw-bold mb-0"> <i class="bi bi-briefcase me-2"></i> Applied Jobs </h5>
      <a href="{{ url('/user/application') }}" class="btn btn-sm btn-outline-primary text-decoration-none small"> View All </a> </div>
    <div class="card-body p-0"> @if ($recentApplications->isNotEmpty())
      <div class="table-responsive">
        <table class="table table-hover table-bordered align-middle mb-0">
          <thead class="table-light">
            <tr>
              <th>Job Title</th>
              <th>Company</th>
              <th>Applied Date</th>
              <th>Status</th>
              <th class="text-end">Action</th>
            </tr>
          </thead>
          <tbody>
          
          @foreach ($recentApplications as $application)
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
          <tr>
            <td><a href="{{ $application->job ? route('jobs.show', $application->job->slug) : '#' }}" class="fw-semibold text-dark text-decoration-none"> {{ $application->job?->title ?? 'Job Unavailable' }} </a> </td>
            <td class="text-muted"> {{ $application->job?->employer?->company_name
              ?: $application->job?->employer?->name
              ?: 'Employer' }} </td>
            <td class="text-muted small"> {{ $application->created_at?->format('M d, Y') ?? 'N/A' }} </td>
            <td><span class="badge {{ $statusClasses[$application->status] ?? 'bg-secondary' }}"> {{ $application->status }} </span></td>
            <td class="text-end"> @if ($application->job) <a href="{{ url('/user/application/'.$application->id) }}" class="btn btn-outline-success btn-sm"> <i class="bi bi-eye me-1"></i> View </a> @else <span class="text-muted small">Unavailable</span> @endif </td>
          </tr>
          @endforeach
          </tbody>
          
        </table>
      </div>
      @else
      <div class="text-center py-5"> <i class="bi bi-briefcase text-muted fs-1"></i>
        <h6 class="fw-bold mt-3"> Discover Your Next Opportunity </h6>
        <p class="text-muted"> Explore available jobs and find the right position for you. </p>
        <a href="{{ url('/jobs') }}" class="btn btn-primary"> Explore Jobs </a> </div>
      @endif </div>
  </div>
</div>
@endsection 