@extends('includes.base_user')
@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/user_style.css') }}">
@endpush

@section('content')
<div class="container">
  <div class="mb-4">
    <h4 class="fw-bold mb-1">My Applications</h4>
    <p class="text-muted mb-0"> Track your job applications and stay updated on their progress. </p>
  </div>
  @include('common.notify')
  <div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
      <h5 class="fw-bold mb-0"> <i class="bi bi-file-earmark-check me-2 text-primary"></i> Applied Jobs </h5>
      <span class="badge bg-primary"> {{ $applications->total() }} Applications </span> </div>
    <div class="card-body p-0"> @if($applications->count() > 0)
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead class="table-light">
            <tr>
              <th class="ps-4">Job Title</th>
              <th>Company</th>
              <th>Applied On</th>
              <th>Application Status</th>
              <th class="text-end pe-4">Action</th>
            </tr>
          </thead>
          <tbody>
          
          @foreach($applications as $application)
          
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
            <td class="ps-4"><span class="fw-semibold"> {{ $application->job?->title ?? 'Job Unavailable' }} </span> </td>
            <td> {{ $application->job?->employer?->company_name ?? 'N/A' }} </td>
            <td class="text-muted small"> {{ $application->created_at->format('d M Y') }} </td>
            <td><span class="badge {{ $statusClasses[$application->status] ?? 'bg-secondary' }}"> {{ $application->status }} </span> </td>
            <td class="text-end pe-4"> @if($application->job) <a href="{{ url('user/application/'.$application->id) }}" class="btn btn-sm btn-outline-primary"> <i class="bi bi-eye"></i> </a> @else <span class="text-muted small"> Unavailable </span> @endif </td>
          </tr>
          @endforeach
          </tbody>
          
        </table>
      </div>
      @else
      <div class="text-center py-5 px-3"> <i class="bi bi-file-earmark-text text-muted"
                       style="font-size: 45px;"></i>
        <h5 class="fw-bold mt-3"> No Applications Yet </h5>
        <p class="text-muted mb-3"> You haven't applied for any jobs yet.
          Explore available opportunities and take the next step in your career. </p>
        <a href="{{ url('/jobs') }}" class="btn btn-primary"> <i class="bi bi-search me-2"></i> Explore Jobs </a> </div>
      @endif </div>
    @if($applications->hasPages())
    <div class="card-footer bg-white py-3"> {{ $applications->links() }} </div>
    @endif </div>
</div>
@endsection 