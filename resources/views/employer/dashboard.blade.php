@extends('includes.base_user')
@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/user_style.css') }}">
@endpush
@section('content')
<div>
    <!-- Welcome -->
    @include('common.notify')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1"> Welcome Back, {{ Auth::guard('employer')->user()->name }}! </h4>
            <p class="text-muted mb-0"> Manage your job postings and find the right talent. </p>
        </div>
        <a href="{{ url('/employer/job/create') }}" class="btn btn-primary"> <i class="bi bi-plus-circle me-2"></i> Post a
            Job </a>
    </div>
    <!-- Statistics -->
    <div class="row g-3 mb-4">
        <!-- Total Jobs -->
        <div class="col-md-4">
            <div class="dashboard-card p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1"> Total Jobs </p>
                        <h3 class="fw-bold mb-0">{{ $totalJobs }}</h3>
                    </div>
                    <div class="stat-icon bg-primary bg-opacity-10 text-primary"> <i class="bi bi-briefcase"></i> </div>
                </div>
            </div>
        </div>
        <!-- Active Jobs -->
        <div class="col-md-4">
            <div class="dashboard-card p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1"> Active Jobs </p>
                        <h3 class="fw-bold mb-0">{{ $activeJobs }}</h3>
                    </div>
                    <div class="stat-icon bg-success bg-opacity-10 text-success"> <i class="bi bi-check-circle"></i>
                    </div>
                </div>
            </div>
        </div>
        <!-- Applications -->
        <div class="col-md-4">
            <div class="dashboard-card p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1"> Applications </p>
                        <h3 class="fw-bold mb-0">{{ $applications }}</h3>
                    </div>
                    <div class="stat-icon bg-warning bg-opacity-10 text-warning"> <i class="bi bi-people"></i> </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Recent Job Postings -->
    <div class="card border-0 shadow-sm dash-card">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h5 class="fw-bold mb-0"> <i class="bi bi-briefcase me-2"></i> Recent Job Postings </h5>
            <a href="{{ url('/employer/job') }}" class="btn btn-sm btn-outline-primary text-decoration-none small"> View
                All </a>
        </div>
        <div class="card-body p-0">
            @if ($recentJobs->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover table-bordered align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Job Title</th>
                            <th>Status</th>
                            <th>Posted On</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($recentJobs as $job)
                        <tr>
                            <td><span class="fw-semibold"> {{ $job->title }} </span> </td>
                            <td>
                                @if ($job->status === 'Published')
                                <span class="badge bg-success"> Published </span>
                                @elseif($job->status === 'Draft')
                                <span class="badge bg-secondary"> Draft </span>
                                @else
                                <span class="badge bg-warning text-dark"> {{ $job->status }} </span>
                                @endif
                            </td>
                            <td class="text-muted small"> {{ $job->created_at->format('d M Y') }} </td>
                            <td class="text-end">
                                @if (in_array($job->status, ['Draft', 'Pending', 'Rejected']))
                                <a href="{{ url('/employer/job/' . $job->id . '/edit') }}" class="btn btn-sm btn-outline-success"> <i class="bi bi-pencil-square"></i>
                                    Edit </a>
                                @endif
                                <a href="{{ url('/jobs/' . $job->slug) }}" class="btn btn-sm btn-outline-primary" title="View" aria-label="View job" target="_blank"> <i class="bi bi-eye"></i> </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <div class="text-center py-5"> <i class="bi bi-briefcase text-muted" style="font-size: 40px;"></i>
                <h6 class="fw-bold mt-3"> Start Hiring Today </h6>
                <p class="text-muted"> You haven't posted any jobs yet. Create your first job
                    posting to attract qualified candidates. </p>
                <a href="{{ url('/employer/job/create') }}" class="btn btn-primary"> <i class="bi bi-plus-circle me-2"></i> Post Your First Job </a>
            </div>
            @endif
        </div>
        @if ($recentJobs->hasPages())
        <div class="card-footer bg-white py-3"> {{ $recentJobs->links() }} </div>
        @endif
    </div>
</div>
@endsection