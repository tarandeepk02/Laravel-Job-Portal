@extends('includes.base_user')
@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/user_style.css') }}">
@endpush
@section('content')
<div class="">
  <div class="mb-4">
    <h4 class="fw-bold mb-1">Job Applications</h4>
    <p class="text-muted mb-0"> Review and manage applications received for your job postings. </p>
  </div>
  @include('common.notify')
  <div class="card border-0 shadow-sm dash-card">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
      <h5 class="fw-bold mb-0"> <i class="bi bi-file-earmark-person me-2 text-primary"></i> Received Applications </h5>
      <span class="badge bg-primary"> {{ $applications->total() }} Applications </span> </div>
    <div class="card-body p-0"> @if($applications->count() > 0)
      <div class="table-responsive">
        <table class="table table-hover table-stripped align-middle mb-0">
          <thead class="table-light">
            <tr>
              <th class="ps-4">Applicant</th>
              <th>Applied For</th>
              <th>Applied On</th>
              <th>Status</th>
              <th>Resume</th>
              <th class="text-end pe-4">Action</th>
            </tr>
          </thead>
          <tbody>
          
          @foreach($applications as $application)
          <tr>
            <td class="ps-4"><div class="fw-semibold"> {{ $application->name }} </div>
              <div class="small text-muted"> {{ $application->email }} </div></td>
            <td><span class="fw-medium"> {{ $application->job?->title ?? 'Job Unavailable' }} </span> </td>
            <td class="text-muted small"> {{ $application->created_at->format('d M Y') }} </td>
            <td> @php
              $statusClasses = [
              'Pending' => 'bg-warning text-dark',
              'Reviewed' => 'bg-info text-dark',
              'Shortlisted' => 'bg-primary',
              'Interview' => 'bg-info',
              'Accepted' => 'bg-success',
              'Rejected' => 'bg-danger',
              ];
              @endphp <span class="badge {{ $statusClasses[$application->status] ?? 'bg-secondary' }}"> {{ $application->status }} </span> </td>
            <td> @if($application->resume) <a href="{{ route('employer.application.resume', $application->id) }}"
                                               class="text-decoration-none"
                                               target="_blank"> <i class="bi bi-file-earmark-arrow-down me-1"></i> Resume </a> @else <span class="text-muted">N/A</span> @endif </td>
            <td class="text-end pe-4"><a href="{{ route('employer.application.show', $application->id) }}"
                                           class="btn btn-sm btn-outline-primary"> <i class="bi bi-eye me-1"></i> View </a> </td>
          </tr>
          @endforeach
          </tbody>
          
        </table>
      </div>
      @else
      <div class="text-center py-5 px-3"> <i class="bi bi-inbox text-muted"
                       style="font-size: 45px;"></i>
        <h5 class="fw-bold mt-3"> No Applications Yet </h5>
        <p class="text-muted mb-0"> Applications submitted by candidates for your
          job postings will appear here. </p>
      </div>
      @endif </div>
    @if($applications->hasPages())
    <div class="card-footer bg-white py-3"> {{ $applications->links() }} </div>
    @endif </div>
</div>
@endsection 