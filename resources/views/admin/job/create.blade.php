@extends('admin.includes.base')

@section('content')
    <div class="container-fluid py-4">
        <!-- Page Header -->
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <h4 class="fw-bold mb-1">Add Job</h4>
            </div>
            <a href="{{ route('admin.job.index') }}" class="btn btn-outline-secondary"> <i class="bi bi-arrow-left me-1"></i>
                Back to Jobs </a>
        </div>
        @include('common.notify')
        @include('partials.job_form', ['isAdmin' => true])
    </div>
@endsection
