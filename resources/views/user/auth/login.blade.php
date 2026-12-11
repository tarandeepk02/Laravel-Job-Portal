@extends('includes.base')

@section('content')
    <div class="container min-vh-100 d-flexx align-items-centerr justify-content-centerr py-5">
        <div class="row g-0">
            <div class="col-md-6 offset-lg-3">
                <div class="card border-secondary overflow-hidden w-100">
                    <div class="card-header">
                        <div class="text-center">
                            <div class="d-inline-flex align-items-center gap-2 px-3 py-2 rounded"> <img
                                    src="{{ asset('assets/images/favicon.png') }}" alt="Logo" width="20">
                                <h5 class="fw-bold mb-0">Job Portal</h5>
                            </div>
                        </div>
                    </div>
                    <div class="card-body p-3 p-lg-3">
                        <div class="text-center mb-2">
                            <h4 class="fw-bold">Login to Your Account</h4>
                            <p class="text-muted">Sign in to your account and continue your journey.</p>
                        </div>
                        @include('common.notify')
                        <form action="{{ url('user/login') }}" method="POST">
                            {{ csrf_field() }}
                            <div class="mb-4">
                                <label class="form-label fw-semibold mb-3"> Choose Your Account Type<span
                                        class="text-danger">*</span></label>
                                <div class="row g-3">
                                    <!-- Job Seeker -->
                                    <div class="col-6">
                                        <input type="radio" class="btn-check" name="role" id="jobseeker"
                                            value="jobseeker" autocomplete="off"
                                            {{ old('role', 'jobseeker') == 'jobseeker' ? 'checked' : '' }} required>
                                        <label for="jobseeker" class="account-card">
                                            <i class="bi bi-check-circle-fill selected-check"></i>
                                            <div class="account-icon"> <i class="bi bi-person-workspace"></i> </div>
                                            <div class="account-content">
                                                <h6 class="fw-bold mb-1">Job Seeker</h6>
                                                <small class="text-muted">Find your dream job</small>
                                            </div>
                                        </label>
                                    </div>
                                    <!-- Employer -->
                                    <div class="col-6">
                                        <input type="radio" class="btn-check" name="role" id="employer"
                                            value="employer" autocomplete="off"
                                            {{ old('role') == 'employer' ? 'checked' : '' }}>
                                        <label for="employer" class="account-card">
                                            <i class="bi bi-check-circle-fill selected-check"></i>
                                            <div class="account-icon"> <i class="bi bi-building"></i> </div>
                                            <div class="account-content">
                                                <h6 class="fw-bold mb-1">Employer</h6>
                                                <small class="text-muted">Hire the right talent</small>
                                            </div>
                                        </label>
                                    </div>
                                </div>
                                @error('role')
                                    <div class="text-danger small mt-2"> {{ $message }} </div>
                                @enderror
                            </div>
                            <!-- Email -->
                            <div class="mb-3">
                                <label for="email" class="form-label"> Email Address<span class="text-danger">*</span>
                                </label>
                                <div class="input-group"> <span class="input-group-text"> <i class="bi bi-envelope"></i>
                                    </span>
                                    <input type="email" id="email" name="email"
                                        class="form-control @error('email') is-invalid @enderror"
                                        value="{{ old('email') }}" placeholder="Enter email" autocomplete="username"
                                        autofocus>
                                    @error('email')
                                        <div class="invalid-feedback"> {{ $message }} </div>
                                    @enderror
                                </div>
                            </div>
                            <!-- Password -->
                            <div class="mb-3">
                                <label for="password" class="form-label"> Password<span class="text-danger">*</span>
                                </label>
                                <div class="input-group"> <span class="input-group-text"> <i class="bi bi-lock"></i> </span>
                                    <input type="password" id="password" name="password"
                                        class="form-control @error('password') is-invalid @enderror"
                                        placeholder="Enter password" autocomplete="current-password">
                                    @error('password')
                                        <div class="invalid-feedback"> {{ $message }} </div>
                                    @enderror
                                </div>
                            </div>
                            <!-- Remember Me -->
                            <div class="form-check mb-4">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember"
                                    value="1" {{ old('remember') ? 'checked' : '' }}>
                                <label class="form-check-label" for="remember"> Remember Me </label>
                            </div>
                            <!-- Login Button -->
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary btn-lg"> <i
                                        class="bi bi-box-arrow-in-right me-2"></i> Login </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
