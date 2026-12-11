 @extends('includes.base')

 @section('content')
<section class="breadcrumb-section text-white rounded-0 m-0 py-4">
    <div class="container d-flex justify-content-between align-items-center">
        <h2 class="fw-semibold mb-0">{{ $employer->company_name }}</h2>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb border-0 mb-0">
                <li class="breadcrumb-item"> <a href="{{ route('home') }}" class="text-white text-decoration-none"> Home </a> </li>
                <li class="breadcrumb-item active text-white" aria-current="page">{{ $employer->company_name }}</li>
            </ol>
        </nav>
    </div>
</section>
<section class="py-5 bg-light">
    <div class="container">
        <!-- Company Profile -->
        <div class="card border-0 shadow-sm rounded-3 mb-4">
            <div class="card-body p-3 p-lg-3">
                <div class="row align-items-center g-4">
                    <!-- Company Logo -->
                    <div class="col-md-auto text-center"> @if ($employer->company_logo) <img src="{{ asset('storage/' . $employer->company_logo) }}" alt="{{ $employer->company_name }}" class="img-thumbnail rounded-3" style="width:130px;height:130px;object-fit:contain;"> @else
                        <div class="bg-light rounded-3 d-flex align-items-center justify-content-center mx-auto" style="width:130px;height:130px;"> <i class="bi bi-building fs-1 text-primary"></i> </div>
                        @endif </div>
                    <!-- Company Information -->
                    <div class="col-md">
                        <h2 class="fw-bold mb-3"> {{ $employer->company_name }} </h2>
                        <p class="text-muted mb-2"> <i class="bi bi-geo-alt text-primary me-2"></i> {{ $employer->company_address ?? 'Location not available' }} </p>
                        @if ($employer->company_email)
                        <p class="text-muted mb-2"> <i class="bi bi-envelope text-primary me-2"></i> {{ $employer->company_email }} </p>
                        @endif
                        
                        @if ($employer->company_phone)
                        <p class="text-muted mb-0"> <i class="bi bi-telephone text-primary me-2"></i> {{ $employer->company_phone }} </p>
                        @endif </div>
                    <!-- Available Jobs Count -->
                    <div class="col-md-auto text-center">
                        <div class="bg-light rounded-3 p-4">
                            <h3 class="fw-bold text-primary mb-1"> {{ $jobs->total() }} </h3>
                            <span class="text-muted"> Open
                            {{ \Illuminate\Support\Str::plural('Position', $jobs->total()) }} </span> </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Available Jobs -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="fw-bold mb-1">Available Jobs</h4>
                <p class="text-muted mb-0"> Explore opportunities at {{ $employer->company_name }}. </p>
            </div>
        </div>
        <div class="row g-3"> @forelse($jobs as $job)
            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-3 h-100">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-2"> <a href="{{ route('jobs.show', $job->slug) }}" class="text-decoration-none text-dark"> {{ $job->title }} </a> </h5>
                        <p class="text-muted small mb-3"> <i class="bi bi-building me-1"></i> {{ $employer->company_name }} </p>
                        <div class="d-flex flex-wrap gap-2 mb-3"> @if (!empty($job->location)) <span class="badge bg-light text-dark border"> <i class="bi bi-geo-alt me-1"></i> {{ $job->location }} </span> @endif
                            @if (!empty($job->job_type)) <span class="badge bg-light text-dark border"> <i class="bi bi-clock me-1"></i> {{ $job->job_type }} </span> @endif </div>
                        <a href="{{ route('jobs.show', $job->slug) }}" class="btn btn-outline-primary rounded-pill px-4"> View Job <i class="bi bi-arrow-right ms-1"></i> </a> </div>
                </div>
            </div>
            @empty
            <div class="col-12">
                <div class="card border-0 shadow-sm rounded-3">
                    <div class="card-body text-center py-5"> <i class="bi bi-briefcase fs-1 text-muted"></i>
                        <h5 class="mt-3">No Open Positions</h5>
                        <p class="text-muted mb-0"> This employer has no available jobs at the moment. </p>
                    </div>
                </div>
            </div>
            @endforelse </div>
        <!-- Pagination -->
        @if ($jobs->hasPages())
        <div class="mt-4"> {{ $jobs->links('pagination::bootstrap-5') }} </div>
        @endif </div>
</section>
@endsection 