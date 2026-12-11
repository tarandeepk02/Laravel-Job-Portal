<!-- ================= MAIN WRAPPER ================= -->

<div class="main-wrapper min-vh-100 d-flex flex-column">
<!-- HEADER -->
<header class="navbar navbar-expand bg-white border-bottom shadow-sm sticky-top">
  <div class="container-fluid px-3 px-lg-4">
    <button class="btn btn-primary d-lg-none me-3" type="button" data-bs-toggle="offcanvas" data-bs-target="#adminSidebar" aria-controls="adminSidebar" aria-label="Open sidebar"> <i class="bi bi-list"></i> </button>
    <h5 class="fw-bold mb-0">Admin Dashboard</h5>
	
	
<div class="ms-auto d-flex align-items-center gap-2">

    <!-- Visit Website Button -->
    <a href="{{ url('/') }}"
       target="_blank"
       rel="noopener noreferrer"
       class="btn btn-outline-primary text-nowrap">
        <i class="bi bi-globe me-1"></i>
        <span class="d-none d-sm-inline">Visit Website</span>
    </a>

    <!-- Admin Profile Dropdown -->
    <div class="dropdown">

        <button class="btn btn-light dropdown-toggle text-nowrap"
                type="button"
                data-bs-toggle="dropdown"
                aria-expanded="false">
            <i class="bi bi-person-circle me-1"></i>
            <span class="d-none d-sm-inline">
                {{ Auth::guard('admin')->user()->name ?? 'Admin' }}
            </span>
        </button>

        <ul class="dropdown-menu dropdown-menu-end">

            <li>
                <span class="dropdown-item-text text-muted">
                    {{ Auth::guard('admin')->user()->utype ?? 'Admin' }}
                </span>
            </li>

            <li>
                <a href="{{ route('admin.profile') }}" class="dropdown-item">
                    <i class="bi bi-person me-2"></i>
                    My Profile
                </a>
            </li>

            <li>
                <a href="{{ route('admin.password') }}" class="dropdown-item">
                    <i class="bi bi-key me-2"></i>
                    Change Password
                </a>
            </li>

            <li><hr class="dropdown-divider"></li>
 <li>

<a class="dropdown-item" href="{{ url('/admin/logout') }}"
                                        onclick="event.preventDefault();
                                                 document.getElementById('logout-form').submit();"> <i class="bi bi-box-arrow-right me-2"></i> Logout </a>
            <form id="logout-form" action="{{ url('/admin/logout') }}" method="POST" style="display: none;">
              {{ csrf_field() }}
            </form>
			</li>


           <!-- <li>
                <form method="POST" action="{{ url('/admin/logout') }}">
                    @csrf
                    <button type="submit" class="dropdown-item text-danger">
                        <i class="bi bi-box-arrow-right me-2"></i>
                        Logout
                    </button>
                </form>
            </li>-->

        </ul>
    </div>

</div>

  </div>
</header>
