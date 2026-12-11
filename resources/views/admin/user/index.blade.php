@extends('admin.includes.base')

@section('content')
<div class="container-fluid py-4">
  <!-- Page Header -->
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
      <h4 class="fw-bold mb-1"> {{ $role === 'employer' ? 'Employers' : ($role === 'jobseeker' ? 'Jobseekers' : 'All Users') }} </h4>
      <p class="text-muted mb-0"> Manage registered users of the Job Portal. </p>
    </div>
  </div>
  @include('common.notify')
  <!-- Users Table -->
  <div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3">
      <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
        <h5 class="fw-bold mb-0"> <i class="bi bi-people me-2"></i> {{ $role === 'employer' ? 'All Employers' : ($role === 'jobseeker' ? 'All Jobseekers' : 'All Registered Users') }} </h5>
        <!-- Role Filter -->
        <div class="d-flex flex-wrap gap-2"> <a href="{{ route('admin.user.index') }}"
                       class="btn btn-sm {{ !$role ? 'btn-primary' : 'btn-outline-secondary' }}"> All Users </a> <a href="{{ route('admin.user.index', ['role' => 'employer']) }}"
                       class="btn btn-sm {{ $role === 'employer' ? 'btn-primary' : 'btn-outline-secondary' }}"> Employers </a> <a href="{{ route('admin.user.index', ['role' => 'jobseeker']) }}"
                       class="btn btn-sm {{ $role === 'jobseeker' ? 'btn-primary' : 'btn-outline-secondary' }}"> Jobseekers </a> </div>
      </div>
    </div>
    <div class="card-body p-0">
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0" id="listTable">
          <thead class="table-light">
            <tr>
              <th class="ps-3">#</th>
              <th>User</th>
              <th>Phone</th>
              <th>Role</th>
              <th>Registered On</th>
              <th class="text-end pe-3">Actions</th>
            </tr>
          </thead>
          <tbody>
          
          @foreach($users as $k => $user)
          <tr>
            <td class="ps-3 text-muted"> {{ $k + 1 }} </td>
            <!-- User -->
            <td><div class="d-flex align-items-center gap-3">
                <div class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center"
                                         style="width:45px;height:45px;flex-shrink:0;"> <i class="bi bi-person-fill text-primary fs-4"></i> </div>
                <div>
                  <div class="fw-semibold"> {{ $user->name }} </div>
                  <small class="text-muted"> {{ $user->email }} </small> </div>
              </div></td>
            <!-- Phone -->
            <td class="text-nowrap"> {{ $user->phone ?: '-' }} </td>
            <!-- Role -->
            <td> @if($user->role === 'employer') <span class="badge bg-primary"> <i class="bi bi-briefcase me-1"></i> Employer </span> @elseif($user->role === 'jobseeker') <span class="badge bg-info"> <i class="bi bi-person-badge me-1"></i> Jobseeker </span> @else <span class="badge bg-secondary"> {{ ucfirst($user->role ?? 'User') }} </span> @endif </td>
            <!-- Registration Date -->
            <td class="text-nowrap"> {{ $user->created_at?->format('d M Y') ?? '-' }} </td>
            <!-- Actions -->
            <td class="text-end pe-3"><div class="d-inline-flex gap-1">
                <!-- View -->
                <a href="{{ route('admin.user.show', $user->id) }}"
                                       class="btn btn-sm btn-outline-primary"
                                       title="View User"> <i class="bi bi-eye"></i> </a>
                <!-- Delete -->
                @if(auth()->id() !== $user->id)
                <form method="POST"
                                          action="{{ route('admin.user.destroy', $user->id) }}"
                                          onsubmit="return confirm('Are you sure you want to delete this user?');">
                  @csrf
                  @method('DELETE')
                  <button type="submit"
                                                class="btn btn-sm btn-outline-danger"
                                                title="Delete User"> <i class="bi bi-trash"></i> </button>
                </form>
                @endif </div></td>
          </tr>
          @endforeach
          </tbody>
          
        </table>
      </div>
    </div>
  </div>
</div>
@endsection 