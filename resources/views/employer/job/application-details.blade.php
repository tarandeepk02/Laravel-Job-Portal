@extends('includes.base_user')
@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/user_style.css') }}">
@endpush
@section('content')
<div class="container py-4">
  <div class="mb-4">
    <h3 class="fw-bold mb-1">Application Details</h3>
    <p class="text-muted mb-0"> Review candidate information and manage their application. </p>
  </div>
  @include('common.notify')
  <div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white py-3">
      <h5 class="fw-bold mb-0"> <i class="bi bi-person-circle me-2 text-primary"></i> Applicant Information </h5>
    </div>
    <div class="card-body p-4">
      <div class="row g-4">
        <div class="col-md-6">
          <label class="text-muted small">Full Name</label>
          <div class="fw-semibold">{{ $application->name }}</div>
        </div>
        <div class="col-md-6">
          <label class="text-muted small">Email Address</label>
          <div>{{ $application->email }}</div>
        </div>
        <div class="col-md-6">
          <label class="text-muted small">Phone Number</label>
          <div>{{ $application->phone ?: 'N/A' }}</div>
        </div>
        <div class="col-md-6">
          <label class="text-muted small">Applied For</label>
          <div class="fw-semibold"> {{ $application->job?->title ?? 'Job Unavailable' }} </div>
        </div>
        <div class="col-md-6">
          <label class="text-muted small">Application Date</label>
          <div>{{ $application->created_at->format('d M Y') }}</div>
        </div>
        <div class="col-md-6">
          <label class="text-muted small d-block">Resume</label>
          @if($application->resume) <a href="{{ route('employer.application.resume', $application->id) }}"
                           class="btn btn-sm btn-outline-primary"> <i class="bi bi-download me-1"></i> Download Resume </a> @else <span class="text-muted">Not provided</span> @endif </div>
        <div class="col-12">
          <label class="text-muted small">Cover Letter</label>
          <div class="bg-light rounded p-3 mt-2"
                         style="white-space: pre-line;">{{ $application->cover_letter ?: 'No cover letter provided.' }}</div>
        </div>
      </div>
    </div>
  </div>
  <div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3">
      <h5 class="fw-bold mb-0"> <i class="bi bi-check2-circle me-2 text-primary"></i> Application Status </h5>
    </div>
    <div class="card-body p-4">
      <form action="{{ route('employer.application.status', $application->id) }}"
                  method="POST">
        @csrf
        @method('PATCH')
        <div class="row g-3">
          <div class="col-md-6">
            <label for="status" class="form-label"> Update Status </label>
            <select name="status"
                                id="status"
                                class="form-select @error('status') is-invalid @enderror"
                                required>
              
              

                            @foreach(['Pending', 'Reviewed', 'Shortlisted', 'Interview', 'Accepted', 'Rejected'] as $status)
                                
              
              <option value="{{ $status }}"
                                    {{ old('status', $application->status) === $status ? 'selected' : '' }}>
              {{ $status }} </option>
              
              
                            @endforeach

                        
            
            </select>
            @error('status')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror </div>
          <div class="col-12">
            <button type="submit" class="btn btn-primary px-4"> <i class="bi bi-check-circle me-2"></i> Update Status </button>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection 