@extends('includes.base_user')
@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/user_style.css') }}">
@endpush
@section('content')
    <div class="">
        <div class="mb-4">
            <h4 class="fw-bold mb-1">Manage Jobs</h4>
            <p class="text-muted mb-0">View and manage your job postings.</p>
        </div>
        @include('common.notify')
        <div class="card border-0 shadow-sm dash-card">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0"> <i class="bi bi-file-earmark-person me-2 text-primary"></i> All Jobs </h5>
                <span class="badge bg-primary"> {{ $jobs->total() }} Jobs </span>
            </div>
            <div class="card-body p-0">
                @if ($jobs->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover table-stripped align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Job Title</th>
                                    <th>Category</th>
                                    <th>Type</th>
                                    <th>Status</th>
                                    <th>Posted</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>

                                @forelse($jobs as $job)
                                    <tr>
                                        <td>
                                            <div class="fw-semibold">{{ $job->title }}</div>
                                            <small class="text-muted">{{ $job->job_code }}</small>
                                        </td>
                                        <td>{{ optional($job->category)->name ?? '�' }}</td>
                                        <td>{{ $job->job_type }}</td>
                                        <td> @php
                                            $colors = [
                                                'Published' => 'success',
                                                'Pending' => 'warning',
                                                'Draft' => 'secondary',
                                                'Rejected' => 'danger',
                                            ];
                                        @endphp <span
                                                class="badge bg-{{ $colors[$job->status] ?? 'secondary' }}">
                                                {{ $job->status }} </span> </td>
                                        <td>{{ optional($job->created_at)->format('d M Y') }}</td>
                                        <td>
                                            <div class="d-flex justify-content-end gap-2"> <a
                                                    href="{{ url('/jobs/' . $job->slug) }}"
                                                    class="btn btn-sm btn-outline-primary" title="View"
                                                    aria-label="View job"> <i class="bi bi-eye"></i> </a>
                                                @if (in_array($job->status, ['Draft', 'Pending', 'Rejected']))
                                                    <a href="{{ route('employer.job.edit', $job->id) }}"
                                                        class="btn btn-sm btn-outline-success" title="Edit"
                                                        aria-label="Edit job"> <i class="bi bi-pencil-square"></i> </a>
                                                    <form method="POST"
                                                        action="{{ route('employer.job.delete', $job->id) }}"
                                                        onsubmit="return confirm('Delete this job?');">
                                                        @csrf
                                                        <button type="submit" class="btn btn-sm btn-outline-danger"
                                                            title="Delete" aria-label="Delete job"> <i
                                                                class="bi bi-trash"></i> </button>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-5"><i
                                                class="bi bi-briefcase fs-1 text-muted"></i>
                                            <h6 class="fw-bold mt-3">No Jobs Posted Yet</h6>
                                            <p class="text-muted">Post your first job to start hiring.</p>
                                            <a href="{{ route('employer.job.create') }}" class="btn btn-primary">Post a
                                                Job</a>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>

                        </table>
                    </div>
                @else
                    <div class="text-center py-5 px-3"> <i class="bi bi-inbox text-muted" style="font-size: 45px;"></i>
                        <h5 class="fw-bold mt-3"> No Jobs Yet </h5>
                        <p class="text-muted mb-0"> Jobs submitted by you will appear here. </p>
                    </div>
                @endif
            </div>
            @if ($jobs->hasPages())
                <div class="card-footer bg-white py-3"> {{ $jobs->links() }} </div>
            @endif
        </div>
    </div>
@endsection
