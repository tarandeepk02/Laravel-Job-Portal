@include('includes.header')
@stack('styles')
<div class="dashboard-page py-5">
  <div class="container"> 
    <div class="row g-4">
	  @include('includes.sidebar')
      <!-- Main Content -->
      <div class="col-lg-9">
        @yield('content')
      </div>
    </div>
  </div>
</div>
@stack('modals')
@include('includes.footer')
@stack('scripts')