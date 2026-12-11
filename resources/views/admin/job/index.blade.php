@extends('admin.includes.base')

@section('title', 'Manage Jobs')

@section('content')
<div class="container-fluid py-4">
  <!-- Page Header -->
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
      <h4 class="fw-bold mb-1">Manage Jobs</h4>
      <p class="text-muted mb-0"> View, manage and monitor all job postings. </p>
    </div>
    <a href="{{ route('admin.job.create') }}"
           class="btn btn-primary"> <i class="bi bi-plus-circle me-2"></i> Add New Job </a> </div>
  
  @include('common.notify')
  <!-- Job Statistics -->
  <div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
      <div class="card border-0 shadow-sm h-100">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center">
            <div>
              <p class="text-muted mb-1">Total Jobs</p>
              <h3 class="fw-bold mb-0"> {{ number_format($totalJobs ?? 0) }} </h3>
            </div>
            <i class="bi bi-briefcase fs-2 text-primary"></i> </div>
        </div>
      </div>
    </div>
    <div class="col-6 col-xl-3">
      <div class="card border-0 shadow-sm h-100">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center">
            <div>
              <p class="text-muted mb-1">Published</p>
              <h3 class="fw-bold mb-0"> {{ number_format($publishedJobs ?? 0) }} </h3>
            </div>
            <i class="bi bi-check-circle fs-2 text-success"></i> </div>
        </div>
      </div>
    </div>
    <div class="col-6 col-xl-3">
      <div class="card border-0 shadow-sm h-100">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center">
            <div>
              <p class="text-muted mb-1">Pending</p>
              <h3 class="fw-bold mb-0"> {{ number_format($pendingJobs ?? 0) }} </h3>
            </div>
            <i class="bi bi-clock-history fs-2 text-warning"></i> </div>
        </div>
      </div>
    </div>
    <div class="col-6 col-xl-3">
      <div class="card border-0 shadow-sm h-100">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center">
            <div>
              <p class="text-muted mb-1">Closed</p>
              <h3 class="fw-bold mb-0"> {{ number_format($closedJobs ?? 0) }} </h3>
            </div>
            <i class="bi bi-x-circle fs-2 text-danger"></i> </div>
        </div>
      </div>
    </div>
  </div>
  <!-- Jobs Table -->
  <div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3">
      <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
        <h5 class="fw-bold mb-0"> <i class="bi bi-list-ul me-2"></i> All Jobs </h5>
        <!-- Search and Filter -->
        <!--<form method="GET"
                      action="{{ route('admin.job.index') }}"
                      class="d-flex flex-wrap gap-2">
          <input type="search"
                           name="search"
                           class="form-control"
                           placeholder="Search jobs..."
                           value="{{ request('search') }}"
                           style="max-width: 220px;">
          <select name="status"
                            class="form-select"
                            style="max-width: 170px;">
            <option value="">All Statuses</option>
            

                        @foreach(['Draft', 'Pending', 'Published', 'Rejected', 'Closed', 'Expired'] as $status)
                            
            <option value="{{ $status }}"
                                {{ request('status') === $status ? 'selected' : '' }}> {{ $status }} </option>
            
                        @endforeach
                    
          </select>
          <button type="submit" class="btn btn-primary"> <i class="bi bi-search"></i> <span class="d-none d-sm-inline ms-1">Search</span> </button>
          <a href="{{ route('admin.job.index') }}"
                       class="btn btn-outline-secondary"> <i class="bi bi-arrow-clockwise"></i> </a>
        </form>-->
      </div>
    </div>
    <div class="card-body p-0">
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0" id="listTable">
          <thead class="table-light">
            <tr>
              <th class="ps-3">#</th>
              <th>Job Details</th>
              <th>Location</th>
              <th>Job Type</th>
              <th>Salary</th>
              <th>Status</th>
              <th>Posted</th>
              <th class="text-end pe-3">Actions</th>
            </tr>
          </thead>
          <tbody>
          
          @forelse($jobs as $k=>$job)
          <tr>
            <td class="ps-3 text-muted"> {{ $k+1 }} </td>
            <!-- Job Details -->
            <td><div class="fw-semibold"> {{ $job->title }} </div>
              <small class="text-muted"> {{ $job->job_code ?? 'JOB-' . $job->id }} </small> @if($job->is_featured) <span class="badge bg-info ms-1"> Featured </span> @endif
              
              @if($job->is_urgent) <span class="badge bg-danger ms-1"> Urgent </span> @endif </td>
            <!-- Location -->
            <td><i class="bi bi-geo-alt text-muted me-1"></i> {{ collect([$job->city, $job->country])->filter()->implode(', ') ?: 'Not specified' }} </td>
            <!-- Job Type -->
            <td><span class="badge bg-light text-dark border"> {{ $job->job_type }} </span> </td>
            <!-- Salary -->
            <td> @if($job->show_salary && ($job->salary_min !== null || $job->salary_max !== null)) <span class="text-nowrap"> {{ $job->salary_currency }}
              @if($job->salary_min !== null)
              {{ number_format($job->salary_min) }}
              @endif
              
              @if($job->salary_min !== null && $job->salary_max !== null)
              -
              @endif
              
              @if($job->salary_max !== null)
              {{ number_format($job->salary_max) }}
              @endif </span> <small class="d-block text-muted"> {{ $job->salary_period }} </small> @else <span class="text-muted">Not disclosed</span> @endif </td>
            <!-- Status -->
            <td> @php
              $statusClasses = [
              'Published' => 'bg-success',
              'Pending'   => 'bg-warning',
              'Draft'     => 'bg-secondary',
              'Rejected'  => 'bg-danger',
              'Closed'    => 'bg-dark',
              'Expired'   => 'bg-info',
              ];
              @endphp <span class="badge {{ $statusClasses[$job->status] ?? 'bg-secondary' }}"> {{ $job->status }} </span> </td>
            <!-- Posted Date -->
            <td><span class="text-nowrap"> {{ $job->created_at?->format('d M Y') ?? '-' }} </span> </td>
            <!-- Actions -->
            <td class="text-end pe-3"><div class="btn-group btn-group-sm"> <a target="_blank" href="{{ route('jobs.show', $job->slug) }}"
                                           class="btn btn-outline-info"
                                           title="View Job"> <i class="bi bi-eye"></i> </a> <a href="{{ route('admin.job.edit', $job->id) }}"
                                           class="btn btn-outline-primary"
                                           title="Edit Job"> <i class="bi bi-pencil-square"></i> </a>
                <form method="POST"
                                              action="{{ route('admin.job.destroy', $job->id) }}"
                                              onsubmit="return confirm('Are you sure you want to delete this job?');">
                  @csrf
                  @method('DELETE')
                  <button type="submit"
                                                    class="btn btn-outline-danger rounded-start-0"
                                                    title="Delete Job"> <i class="bi bi-trash"></i> </button>
                </form>
              </div></td>
          </tr>
          @empty
          <tr>
            <td colspan="8" class="text-center py-5"><i class="bi bi-briefcase fs-1 text-muted"></i>
              <h5 class="mt-3">No Jobs Found</h5>
              <p class="text-muted"> No job postings match your search. </p>
              <a href="{{ route('admin.job.create') }}"
                                       class="btn btn-primary"> <i class="bi bi-plus-circle me-1"></i> Add New Job </a> </td>
          </tr>
          @endforelse
          </tbody>
          
        </table>
      </div>
    </div>
    </div>
</div>
@endsection 