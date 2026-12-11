@extends('admin.includes.base')

@section('content')
<div class="container-fluid py-4">
  <!-- Header -->
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
      <h4 class="fw-bold mb-1">User Details</h4>
      <p class="text-muted mb-0">View user information and account activity.</p>
    </div>
    <div class="d-flex gap-2"> <a href="{{ route('admin.user.index', ['role' => $user->role]) }}" class="btn btn-outline-secondary"> <i class="bi bi-arrow-left me-1"></i> Back </a></div>
  </div>
  @include('common.notify')
  <div class="row g-4">
    <!-- User Profile -->
    <div class="col-lg-4">
      <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4 text-center">
          <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width:85px;height:85px;"> <i class="bi bi-person-fill text-primary display-5"></i> </div>
          <h4 class="fw-bold mb-1"> {{ $user->name }} </h4>
          <p class="text-muted small mb-3"> {{ $user->email }} </p>
          @if($user->role === 'employer') <span class="badge bg-primary px-3 py-2"> <i class="bi bi-briefcase me-1"></i> Employer </span> @elseif($user->role === 'jobseeker') <span class="badge bg-info px-3 py-2"> <i class="bi bi-person-badge me-1"></i> Jobseeker </span> @else <span class="badge bg-secondary px-3 py-2"> {{ ucfirst($user->role ?? 'User') }} </span> @endif </div>
        <div class="card-body border-top p-4">
          <h6 class="fw-bold mb-3">Account Information</h6>
          <div class="mb-3"> <small class="text-muted d-block mb-1"> Email Address </small> <a href="mailto:{{ $user->email }}" class="text-decoration-none text-break"> {{ $user->email }} </a> </div>
          <div class="mb-3"> <small class="text-muted d-block mb-1"> Phone Number </small>
            <div class="fw-semibold"> {{ $user->phone ?: 'Not Provided' }} </div>
          </div>
          <div class="mb-3"> <small class="text-muted d-block mb-1"> User ID </small>
            <div class="fw-semibold"> #{{ $user->id }} </div>
          </div>
          <div class="mb-3"> <small class="text-muted d-block mb-1"> Registered On </small>
            <div class="fw-semibold"> {{ $user->created_at?->format('d M Y, h:i A') ?? '-' }} </div>
          </div>
          <div> <small class="text-muted d-block mb-1"> Last Updated </small>
            <div class="fw-semibold"> {{ $user->updated_at?->format('d M Y') ?? '-' }} </div>
          </div>
        </div>
      </div>
    </div>
    <!-- Activity -->
    <div class="col-lg-8"> @if($user->role === 'employer')
      <!-- Employer Statistics -->
      <div class="row g-3 mb-4">
        <div class="col-md-4">
          <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-3"> <small class="text-muted">Total Jobs</small>
              <h3 class="fw-bold mt-2 mb-0"> {{ $jobs->count() }} </h3>
              <i class="bi bi-briefcase text-primary"></i> </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-3"> <small class="text-muted">Published Jobs</small>
              <h3 class="fw-bold text-success mt-2 mb-0"> {{ $jobs->where('status', 'Published')->count() }} </h3>
              <i class="bi bi-check-circle text-success"></i> </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-3"> <small class="text-muted">Applications Received</small>
              <h3 class="fw-bold text-primary mt-2 mb-0"> {{ $jobs->sum('applications_count') }} </h3>
              <i class="bi bi-file-earmark-person text-primary"></i> </div>
          </div>
        </div>
      </div>
      <!-- Posted Jobs -->
      <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
          <h5 class="fw-bold mb-0"> <i class="bi bi-briefcase me-2 text-primary"></i> Posted Jobs </h5>
        </div>
        <div class="card-body p-0">
          <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="listTable">
              <thead class="table-light">
                <tr>
                  <th class="ps-3">#</th>
                  <th>Job Title</th>
                  <th>Applications</th>
                  <th>Status</th>
                  <th>Posted On</th>
                  <th class="text-end pe-3">Actions</th>
                </tr>
              </thead>
              <tbody>
              
              @foreach($jobs as $k => $job)
              <tr>
                <td class="ps-3 text-muted"> {{ $k + 1 }} </td>
                <td><div class="fw-semibold"> {{ $job->title }} </div>
                  <small class="text-muted"> Job ID: #{{ $job->id }} </small> </td>
                <td><span class="badge bg-primary"> {{ $job->applications_count }} </span> </td>
                <td> @if($job->status === 'Published') <span class="badge bg-success"> Published </span> @elseif($job->status === 'Draft') <span class="badge bg-warning text-dark"> Draft </span> @else <span class="badge bg-secondary"> {{ $job->status }} </span> @endif </td>
                <td class="text-nowrap"> {{ $job->created_at?->format('d M Y') ?? '-' }} </td>
                <td class="text-end pe-3"><a href="{{ route('admin.job.show', $job->id) }}"
                                               class="btn btn-sm btn-outline-primary"
                                               title="View Job"> <i class="bi bi-eye"></i> </a> </td>
              </tr>
              @endforeach
              </tbody>
              
            </table>
          </div>
        </div>
      </div>
      @elseif($user->role === 'jobseeker')
      <!-- Jobseeker Statistics -->
      <div class="row g-3 mb-4">
        <div class="col-md-4">
          <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-3"> <small class="text-muted">Total Applications</small>
              <h3 class="fw-bold mt-2 mb-0"> {{ $applications->count() }} </h3>
              <i class="bi bi-file-earmark-text text-primary"></i> </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-3"> <small class="text-muted">Shortlisted</small>
              <h3 class="fw-bold text-primary mt-2 mb-0"> {{ $applications->where('status', 'Shortlisted')->count() }} </h3>
              <i class="bi bi-star text-primary"></i> </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-3"> <small class="text-muted">Hired</small>
              <h3 class="fw-bold text-success mt-2 mb-0"> {{ $applications->where('status', 'Hired')->count() }} </h3>
              <i class="bi bi-check-circle text-success"></i> </div>
          </div>
        </div>
      </div>
      <!-- Applied Jobs -->
      <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
          <h5 class="fw-bold mb-0"> <i class="bi bi-file-earmark-person me-2 text-primary"></i> Applied Jobs </h5>
        </div>
        <div class="card-body p-0">
          <div class="table-responsive">
            <table class="table table-hover align-middle mb-0"
                                   id="listTable">
              <thead class="table-light">
                <tr>
                  <th class="ps-3">#</th>
                  <th>Job Title</th>
                  <th>Application Status</th>
                  <th>Applied On</th>
                  <th>Resume</th>
                  <th class="text-end pe-3">Actions</th>
                </tr>
              </thead>
              <tbody>
              
              @foreach($applications as $k => $application)
              
              @php
              $statusClass = match(strtolower($application->status ?? 'pending')) {
              'pending' => 'bg-warning',
              'reviewed' => 'bg-info',
              'shortlisted' => 'bg-primary',
              'interview' => 'bg-info',
              'hired' => 'bg-success',
              'rejected' => 'bg-danger',
              default => 'bg-secondary',
              };
              @endphp
              <tr>
                <td class="ps-3 text-muted"> {{ $k + 1 }} </td>
                <td><div class="fw-semibold"> {{ $application->job?->title ?? 'Job Unavailable' }} </div>
                  <small class="text-muted"> Job ID: #{{ $application->job_id }} </small> </td>
                <td><span class="badge {{ $statusClass }}"> {{ ucfirst($application->status ?? 'Pending') }} </span> </td>
                <td class="text-nowrap"> {{ $application->created_at?->format('d M Y') ?? '-' }} </td>
                <td> @if($application->resume) <a href="{{ route('admin.application.resume', $application->id) }}"
                                                   class="btn btn-sm btn-outline-primary"> <i class="bi bi-download"></i></a> @else <span class="text-muted">-</span> @endif </td>
                <td class="text-end pe-3"><a href="{{ route('admin.application.show', $application->id) }}"
                                               class="btn btn-sm btn-outline-primary"
                                               title="View Application"> <i class="bi bi-eye"></i> </a> </td>
              </tr>
              @endforeach
              </tbody>
              
            </table>
          </div>
        </div>
      </div>
      @else
      <div class="card border-0 shadow-sm">
        <div class="card-body text-center py-5"> <i class="bi bi-activity display-4 text-muted"></i>
          <h5 class="mt-3">No Activity Available</h5>
          <p class="text-muted mb-0"> No role-specific activity is available for this user. </p>
        </div>
      </div>
      @endif </div>
  </div>
</div>
@endsection 