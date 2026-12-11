@extends('includes.base_user')
@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/user_style.css') }}">
@endpush

@section('content')
<div class="container py-4">
  <div class="mb-4">
    <h4 class="fw-bold mb-1">Saved Jobs</h4>
    <p class="text-muted mb-0"> Manage your saved job opportunities and apply whenever you're ready. </p>
  </div>
  @include('common.notify')
  <div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
      <h5 class="fw-bold mb-0"> <i class="bi bi-bookmark-check me-2 text-primary"></i> My Saved Jobs </h5>
      <span class="badge bg-primary"> {{ $savedJobs->total() }} Saved Jobs </span> </div>
    <div class="card-body p-0"> @if($savedJobs->count() > 0)
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead class="table-light">
            <tr>
              <th class="ps-4">Job Details</th>
              <th>Location</th>
              <th>Job Type</th>
              <th>Status</th>
              <th class="text-end pe-4">Actions</th>
            </tr>
          </thead>
          <tbody>
          
          @foreach($savedJobs as $job)
          <tr>
            <td class="ps-4"><div class="fw-semibold mb-1"> {{ $job->title }} </div>
              <div class="small text-muted"> <i class="bi bi-building me-1"></i> {{ $job->employer?->company_name ?? 'Company' }} </div></td>
            <td><span class="small text-muted"> <i class="bi bi-geo-alt me-1"></i> {{ $job->location ?? 'Not specified' }} </span> </td>
            <td><span class="badge bg-light text-dark border"> {{ $job->job_type }} </span> </td>
            <td> @if($job->status === 'Published') <span class="badge bg-success"> Published </span> @else <span class="badge bg-secondary"> Unavailable </span> @endif </td>
            <td class="text-end pe-4"><div class="d-flex justify-content-end align-items-center gap-2"> @if($job->status === 'Published') <a href="{{ route('jobs.show', $job->slug) }}"
                                                   class="btn btn-sm btn-outline-primary"> <i class="bi bi-eye me-1"></i> View </a> @endif
                <form action="{{ route('user.saved.jobs.remove', $job->id) }}"
                                                  method="POST"
                                                  class="m-0"
                                                  onsubmit="return confirm('Remove this job from saved jobs?');">
                  @csrf
                  @method('DELETE')
                  <button type="submit"
                                                        class="btn btn-sm btn-outline-danger"
                                                        title="Remove Saved Job"> <i class="bi bi-trash"></i> </button>
                </form>
              </div></td>
          </tr>
          @endforeach
          </tbody>
          
        </table>
      </div>
      @else
      <div class="text-center py-5 px-3"> <i class="bi bi-bookmark text-muted"
                       style="font-size: 45px;"></i>
        <h5 class="fw-bold mt-3"> No Saved Jobs Yet </h5>
        <p class="text-muted mb-3"> You haven't saved any jobs yet.
          Explore available opportunities and bookmark
          the ones that interest you. </p>
        <a href="{{ url('/jobs') }}"
                       class="btn btn-primary px-4"> <i class="bi bi-search me-2"></i> Explore Jobs </a> </div>
      @endif </div>
    @if($savedJobs->hasPages())
    <div class="card-footer bg-white py-3"> {{ $savedJobs->links() }} </div>
    @endif </div>
</div>
@endsection 