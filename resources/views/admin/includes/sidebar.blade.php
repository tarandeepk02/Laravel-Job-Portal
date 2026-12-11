<!-- ========== RESPONSIVE SIDEBAR ========== -->
<aside class="offcanvas-lg offcanvas-start bg-primary text-white sidebar" tabindex="-1" id="adminSidebar" aria-labelledby="adminSidebarLabel">
  <!-- Logo / Brand -->
  <div class="d-flex align-items-center justify-content-between border-bottom border-secondary p-3"> <a href="{{ url('/admin/dashboard') }}" class="d-flex align-items-center gap-2 text-white text-decoration-none"> <img src="{{ asset('assets/images/favicon.png') }}" alt="Job Portal Logo" width="45" height="45" class="rounded bg-white p-1"  style="object-fit: contain;">
    <div>
      <h5 class="fw-bold mb-0">Job Portal</h5>
      <small class="text-white-50"> Administration Panel </small> </div>
    </a>
    <!-- Close button only on mobile -->
    <button type="button" class="btn-close btn-close-white d-lg-none" data-bs-dismiss="offcanvas" data-bs-target="#adminSidebar" aria-label="Close"> </button>
  </div>
  <!-- Sidebar Body -->
  <div class="offcanvas-body d-flex flex-column p-0">
    <ul class="nav nav-pills flex-column p-3 gap-1 mb-0">
      <!-- MAIN -->
      <li class="nav-item"> <a href="{{ url('/admin/dashboard') }}" class="nav-link text-white rounded {{ request()->is('admin/dashboard') ? 'bg-secondary' : '' }}"> <i class="bi bi-speedometer2 me-2"></i> Dashboard </a> </li>
      <!-- JOB MANAGEMENT -->
      <li class="nav-item mt-3"> <small class="text-white-50 text-uppercase px-3 d-block mb-2"> Job Management </small> </li>
      <li class="nav-item"> <a href="{{ route('admin.job.index') }}" class="nav-link text-white rounded"> <i class="bi bi-briefcase me-2"></i> All Jobs </a> </li>
      <li class="nav-item"> <a href="{{ route('admin.job.create') }}" class="nav-link text-white rounded"> <i class="bi bi-plus-circle me-2"></i> Post New Job </a> </li>
      <li class="nav-item"> <a href="{{ route('admin.category.index') }}" class="nav-link text-white rounded"> <i class="bi bi-grid me-2"></i> Job Categories </a> </li>
      <li class="nav-item"> <a href="{{ route('admin.job.application') }}" class="nav-link text-white rounded"> <i class="bi bi-file-earmark-person me-2"></i> Job Applications </a> </li>
      <!-- USER MANAGEMENT -->
      <li class="nav-item mt-3"> <small class="text-white-50 text-uppercase px-3 d-block mb-2"> User Management </small> </li>
      <li class="nav-item"> <a href="{{ route('admin.user.index',['role'=>'employer']) }}" class="nav-link text-white rounded"> <i class="bi bi-building me-2"></i> Employers </a> </li>
      <li class="nav-item"> <a href="{{ route('admin.user.index',['role'=>'jobseeker']) }}" class="nav-link text-white rounded"> <i class="bi bi-people me-2"></i> Job Seekers </a> </li>
      <!--<li class="nav-item"> <a href="#" class="nav-link text-white rounded"> <i class="bi bi-person-gear me-2"></i> Administrators </a> </li>-->
      <!-- SYSTEM -->
      <li class="nav-item mt-3"> <small class="text-white-50 text-uppercase px-3 d-block mb-2"> System </small> </li>
      <!--<li class="nav-item"> <a href="#" class="nav-link text-white rounded"> <i class="bi bi-bar-chart me-2"></i> Reports </a> </li>-->
      <li class="nav-item"> <a href="{{ route('admin.setting.index') }}" class="nav-link text-white rounded"> <i class="bi bi-gear me-2"></i> Settings </a> </li>
	  
	  <li class="nav-item"> <a href="{{ route('admin.inquiry.index') }}" class="nav-link text-white rounded"> <i class="bi bi-telephone me-2"></i> Inquiries </a> </li>
    </ul>
    <!-- Logout -->
    <div class="mt-auto p-3 border-top border-secondary">
      <button type="submit" class="btn btn-outline-light w-100" onclick="event.preventDefault();
                                                 document.getElementById('logout-form').submit();"> <i class="bi bi-box-arrow-right me-2"></i> Logout </button>
    </div>
  </div>
</aside>
