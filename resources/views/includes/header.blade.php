<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>{{ $setting->meta_title }}</title>
<meta name="keywords" content="{{ $setting->meta_keywords }}">
<meta name="description" content="{{ $setting->meta_description }}">
<link rel="icon" type="image/png"
        href="{{ !empty($setting->logo) ? asset('storage/' . $setting->logo) : asset('assets/images/favicon.png') }}">
<!-- Bootswatch Flatly -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootswatch@5.3.8/dist/zephyr/bootstrap.min.css">
<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link rel="stylesheet" href="{{ asset('assets/css/style.css') }}" type="text/css">
</head>
<body>
<header class="sticky-top bg-white shadow">
    <!-- TOP BAR -->
    <div class="py-2 text-white bg-dark">
        <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-2"> <small> <i class="bi bi-briefcase me-1 text-success"></i> Connecting Talent with Opportunity </small>
            <div class="d-flex flex-wrap justify-content-center gap-3"> <a href="tel: {{ $setting->contact_no }}" class="text-light text-decoration-none small"> <i class="bi bi-telephone-fill text-success me-1"></i> {{ $setting->contact_no }} </a> <a href="mailto:{{ $setting->email }} " class="text-light text-decoration-none small"> <i class="bi bi-envelope-fill text-success me-1"></i> {{ $setting->email }} </a> </div>
        </div>
    </div>
    <!-- MAIN NAVBAR -->
    <nav class="navbar navbar-expand-lg bg-white navbar-light border-bottom py-3">
        <div class="container"> <a class="navbar-brand fw-semibold fs-4 text-dark" href="{{ url('/') }}"> <i class="bi {{ $setting->project_icon }} text-success me-1"></i> {{ $setting->project_title }} </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"
                    aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation"> <span class="navbar-toggler-icon"></span> </button>
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav ms-auto align-items-lg-center">
                    <li class="nav-item"> <a class="nav-link {{ request()->is('/') ? 'active text-primary' : '' }}"
                                href="{{ url('/') }}"> Home </a> </li>
                    <li class="nav-item"> <a class="nav-link {{ request()->is('jobs*') ? 'active text-primary' : '' }}" href="{{ url('jobs') }}"> Find Jobs </a> </li>
                    <li class="nav-item"> <a class="nav-link" href="{{ url('/') }}#categories"> Categories </a> </li>
                    <li class="nav-item"> <a class="nav-link" href="{{ url('/') }}#employers"> Employers </a> </li>
                    <li class="nav-item"> <a class="nav-link {{ request()->is('about') ? 'active text-primary' : '' }}"
                                href="{{ url('about') }}"> About Us </a> </li>
                    <li class="nav-item"> <a class="nav-link {{ request()->is('contact') ? 'active text-primary' : '' }}" href="{{ url('contact') }}"> Contact Us </a> </li>
                    @php
                    $guard = Auth::guard('employer')->check() ? 'employer' : 'web';
                    $user = Auth::guard($guard)->user();
                    $prefix = $guard === 'employer' ? 'employer' : 'user';
                    @endphp
                    
                    @if ($user)
                    <li class="nav-item dropdown"> <a class="btn btn-success btn-sm dropdown-toggle px-3 py-2" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false"> <i class="bi bi-person-circle me-1"></i> Hi, {{ Str::limit($user->name, 7, '...') }} </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0"
                                    aria-labelledby="userDropdown">
                            <li> <a class="dropdown-item" href="{{ url($prefix . '/dashboard') }}"> <i class="bi bi-speedometer2 me-2"></i> Dashboard </a> </li>
                            <li> <a class="dropdown-item" href="{{ url($prefix . '/profile') }}"> <i class="bi bi-person-vcard me-2"></i> {{ $guard === 'employer' ? 'Company' : 'My' }} Profile </a> </li>
                            <li> <a class="dropdown-item" href="{{ url($prefix . '/password') }}"> <i class="bi bi-key-fill me-2"></i> Update Password </a> </li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li>
                                <form action="{{ url('user/logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger"> <i class="bi bi-box-arrow-right me-2"></i> Logout </button>
                                </form>
                            </li>
                        </ul>
                    </li>
                    @else
                    <li class="nav-item me-0"> <a class="btn btn-success me-0" href="{{ url('user/register') }}"> Sign Up </a> </li>
                    <li class="nav-item"> <a class="btn btn-primary" href="{{ url('user/login') }}"> Sign In </a> </li>
                    @endif
                </ul>
            </div>
        </div>
    </nav>
</header>
