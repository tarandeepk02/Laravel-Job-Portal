@extends('includes.base_user')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/user_style.css') }}">
@endpush

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
  <div>
    <h4 class="fw-bold mb-1">My Profile</h4>
    <p class="text-muted mb-0">Manage your personal information.</p>
  </div>
</div>
@include('common.notify')
@php
    $guard = Auth::guard('employer')->check() ? 'employer' : 'web';
@endphp
<form action="{{ route(Auth::guard($guard)->user()->role === 'employer' ? 'employer.profile.update' : 'user.profile.update') }}" method="POST" enctype="multipart/form-data">
  @csrf
  <!-- Personal Information -->
  <div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3">
      <h5 class="fw-bold mb-0"> <i class="bi bi-person-circle me-2 text-primary"></i> Personal Information </h5>
    </div>
    <div class="card-body p-4">
      <div class="row g-3">
        <div class="col-md-12">
          <label for="name" class="form-label"> Full Name <span class="text-danger">*</span> </label>
          <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', auth($guard)->user()->name) }}" required>
          @error('name')
          <div class="invalid-feedback">{{ $message }}</div>
          @enderror </div>
        <div class="col-md-6">
          <label for="email" class="form-label"> Email Address <span class="text-danger">*</span> </label>
          <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', auth($guard)->user()->email) }}" required>
          @error('email')
          <div class="invalid-feedback">{{ $message }}</div>
          @enderror </div>
        <div class="col-md-6">
          <label for="phone" class="form-label"> Phone Number <span class="text-danger">*</span> </label>
          <input type="tel" name="phone" id="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone', auth($guard)->user()->phone) }}" required>
          @error('phone')
          <div class="invalid-feedback">{{ $message }}</div>
          @enderror </div>
      </div>
    </div>
  </div>
  <!-- Company Information: Employer Only -->
  @if(auth($guard)->user()->role === 'employer')
  <div class="card border-0 shadow-sm mt-4">
    <div class="card-header bg-white py-3">
      <h5 class="fw-bold mb-0"> <i class="bi bi-building me-2 text-primary"></i> Company Information </h5>
    </div>
    <div class="card-body p-4">
      <div class="row g-3">
        <div class="col-md-12">
          <label for="company_name" class="form-label"> Company Name <span class="text-danger">*</span> </label>
          <input type="text" name="company_name" id="company_name" class="form-control @error('company_name') is-invalid @enderror" value="{{ old('company_name', auth($guard)->user()->company_name ?? '') }}" required>
          @error('company_name')
          <div class="invalid-feedback">{{ $message }}</div>
          @enderror </div>
        <div class="col-md-6">
          <label for="company_email" class="form-label"> Company Email <span class="text-danger">*</span> </label>
          <input type="email" name="company_email" id="company_email" class="form-control @error('company_email') is-invalid @enderror" value="{{ old('company_email', auth($guard)->user()->company_email ?? '') }}" required>
          @error('company_email')
          <div class="invalid-feedback">{{ $message }}</div>
          @enderror </div>
        <div class="col-md-6">
          <label for="company_phone" class="form-label"> Company Phone <span class="text-danger">*</span> </label>
          <input type="tel" name="company_phone" id="company_phone" class="form-control @error('company_phone') is-invalid @enderror" value="{{ old('company_phone', auth($guard)->user()->company_phone ?? '') }}" required>
          @error('company_phone')
          <div class="invalid-feedback">{{ $message }}</div>
          @enderror </div>
        <div class="col-md-12">
          <label for="company_address" class="form-label"> Company Address <span class="text-danger">*</span> </label>
          <textarea name="company_address" id="company_address" rows="3" class="form-control @error('company_address') is-invalid @enderror" required>{{ old('company_address', auth($guard)->user()->company_address ?? '') }}</textarea>
          @error('company_address')
          <div class="invalid-feedback">{{ $message }}</div>
          @enderror </div>
        <div class="col-md-12">
          <label for="company_logo" class="form-label"> Company Logo </label>
          @if(!empty(auth($guard)->user()?->company_logo))
          <div class="mb-3"> <img src="{{ asset('storage/' . auth($guard)->user()->company_logo) }}" alt="Company Logo" class="img-thumbnail" style="max-width:120px; max-height:120px; object-fit:contain;"> </div>
          @endif
          <input type="file" name="company_logo" id="company_logo" accept="image/png,image/jpeg,image/webp" class="form-control @error('company_logo') is-invalid @enderror">
          @error('company_logo')
          <div class="invalid-feedback">{{ $message }}</div>
          @enderror <small class="text-muted"> Accepted formats: JPG, PNG, WEBP. Maximum size: 2MB. </small> </div>
      </div>
    </div>
  </div>
  @endif
  <!-- Common Submit Button -->
  <div class="d-flex justify-content-end mt-4 mb-4">
    <button type="submit" class="btn btn-primary px-4"> <i class="bi bi-check-circle me-2"></i> Update Profile </button>
  </div>
</form>
@endsection 