@extends('includes.base_user')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/user_style.css') }}">
@endpush

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
  <div>
    <h4 class="fw-bold mb-1">Change Password</h4>
    <p class="text-muted mb-0">Update your password to keep your account secure.</p>
  </div>
</div>
@include('common.notify')
@php
    $guard = Auth::guard('employer')->check() ? 'employer' : 'web';
@endphp
<form action="{{ route(Auth::guard($guard)->user()->role === 'employer' ? 'employer.password.update' : 'user.password.update') }}" method="POST" enctype="multipart/form-data">
  @csrf
  <div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3">
      <h5 class="fw-bold mb-0"> <i class="bi bi-person-circle me-2 text-primary"></i> Password Settings </h5>
    </div>
    <div class="card-body p-4">
      <div class="row g-1">
        <div class="col-md-6">
          <label for="old_password" class="form-label">Enter Old Password<span class="text-danger">*</span> </label>
          <input type="password" name="old_password" id="old_password" class="form-control @error('old_password') is-invalid @enderror" value="" required>
          @error('old_password')
          <div class="invalid-feedback">{{ $message }}</div>
          @enderror </div>
        <div class="w-100"></div>
        <div class="col-md-6">
          <label for="new_password" class="form-label">Enter New Password<span class="text-danger">*</span> </label>
          <input type="password" name="new_password" id="new_password" class="form-control @error('new_password') is-invalid @enderror" value="" required>
          @error('email')
          <div class="invalid-feedback">{{ $message }}</div>
          @enderror </div>
        <div class="w-100"></div>
        <div class="col-md-6">
          <label for="new_password_confirmation" class="form-label">Confirm New Password<span class="text-danger">*</span> </label>
          <input type="password" name="new_password_confirmation" id="new_password_confirmation" class="form-control @error('new_password_confirmation') is-invalid @enderror" value="" required>
          @error('phone')
          <div class="invalid-feedback">{{ $message }}</div>
          @enderror </div>
      </div>
    </div>
  </div>
  <!-- Common Submit Button -->
  <div class="d-flex justify-content-start mt-4 mb-4">
    <button type="submit" class="btn btn-primary px-4"> <i class="bi bi-check-circle me-2"></i> Update Password </button>
  </div>
</form>
@endsection 