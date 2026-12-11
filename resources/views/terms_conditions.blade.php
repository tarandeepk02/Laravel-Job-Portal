@extends('includes.base')
@section('content')
<section class="breadcrumb-section text-white rounded-0 m-0 py-4">
    <div class="container d-flex justify-content-between align-items-center">
        <h2 class="fw-semibold mb-0">Terms & Conditions</h2>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb border-0 mb-0">
                <li class="breadcrumb-item"> <a href="{{ route('home') }}" class="text-white text-decoration-none">Home</a> </li>
                <li class="breadcrumb-item active text-white" aria-current="page">Terms & Conditions</li>
            </ol>
        </nav>
    </div>
</section>
<section class="py-5">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-12">
                <p class="mb-3"> {{ $setting->terms_conditions }}</p>
            </div>
        </div>
    </div>
</section>
@endsection 