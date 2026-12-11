@extends('admin.includes.base')

@section('content')
    <main class="container-fluid px-3 px-lg-4 py-4 flex-grow-1">
        <!-- Page Heading -->
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <h4 class="fw-bold mb-1">Dashboard Overview</h4>
                <p class="text-muted mb-0"> Welcome back! Here's what's happening in your job portal. </p>
            </div>
            <span class="badge bg-primary"> <i class="bi bi-calendar3 me-1"></i> {{ now()->format('d M Y') }} </span>
        </div>
        @include('common.notify')
        <!-- Statistics -->
        <div class="row g-3 mb-4">
            <!-- Total Jobs -->
            <div class="col-sm-6 col-xl-4 col-xxl-2">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <p class="text-muted small mb-2">Total Jobs</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <h3 class="fw-bold mb-0">{{ number_format($totalJobs) }}</h3>
                            <i class="bi bi-briefcase-fill fs-2 text-primary"></i>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Active Jobs -->
            <div class="col-sm-6 col-xl-4 col-xxl-2">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <p class="text-muted small mb-2">Active Jobs</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <h3 class="fw-bold mb-0">{{ number_format($activeJobs) }}</h3>
                            <i class="bi bi-check-circle-fill fs-2 text-success"></i>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Employers -->
            <div class="col-sm-6 col-xl-4 col-xxl-2">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <p class="text-muted small mb-2">Employers</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <h3 class="fw-bold mb-0">{{ number_format($employers) }}</h3>
                            <i class="bi bi-building fs-2 text-info"></i>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Jobseekers -->
            <div class="col-sm-6 col-xl-4 col-xxl-2">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <p class="text-muted small mb-2">Job Seekers</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <h3 class="fw-bold mb-0">{{ number_format($jobseekers) }}</h3>
                            <i class="bi bi-people-fill fs-2 text-warning"></i>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Applications -->
            <div class="col-sm-6 col-xl-4 col-xxl-2">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <p class="text-muted small mb-2">Applications</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <h3 class="fw-bold mb-0">{{ number_format($applications) }}</h3>
                            <i class="bi bi-file-earmark-person fs-2 text-secondary"></i>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Pending Approvals -->
            <div class="col-sm-6 col-xl-4 col-xxl-2">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <p class="text-muted small mb-2">Pending Approvals</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <h3 class="fw-bold mb-0">{{ number_format($pendingApprovals) }}</h3>
                            <i class="bi bi-hourglass-split fs-2 text-danger"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Recent Jobs and Quick Actions -->
        <div class="row g-4 mb-4">
            <!-- Recent Jobs -->
            <div class="col-xl-8">
                <div class="card border-0 shadow-sm h-100">
                    <div
                        class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <h5 class="fw-bold mb-0"> <i class="bi bi-briefcase me-2 text-primary"></i> Recent Job Postings
                        </h5>
                        <a href="{{ route('admin.job.index') }}" class="btn btn-sm btn-outline-primary"> View All <i
                                class="bi bi-arrow-right ms-1"></i> </a>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="ps-3">Job Title</th>
                                        <th>Employer</th>
                                        <th>Status</th>
                                        <th>Posted On</th>
                                        <th class="text-end pe-3">Action</th>
                                    </tr>
                                </thead>
                                <tbody>

                                    @forelse($recentJobs as $job)
                                        <tr>
                                            <td class="ps-3">
                                                <div class="fw-semibold"> {{ $job->title }} </div>
                                                <small class="text-muted"> Job ID: #{{ $job->id }} </small>
                                            </td>
                                            <td> {{ $job->employer?->name ?? 'Unknown Employer' }} </td>
                                            <td>
                                                @if ($job->status === 'Published')
                                                    <span class="badge bg-success">Published</span>
                                                @elseif($job->status === 'Pending')
                                                    <span class="badge bg-warning">Pending</span>
                                                @elseif($job->status === 'Draft')
                                                    <span class="badge bg-secondary">Draft</span>
                                                @elseif($job->status === 'Closed')
                                                    <span class="badge bg-danger">Closed</span>
                                                @else
                                                    <span class="badge bg-secondary"> {{ $job->status ?? 'Unknown' }}
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="text-nowrap"> {{ $job->created_at?->format('d M Y') ?? '-' }} </td>
                                            <td class="text-end pe-3"><a href="{{ url('jobs/' . $job->slug) }}"
                                                    target="_blank" class="btn btn-sm btn-outline-primary" title="View Job">
                                                    <i class="bi bi-eye"></i> </a> </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center py-5"><i
                                                    class="bi bi-briefcase fs-1 text-muted"></i>
                                                <h5 class="mt-3">No Jobs Found</h5>
                                                <p class="text-muted mb-0"> No job postings are available yet. </p>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>

                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Quick Actions -->
            <div class="col-xl-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white py-3">
                        <h5 class="fw-bold mb-0"> <i class="bi bi-lightning-charge me-2 text-primary"></i> Quick Actions
                        </h5>
                    </div>
                    <div class="card-body d-grid gap-3 align-content-start"> <a href="{{ route('admin.job.create') }}"
                            class="btn btn-primary text-start py-2"> <i class="bi bi-plus-circle me-2"></i> Post New Job
                        </a> <a href="{{ route('admin.job.index') }}" class="btn btn-outline-primary text-start py-2"> <i
                                class="bi bi-briefcase me-2"></i> Manage Jobs </a> <a
                            href="{{ route('admin.user.index', ['role' => 'employer']) }}"
                            class="btn btn-outline-primary text-start py-2"> <i class="bi bi-building me-2"></i> Manage
                            Employers </a> <a href="{{ route('admin.user.index', ['role' => 'jobseeker']) }}"
                            class="btn btn-outline-primary text-start py-2"> <i class="bi bi-people me-2"></i> Manage
                            Jobseekers </a> <a href="{{ route('admin.job.application') }}"
                            class="btn btn-outline-primary text-start py-2"> <i class="bi bi-file-earmark-text me-2"></i>
                            Review Applications </a> </div>
                </div>
            </div>
        </div>
    </main>
@endsection
