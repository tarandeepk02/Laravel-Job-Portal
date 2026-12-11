@extends('admin.includes.base')

@section('content')
<main class="container-fluid px-3 px-lg-4 py-4 flex-grow-1">
  <!-- Page Heading -->
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
      <h4 class="fw-bold mb-1">Update Password</h4>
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
    </div>
    <!-- Right Column -->
    <div class="col-lg-8">
      <!-- Change Password -->
      <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
          <h5 class="fw-bold mb-0"> <i class="bi bi-shield-lock me-2 text-primary"></i> Change Password </h5>
        </div>
        <div class="card-body p-4">
          <form action="{{ route('admin.password.update') }}" method="POST">
            @csrf
            <div class="row g-3">
              <div class="col-12">
                <label class="form-label fw-semibold"> Current Password </label>
                <input type="password"
                                       name="current_password"
                                       class="form-control"
                                       autocomplete="current-password"
                                       required>
              </div>
              <div class="col-md-6">
                <label class="form-label fw-semibold"> New Password </label>
                <input type="password"
                                       name="password"
                                       class="form-control"
                                       autocomplete="new-password"
                                       required>
              </div>
              <div class="col-md-6">
                <label class="form-label fw-semibold"> Confirm New Password </label>
                <input type="password"
                                       name="password_confirmation"
                                       class="form-control"
                                       autocomplete="new-password"
                                       required>
              </div>
            </div>
            <div class="mt-4">
              <button type="submit" class="btn btn-primary"> <i class="bi bi-lock me-2"></i> Update Password </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</main>
@endsection 