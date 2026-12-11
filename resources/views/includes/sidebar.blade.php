@php
    $guard = Auth::guard('employer')->check() ? 'employer' : 'web';
@endphp
    <!-- Sidebar -->
@if(Auth::guard($guard)->user()->role == 'jobseeker')
<div class="col-lg-3">
    <!-- Quick Actions -->
    <div class="dashboard-card p-4 mb-4">
        <h5 class="fw-bold mb-3"> Quick Actions </h5>
        <div class="d-grid gap-1">
            <ul class="list-unstyled d-grid gap-1 mb-0">
                <li> <a href="{{ url('/user/dashboard') }}" class="quick-action"> <i class="bi bi-speedometer2 fs-5 text-primary"></i> Dashboard </a> </li>
                <!--<li> <a href="{{ url('/jobs') }}" class="quick-action"> <i class="bi bi-search fs-5 text-primary"></i> Browse Jobs </a> </li>-->
                <li> <a href="{{ url('/user/application') }}" class="quick-action"> <i class="bi bi-file-earmark-check fs-5 text-primary"></i> My Applications </a> </li>
                <li> <a href="{{ url('/user/saved-jobs') }}" class="quick-action"> <i class="bi bi-bookmark fs-5 text-primary"></i> Saved Jobs </a> </li>
                <li> <a href="{{ url('/user/profile') }}" class="quick-action"> <i class="bi bi-person-vcard fs-5 text-primary"></i> My Profile </a> </li>
            </ul>
        </div>
    </div>
    <!-- Account Information -->
    <div class="dashboard-card p-4">
        <h5 class="fw-bold mb-3"> Account Information </h5>
        <div class="mb-3"> <small class="text-muted">Full Name</small>
            <div class="fw-semibold"> {{ Auth::guard('web')->user()->name }} </div>
        </div>
        <div class="mb-3"> <small class="text-muted">Email Address</small>
            <div class="fw-semibold text-break"> {{ Auth::guard('web')->user()->email }} </div>
        </div>
        <div> <small class="text-muted">Account Type</small>
            <div> <span class="badge bg-primary"> Job Seeker </span> </div>
        </div>
    </div>
</div>
@elseif(Auth::guard($guard)->user()->role == 'employer')
<div class="col-lg-3">
    <!-- Quick Actions -->
    <div class="dashboard-card p-4 mb-4">
        <h5 class="fw-bold mb-3"> Quick Actions </h5>
        <ul class="list-unstyled d-grid gap-1 mb-0">
            <li> <a href="{{ url('/employer/dashboard') }}" class="quick-action"> <i class="bi bi-speedometer2 fs-5 text-primary"></i> Dashboard </a> </li>
            <li> <a href="{{ url('/employer/profile') }}" class="quick-action"> <i class="bi bi-building fs-5 text-primary"></i> Company Profile </a> </li>
            <li> <a href="{{ url('/employer/job/create') }}" class="quick-action"> <i class="bi bi-plus-circle fs-5 text-primary"></i> Post a Job </a> </li>
            <li> <a href="{{ url('/employer/job') }}" class="quick-action"> <i class="bi bi-briefcase fs-5 text-primary"></i> Manage Jobs </a> </li>
            <li> <a href="{{ url('/employer/application') }}" class="quick-action"> <i class="bi bi-file-earmark-check fs-5 text-primary"></i> Applications </a> </li>
        </ul>
    </div>
    <!-- Account Information -->
    <div class="dashboard-card p-4">
        <h5 class="fw-bold mb-3"> Account Information </h5>
        <div class="mb-3"> <small class="text-muted">Full Name</small>
            <div class="fw-semibold"> {{ Auth::guard($guard)->user()->name }} </div>
        </div>
        <div class="mb-3"> <small class="text-muted">Email Address</small>
            <div class="fw-semibold text-break"> {{ Auth::guard($guard)->user()->email }} </div>
        </div>
        <div> <small class="text-muted">Account Type</small>
            <div> <span class="badge bg-success"> Employer </span> </div>
        </div>
    </div>
</div>
@endif 