@extends('admin.includes.base')

@section('content')
<main class="container-fluid px-3 px-lg-4 py-4 flex-grow-1">
  <!-- Page Heading -->
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
      <h4 class="fw-bold mb-1">My Profile</h4>
      <p class="text-muted mb-0"> Manage your personal information and account security. </p>
    </div>
  </div>
  @include('common.notify')
  <div class="row g-4">
    <!-- Left Column -->
    <div class="col-lg-4">
      <!-- Profile Overview -->
      <div class="card border-0 shadow-sm mb-4">
        <div class="card-body text-center p-4"> @if($admin->picture) <img src="{{ asset('storage/' . $admin->picture) }}"
                             alt="Profile Picture"
                             class="rounded-circle border mb-3"
                             style="width:120px;height:120px;object-fit:cover;"> @else
          <div class="rounded-circle bg-primary bg-opacity-10 d-flex align-items-center justify-content-center mx-auto mb-3"
                             style="width:120px;height:120px;"> <i class="bi bi-person-fill text-primary"
                               style="font-size:60px;"></i> </div>
          @endif
          <h5 class="fw-bold mb-1">{{ $admin->name }}</h5>
          <p class="text-muted mb-2">{{ $admin->email }}</p>
          <span class="badge bg-primary"> {{ ucfirst($admin->utype ?? 'Admin') }} </span> </div>
      </div>
      <!-- Account Information -->
      <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
          <h5 class="fw-bold mb-0"> <i class="bi bi-info-circle me-2 text-primary"></i> Account Information </h5>
        </div>
        <div class="card-body p-4">
          <div class="mb-3"> <small class="text-muted d-block mb-1"> Administrator ID </small> <span class="fw-semibold">#{{ $admin->id }}</span> </div>
          <div class="mb-3"> <small class="text-muted d-block mb-1"> Account Type </small> <span class="fw-semibold"> {{ ucfirst($admin->utype ?? 'Admin') }} </span> </div>
          <div class="mb-3"> <small class="text-muted d-block mb-1"> Phone Number </small> <span class="fw-semibold"> {{ $admin->phone ?: 'Not Provided' }} </span> </div>
          <div> <small class="text-muted d-block mb-1"> Member Since </small> <span class="fw-semibold"> {{ $admin->created_at
            ? \Carbon\Carbon::parse($admin->created_at)->format('d M Y')
            : '-' }} </span> </div>
        </div>
      </div>
    </div>
    <!-- Right Column -->
    <div class="col-lg-8">
      <!-- Edit Profile -->
      <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
          <h5 class="fw-bold mb-0"> <i class="bi bi-person-gear me-2 text-primary"></i> Edit Profile </h5>
        </div>
        <div class="card-body p-4">
          <form action="{{ route('admin.profile.update') }}"
                          method="POST"
                          enctype="multipart/form-data">
            @csrf
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label fw-semibold"> Full Name </label>
                <input type="text"
                                       name="name"
                                       class="form-control"
                                       value="{{ old('name', $admin->name) }}"
                                       required>
              </div>
              <div class="col-md-6">
                <label class="form-label fw-semibold"> Email Address </label>
                <input type="email"
                                       name="email"
                                       class="form-control"
                                       value="{{ old('email', $admin->email) }}"
                                       required>
              </div>
              <div class="col-md-6">
                <label class="form-label fw-semibold"> Phone Number </label>
                <input type="tel"
                                       name="phone"
                                       class="form-control"
                                       value="{{ old('phone', $admin->phone) }}"
                                       placeholder="Enter phone number">
              </div>
              <div class="col-md-6">
                <label class="form-label fw-semibold"> Account Type </label>
                <input type="text"
                                       class="form-control bg-light"
                                       value="{{ ucfirst($admin->utype ?? 'Admin') }}"
                                       readonly>
              </div>
              <div class="col-12">
                <label class="form-label fw-semibold"> Profile Picture </label>
                <input type="file"
                                       name="picture"
                                       class="form-control"
                                       accept=".jpg,.jpeg,.png,.webp">
                <small class="text-muted"> Accepted formats: JPG, PNG, WebP. Maximum 2 MB. </small> </div>
            </div>
            <div class="mt-4">
              <button type="submit" class="btn btn-primary"> <i class="bi bi-check-circle me-2"></i> Save Profile </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</main>
@endsection 