<!-- FOOTER -->
<footer class="pt-5 pb-3">
  <div class="container">
    <div class="row g-4">
      <!-- About Job Portal -->
      <div class="col-lg-5 col-md-6">
        <h4 class="fw-bold text-white"> <i class="bi bi-briefcase-fill text-success me-1"></i> JobPortal </h4>
        <p class="mt-3"> JobPortal is a platform designed to connect talented job seekers with employers. We make it easier to explore career opportunities, discover suitable positions, and connect with organizations looking for skilled professionals. Our platform simplifies the hiring process by allowing candidates to explore job opportunities, apply for suitable positions, and take the next step in their careers. </p>
      </div>
      <!-- Quick Links -->
      <div class="col-6 col-lg-2">
        <h6 class="text-white fw-bold mb-3">Quick Links</h6>
        <ul class="list-unstyled">
          <li class="mb-2"> <a href="{{ url('/') }}"><i class="bi bi-chevron-right"></i> Home</a> </li>
          <li class="mb-2"> <a href="{{ url('/jobs') }}"><i class="bi bi-chevron-right"></i> Find Jobs</a> </li>
          <li class="mb-2"> <a href="{{ url('/') }}#categories"><i class="bi bi-chevron-right"></i> Job Categories</a> </li>
          <li class="mb-2"> <a href="{{ url('/') }}#employers"><i class="bi bi-chevron-right"></i> Employers</a> </li>
          <!--<li class="mb-2"> <a href="{{ url('/admin/register') }}">Create Account</a> </li>-->
        </ul>
      </div>
      <!-- Legal -->
      <div class="col-6 col-lg-2">
        <h6 class="text-white fw-bold mb-3">Information</h6>
        <ul class="list-unstyled">
          <li class="mb-2"> <a href="{{ url('/about') }}"><i class="bi bi-chevron-right"></i> About Us</a> </li>
          <li class="mb-2"> <a href="{{ url('/contact') }}"><i class="bi bi-chevron-right"></i> Contact Us</a> </li>
          <li class="mb-2"> <a href="{{ url('/terms-conditions') }}"><i class="bi bi-chevron-right"></i> Terms & Conditions </a> </li>
          <li class="mb-2"> <a href="{{ url('/privacy-policy') }}"><i class="bi bi-chevron-right"></i> Privacy Policy </a> </li>
        </ul>
      </div>
      <!-- Get in Touch -->
      <div class="col-lg-3 col-md-6">
        <h6 class="text-white fw-bold mb-3">Get in Touch</h6>
        <ul class="list-unstyled">
          <li class="mb-3 d-flex align-items-start"> <i class="bi bi-geo-alt-fill text-success me-2"></i> <span>{{ $setting->address }}</span> </li>
          <li class="mb-3 d-flex align-items-start"> <i class="bi bi-envelope-fill text-success me-2"></i> <a href="mailto:{{ $setting->email }}"> {{ $setting->email }} </a> </li>
          <li class="mb-3 d-flex align-items-start"> <i class="bi bi-telephone-fill text-success me-2"></i> <a href="tel:{{ $setting->contact_no }}"> {{ $setting->contact_no }} </a> </li>
        </ul>
      </div>
    </div>
    <!-- Copyright -->
    <hr class="border-secondary mt-4">
    <div class="text-center small"> Copyright &copy; {{ date('Y') }} JobPortal. All rights reserved. </div>
  </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body></html>