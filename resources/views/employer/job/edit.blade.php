@extends('includes.base_user')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/user_style.css') }}">
@endpush

@section('content')
@include('common.notify')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
  <div>
    <h4 class="fw-bold mb-1">Post a New Job</h4>
    <p class="text-muted mb-0">Enter the details of the position you want to fill.</p>
  </div>
  <a href="{{ route('employer.job') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-2"></i>Back to Jobs</a> </div>
@include('partials.job_form', ['isAdmin' => false, 'job' => $job]) 
@endsection 