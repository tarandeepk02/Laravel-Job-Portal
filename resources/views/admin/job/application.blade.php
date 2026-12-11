@extends('admin.includes.base')

@section('content')
<div class="container-fluid py-4">
  <!-- Page Header -->
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
      <h4 class="fw-bold mb-1">Job Applications</h4>
      <p class="text-muted mb-0"> Manage and review all submitted job applications. </p>
    </div>
    <span class="badge bg-primary fs-6"> Total Applications: {{ $applications->count() }} </span> </div>
  @include('common.notify')
  <!-- Applications Table -->
  <div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3">
      <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
        <h5 class="fw-bold mb-0"> <i class="bi bi-file-earmark-person me-2"></i> All Applications </h5>
      </div>
    </div>
    <div class="card-body p-0">
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0" id="listTable">
          <thead class="table-light">
            <tr>
              <th class="ps-3">#</th>
              <th>Applicant</th>
              <th>Job Applied</th>
              <th>Phone</th>
              <th>Resume</th>
              <th>Status</th>
              <th>Applied On</th>
              <th class="text-end pe-3">Actions</th>
            </tr>
          </thead>
          <tbody>
          
          @foreach($applications as $k => $application)
          <tr>
            <td class="ps-3 text-muted"> {{ $k + 1 }} </td>
            <!-- Applicant -->
            <td><div class="d-flex align-items-center gap-3">
                <div class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center"
                                         style="width:42px;height:42px;flex-shrink:0;"> <i class="bi bi-person-fill text-primary fs-5"></i> </div>
                <div>
                  <div class="fw-semibold"> {{ $application->name }} </div>
                  <small class="text-muted"> {{ $application->email }} </small> </div>
              </div></td>
            <!-- Job -->
            <td><div class="fw-semibold"> {{ $application->job?->title ?? 'Job Unavailable' }} </div>
              <small class="text-muted"> Job ID: #{{ $application->job_id }} </small> </td>
            <!-- Phone -->
            <td class="text-nowrap"> {{ $application->phone ?? '-' }} </td>
            <!-- Resume -->
            <td> @if($application->resume) <a href="{{ route('admin.application.resume', $application->id) }}"
                                       class="btn btn-sm btn-outline-primary"> <i class="bi bi-download"></i> </a> @else <span class="text-muted">Not Uploaded</span> @endif </td>
            <!-- Status -->
            <td> @php
              $statusClass = match(strtolower($application->status ?? 'pending')) {
              'pending' => 'bg-warning',
              'reviewed' => 'bg-info text-dark',
              'shortlisted' => 'bg-primary',
              'interview' => 'bg-info text-dark',
              'hired' => 'bg-success',
              'rejected' => 'bg-danger',
              default => 'bg-secondary',
              };
              @endphp <span class="badge {{ $statusClass }}"> {{ ucfirst($application->status ?? 'Pending') }} </span> </td>
            <!-- Date -->
            <td class="text-nowrap"> {{ $application->created_at?->format('d M Y') ?? '-' }}
              <div> <small class="text-muted"> {{ $application->created_at?->format('h:i A') }} </small> </div></td>
            <!-- Actions -->
            <td class="text-end pe-3"><div class="d-inline-flex gap-1"> <a href="{{ route('admin.application.show', $application->id) }}"
                                       class="btn btn-sm btn-outline-primary"
                                       title="View Application"> <i class="bi bi-eye"></i> </a> </div></td>
          </tr>
          @endforeach
          </tbody>
          
        </table>
      </div>
    </div>
  </div>
</div>
@endsection 