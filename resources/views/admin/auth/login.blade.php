 @extends('admin.includes.loginbase')

@section('content')
<div class="container min-vh-100 py-5">
<div class="row g-0">
<div class="col-lg-6 offset-3">
  <div class="card border-0 shadow-lg overflow-hidden">
    
      <!-- Login Section -->
      
        <div class="card-body p-4 p-lg-5">
          <div class="text-center mb-4"> <img
                            src="{{ asset('assets/images/favicon.png') }}"
                            alt="Logo"
                            width="80"
                            class="mb-4"
                        >
            <h3 class="fw-bold">Job Portal</h3>
            <p class="text-muted"> Sign in to your account </p>
          </div>
          <form action="{{ url('/admin/login') }}" method="POST">
            @csrf
            <!-- Email -->
            <div class="mb-3">
              <label for="email" class="form-label"> Email Address </label>
              <div class="input-group"> <span class="input-group-text"> <i class="bi bi-envelope"></i> </span>
                <input
                                    type="email"
                                    id="email"
                                    name="email"
                                    class="form-control @error('email') is-invalid @enderror"
                                    value="{{ old('email') }}"
                                    placeholder="Enter email"
                                    autocomplete="username"
                                    required
                                    autofocus
                                >
                @error('email')
                <div class="invalid-feedback"> {{ $message }} </div>
                @enderror </div>
            </div>
            <!-- Password -->
            <div class="mb-3">
              <label for="password" class="form-label"> Password </label>
              <div class="input-group"> <span class="input-group-text"> <i class="bi bi-lock"></i> </span>
                <input
                                    type="password"
                                    id="password"
                                    name="password"
                                    class="form-control @error('password') is-invalid @enderror"
                                    placeholder="Enter password"
                                    autocomplete="current-password"
                                    required
                                >
                @error('password')
                <div class="invalid-feedback"> {{ $message }} </div>
                @enderror </div>
            </div>
            <!-- Remember Me -->
            <div class="form-check mb-4">
              <input
                                class="form-check-input"
                                type="checkbox"
                                name="remember"
                                id="remember"
                                value="1"
                                {{ old('remember') ? 'checked' : '' }}
                            >
              <label class="form-check-label" for="remember"> Remember Me </label>
            </div>
            <!-- Login Button -->
            <div class="d-grid">
              <button type="submit" class="btn btn-primary btn-lg"> <i class="bi bi-box-arrow-in-right me-2"></i> Login </button>
            </div>
          </form>
          <div class="text-center mt-5"> <small class="text-muted"> Copyright &copy; {{ date('Y') }} Job Portal</small> </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection 