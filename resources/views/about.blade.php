@extends('includes.base')

@push('styles')
@endpush

@section('content')
<section class="breadcrumb-section text-white rounded-0 m-0 py-4">
    <div class="container d-flex justify-content-between align-items-center">
        <h2 class="fw-semibold mb-0">About Us</h2>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb border-0 mb-0">
                <li class="breadcrumb-item"> <a href="{{ route('home') }}" class="text-white text-decoration-none">Home</a> </li>
                <li class="breadcrumb-item active text-white" aria-current="page">About Us</li>
            </ol>
        </nav>
    </div>
</section>
<!-- Hero -->
<section class="py-5">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-7"> <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 mb-3"> About
                JobPortal </span>
                <h1 class="display-5 fw-bold mb-4"> Connecting Talent with <span class="text-success">Opportunity</span> </h1>
                <p class="lead text-muted mb-3"> JobPortal is an online recruitment platform designed to connect jobseekers with employers through a simple, accessible, and organized hiring experience. </p>
                <p class="text-muted mb-4"> Whether you're looking for your next career opportunity or searching for the right candidate, our platform brings job discovery, applications, and recruitment management together in one place. </p>
                <div class="d-flex flex-wrap gap-3"> <a href="{{ url('/jobs') }}" class="btn btn-success px-4 py-2"> <i class="bi bi-search me-2"></i> Explore Jobs </a> <a href="{{ url('/contact') }}" class="btn btn-outline-success px-4 py-2"> Contact Us </a> </div>
            </div>
            <div class="col-lg-5">
                <div class="bg-white border rounded-4 p-4 p-md-5 shadow-sm">
                    <div
                            class="d-inline-flex bg-primary bg-opacity-10 text-primary rounded-3 align-items-center justify-content-center py-2 px-3 mb-3"> <i class="bi bi-people fs-4"></i> </div>
                    <h4 class="fw-bold mb-3"> One Platform. More Possibilities. </h4>
                    <p class="text-muted mb-4"> Making recruitment easier for everyone through a connected digital experience. </p>
                    <div class="mb-3"> <i class="bi bi-check-circle-fill text-success"></i> Discover relevant job opportunities </div>
                    <div class="mb-3"> <i class="bi bi-check-circle-fill text-success"></i> Apply for jobs online </div>
                    <div class="mb-3"> <i class="bi bi-check-circle-fill text-success"></i> Manage applications in one place </div>
                    <div> <i class="bi bi-check-circle-fill text-success"></i> Connect employers with candidates </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Who We Serve -->
<section class="bg-light py-5">
    <div class="container">
        <div class="text-center mb-5"> <span class="text-success fw-semibold small"> WHO WE SERVE </span>
            <h2 class="fw-bold mt-2"> Built for Jobseekers and Employers </h2>
            <p class="text-muted mb-0"> Practical tools for every stage of the recruitment journey. </p>
        </div>
        <div class="row g-4">
            <div class="col-md-6">
                <div class="card p-4 p-lg-5">
                    <h3 class="h4 fw-bold mb-3"> For Jobseekers </h3>
                    <p class="text-muted"> Find opportunities that match your interests, apply online, and stay informed about your application progress. </p>
                    <div class="mb-3"> <i class="bi bi-check-circle text-success me-2"></i> Search and filter available jobs </div>
                    <div class="mb-3"> <i class="bi bi-check-circle text-success me-2"></i> Save interesting opportunities </div>
                    <div class="mb-3"> <i class="bi bi-check-circle text-success me-2"></i> Submit applications with a resume </div>
                    <div class="mb-4"> <i class="bi bi-check-circle text-success me-2"></i> Track application status </div>
                    <a href="{{ url('/jobs') }}" class="btn btn-outline-success"> Find Jobs <i class="bi bi-arrow-right ms-2"></i> </a> </div>
            </div>
            <div class="col-md-6">
                <div class="card p-4 p-lg-5">
                    <h3 class="h4 fw-bold mb-3"> For Employers </h3>
                    <p class="text-muted"> Reach candidates, publish job opportunities, and organize applications through a dedicated employer dashboard. </p>
                    <div class="mb-3"> <i class="bi bi-check-circle text-success me-2"></i> Create and manage job postings </div>
                    <div class="mb-3"> <i class="bi bi-check-circle text-success me-2"></i> Review candidate information </div>
                    <div class="mb-3"> <i class="bi bi-check-circle text-success me-2"></i> Access submitted resumes </div>
                    <div class="mb-4"> <i class="bi bi-check-circle text-success me-2"></i> Update application status </div>
                    <a href="{{ url('/contact') }}" class="btn btn-outline-success"> Get in Touch <i class="bi bi-arrow-right ms-2"></i> </a> </div>
            </div>
        </div>
    </div>
</section>
@include('includes.cta')
@endsection 