@extends('includes.base')

@section('content')
<section class="breadcrumb-section text-white rounded-0 m-0 py-4">
    <div class="container d-flex justify-content-between align-items-center">
        <h2 class="fw-semibold mb-0">Contact Us</h2>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb border-0 mb-0">
                <li class="breadcrumb-item"> <a href="{{ route('home') }}" class="text-white text-decoration-none">Home</a> </li>
                <li class="breadcrumb-item active text-white" aria-current="page">Contact Us</li>
            </ol>
        </nav>
    </div>
</section>
<section class="contact-page py-5">
    <div class="container"> @include('common.notify')
        <div class="row g-4 align-items-start">
            <!-- Contact Form -->
            <div class="col-lg-8">
                <div class="card border rounded-3 p-3 p-md-5">
                    <h4 class="fw-bold mb-2">Send Us a Message</h4>
                    <p class="text-muted mb-4"> Fill out the form below and we'll get back to you
                        as soon as possible. </p>
                    <form action="{{ route('contact') }}" method="POST">
                        {{ csrf_field() }}
                        <div class="row g-3">
                            <!-- Name -->
                            <div class="col-md-6">
                                <label for="name" class="form-label"> Full Name <span class="text-danger">*</span> </label>
                                <input type="text" name="name" id="name" maxlength="255" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" placeholder="Enter your full name" required>
                                @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror </div>
                            <!-- Email -->
                            <div class="col-md-6">
                                <label for="email" class="form-label"> Email Address <span class="text-danger">*</span> </label>
                                <input type="email" name="email" id="email" maxlength="255" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" placeholder="Enter your email address" required>
                                @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror </div>
                            <!-- Phone -->
                            <div class="col-md-6">
                                <label for="phone" class="form-label"> Phone Number <span class="text-danger">*</span> </label>
                                <input type="tel" name="phone" id="phone" maxlength="20" value="{{ old('phone') }}"  class="form-control @error('phone') is-invalid @enderror" placeholder="Enter your phone number" required>
                                @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror </div>
                            <!-- Subject -->
                            <div class="col-md-6">
                                <label for="subject" class="form-label"> Subject <span class="text-danger">*</span> </label>
                                <input type="text" name="subject" id="subject" maxlength="20" value="{{ old('subject') }}" class="form-control @error('subject') is-invalid @enderror" placeholder="Enter subject" required>
                                @error('subject')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror </div>
                            <!-- Message -->
                            <div class="col-12">
                                <label for="message" class="form-label"> Your Message </label>
                                <textarea name="message" id="message" rows="6" maxlength="500" class="form-control @error('message') is-invalid @enderror" placeholder="Tell us how we can help you...">{{ old('message') }}</textarea>
                                @error('message')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text"> Maximum 500 characters. </div>
                            </div>
                            <!-- Submit -->
                            <div class="col-12 mt-4">
                                <button type="submit" class="btn btn-success px-4 py-2 fw-semibold"> <i class="bi bi-send me-2"></i> Send Message </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <!-- Right Sidebar -->
            <div class="col-lg-4">
                <div class="card border rounded-3 p-4 mb-4">
                    <h5 class="fw-bold mb-3">How Can We Help?</h5>
                    <p class="text-muted small mb-4"> Whether you're searching for a job, hiring talent, or need help
                        using our platform, we're here to assist. </p>
                    <!-- Jobseekers -->
                    <div class="row g-3 mb-4">
                        <div class="col-auto">
                            <div class="bg-success-subtle text-success rounded-3 p-3"> <i class="bi bi-person-workspace fs-5"></i> </div>
                        </div>
                        <div class="col">
                            <h6 class="fw-bold mb-1">For Jobseekers</h6>
                            <p class="text-muted small mb-0"> Get assistance with job applications, your profile, or finding opportunities. </p>
                        </div>
                    </div>
                    <!-- Employers -->
                    <div class="row g-3 mb-4">
                        <div class="col-auto">
                            <div class="bg-success-subtle text-success rounded-3 p-3"> <i class="bi bi-briefcase fs-5"></i> </div>
                        </div>
                        <div class="col">
                            <h6 class="fw-bold mb-1">For Employers</h6>
                            <p class="text-muted small mb-0"> Need help posting jobs or managing candidate applications? Contact us. </p>
                        </div>
                    </div>
                    <!-- General Support -->
                    <div class="row g-3">
                        <div class="col-auto">
                            <div class="bg-success-subtle text-success rounded-3 p-3"> <i class="bi bi-headset fs-5"></i> </div>
                        </div>
                        <div class="col">
                            <h6 class="fw-bold mb-1">General Support</h6>
                            <p class="text-muted small mb-0"> Have questions, suggestions, or feedback? We'd love to hear from you. </p>
                        </div>
                    </div>
                </div>
                <div class="rounded-4 p-4 breadcrumb-section text-white"> <i
                            class="bi bi-chat-dots fs-3 text-success"></i>
                    <h5 class="fw-bold mt-3"> We're Here to Help </h5>
                    <p class="small mb-0 text-white"> Your questions and feedback help us improve the experience for jobseekers and employers. </p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection 