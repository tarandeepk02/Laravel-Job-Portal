@extends('admin.includes.base')

@section('content')
<main class="container-fluid px-3 px-lg-4 py-4 flex-grow-1">
  <!-- Page Heading -->
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
      <h4 class="fw-bold mb-1">Inquiry Details</h4>
      <p class="text-muted mb-0"> View contact inquiry information and message. </p>
    </div>
    <a href="{{ route('admin.inquiry.index') }}"
           class="btn btn-outline-secondary"> <i class="bi bi-arrow-left me-1"></i> Back to Inquiries </a> </div>
  @include('common.notify')
  <div class="row g-4">
    <!-- Inquiry Details -->
    <div class="col-lg-8">
      <div class="card border-0 shadow-sm h-100">
        <div class="card-header bg-white py-3">
          <h5 class="fw-bold mb-0"> <i class="bi bi-envelope-open me-2 text-primary"></i> {{ $inquiry->subject ?: 'Contact Inquiry' }} </h5>
        </div>
        <div class="card-body p-4">
          <div class="row g-4 mb-4">
            <div class="col-md-6">
              <label class="text-muted small mb-1"> Full Name </label>
              <p class="fw-semibold mb-0"> {{ $inquiry->name ?: '-' }} </p>
            </div>
            <div class="col-md-6">
              <label class="text-muted small mb-1"> Email Address </label>
              <p class="mb-0"> <a href="mailto:{{ $inquiry->email }}"
                                   class="text-decoration-none"> {{ $inquiry->email }} </a> </p>
            </div>
            <div class="col-md-6">
              <label class="text-muted small mb-1"> Phone Number </label>
              <p class="mb-0"> @if($inquiry->phone) <a href="tel:{{ $inquiry->phone }}"
                                       class="text-decoration-none"> {{ $inquiry->phone }} </a> @else
                -
                @endif </p>
            </div>
            <div class="col-md-6">
              <label class="text-muted small mb-1"> Received On </label>
              <p class="mb-0"> {{ $inquiry->created_at
                ? \Carbon\Carbon::parse($inquiry->created_at)->format('d M Y, h:i A')
                : '-' }} </p>
            </div>
          </div>
          <hr class="my-4">
          <!-- Subject -->
          <div class="mb-4">
            <label class="text-muted small mb-2"> Subject </label>
            <h5 class="fw-semibold mb-0"> {{ $inquiry->subject ?: '-' }} </h5>
          </div>
          <!-- Message -->
          <div class="mb-4">
            <label class="text-muted small mb-2"> Message </label>
            <div class="bg-light border rounded p-4"
                             style="white-space: pre-wrap; overflow-wrap: anywhere;">{{ $inquiry->message }}</div>
          </div>
          <!-- Action Buttons -->
          <div class="d-flex flex-wrap gap-2"> <a href="mailto:{{ $inquiry->email }}?subject={{ rawurlencode('Re: ' . ($inquiry->subject ?? 'Your Inquiry')) }}"
                           class="btn btn-primary"> <i class="bi bi-reply me-2"></i> Reply via Email </a> <a href="{{ route('admin.inquiry.index') }}"
                           class="btn btn-outline-secondary"> <i class="bi bi-arrow-left me-2"></i> Back </a> </div>
        </div>
      </div>
    </div>
    <!-- Inquiry Summary -->
    <div class="col-lg-4">
      <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
          <h5 class="fw-bold mb-0"> <i class="bi bi-info-circle me-2 text-primary"></i> Inquiry Information </h5>
        </div>
        <div class="card-body p-4">
          <div class="mb-3"> <small class="text-muted d-block mb-1"> Inquiry ID </small> <span class="fw-semibold"> #{{ $inquiry->id }} </span> </div>
          <div class="mb-3"> <small class="text-muted d-block mb-1"> Submitted By </small> <span class="fw-semibold"> {{ $inquiry->name ?: '-' }} </span> </div>
          <div> <small class="text-muted d-block mb-1"> Date Submitted </small> <span class="fw-semibold"> {{ $inquiry->created_at
            ? \Carbon\Carbon::parse($inquiry->created_at)->format('d M Y')
            : '-' }} </span> </div>
        </div>
      </div>
      <!-- Delete Inquiry -->
      <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
          <h5 class="fw-bold mb-0 text-danger"> <i class="bi bi-exclamation-triangle me-2"></i> Delete Inquiry </h5>
        </div>
        <div class="card-body p-4">
          <p class="text-muted small"> Deleting this inquiry will permanently remove
            the message from your database. </p>
          <form action="{{ route('admin.inquiry.destroy', $inquiry->id) }}"
                          method="POST"
                          onsubmit="return confirm('Are you sure you want to permanently delete this inquiry?')">
            @csrf
            @method('DELETE')
            <button type="submit"
                                class="btn btn-outline-danger w-100"> <i class="bi bi-trash me-2"></i> Delete Inquiry </button>
          </form>
        </div>
      </div>
    </div>
  </div>
</main>
@endsection 