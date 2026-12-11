@extends('admin.includes.base')

@section('content')
<div class="container-fluid px-3 px-lg-4 py-4">
  <!-- Page Header -->
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
      <h4 class="fw-bold mb-1">Website Settings</h4>
      <p class="text-muted mb-0"> Manage your website branding, SEO, contact details and legal pages. </p>
    </div>
  </div>
  @include('common.notify')
  <form action="{{ route('admin.setting.update') }}" method="POST" enctype="multipart/form-data">
    {{ csrf_field() }}
    <div class="row g-4">
      <!-- Left Column -->
      <div class="col-lg-8">
        <!-- General Settings -->
        <div class="card border-0 shadow-sm mb-4">
          <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0"> <i class="bi bi-gear me-2 text-primary"></i> General Settings </h5>
          </div>
          <div class="card-body p-4">
            <div class="mb-4">
              <label class="form-label fw-semibold"> Project Title </label>
              <input type="text" name="project_title" class="form-control" value="{{ old('project_title', $setting->project_title ?? '') }}">
            </div>
			<div class="mb-4">
              <label class="form-label fw-semibold"> Project Icon </label>
              <input type="text" name="project_icon" class="form-control" value="{{ old('project_icon', $setting->project_icon ?? '') }}">
            </div>
            <div class="mb-3">
              <label class="form-label fw-semibold"> Website Logo </label>
              @if($setting?->logo)
              <div class="mb-3"> <img src="{{ asset('storage/' . $setting->logo) }}" alt="Website Logo" class="img-fluid border rounded p-2" style="max-height:100px;max-width:250px;"> </div>
              @endif
              <input type="file" name="logo" class="form-control" accept=".jpg,.jpeg,.png,.webp">
			  </div>
          </div>
        </div>
        <!-- SEO Settings -->
        <div class="card border-0 shadow-sm mb-4">
          <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0"> <i class="bi bi-search me-2 text-primary"></i> SEO Settings </h5>
          </div>
          <div class="card-body p-4">
            <div class="mb-3">
              <label class="form-label fw-semibold"> Meta Title </label>
              <input type="text" name="meta_title" class="form-control" value="{{ old('meta_title', $setting->meta_title ?? '') }}">
			  </div>
            <div class="mb-3">
              <label class="form-label fw-semibold"> Meta Description </label>
              <textarea name="meta_description" class="form-control" rows="4">{{ old('meta_description', $setting->meta_description ?? '') }}</textarea>
			  </div>
            <div class="mb-3">
              <label class="form-label fw-semibold"> Meta Keywords </label>
              <textarea name="meta_keywords" class="form-control" rows="3" placeholder="jobs, careers, recruitment, employers">{{ old('meta_keywords', $setting->meta_keywords ?? '') }}</textarea>
			  </div>
          </div>
        </div>
        <!-- Legal Settings -->
        <div class="card border-0 shadow-sm mb-4">
          <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0"> <i class="bi bi-file-earmark-text me-2 text-primary"></i> Legal Pages </h5>
          </div>
          <div class="card-body p-4">
            <div class="mb-4">
              <label class="form-label fw-semibold"> Terms & Conditions </label>
              <textarea name="terms_conditions" id="terms_conditions" class="form-control" rows="12">{{ old('terms_conditions', $setting->terms_conditions ?? '') }}</textarea>
            </div>
            <div class="mb-3">
              <label class="form-label fw-semibold"> Privacy Policy </label>
              <textarea name="privacy_policy" id="privacy_policy" class="form-control" rows="12">{{ old('privacy_policy', $setting->privacy_policy ?? '') }}</textarea>
            </div>
          </div>
        </div>
      </div>
      <!-- Right Column -->
      <div class="col-lg-4">
        <!-- Contact Settings -->
        <div class="card border-0 shadow-sm mb-4">
          <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0"> <i class="bi bi-telephone me-2 text-primary"></i> Contact Information </h5>
          </div>
          <div class="card-body p-4">
            <div class="mb-3">
              <label class="form-label fw-semibold"> Contact Number </label>
              <input type="tel" name="contact_no" class="form-control" value="{{ old('contact_no', $setting->contact_no ?? '') }}">
            </div>
            <div class="mb-3">
              <label class="form-label fw-semibold"> Email Address </label>
              <input type="email" name="email" class="form-control" value="{{ old('email', $setting->email ?? '') }}">
            </div>
            <div class="mb-3">
              <label class="form-label fw-semibold"> Physical Address </label>
              <textarea name="address" class="form-control" rows="4">{{ old('address', $setting->address ?? '') }}</textarea>
            </div>
          </div>
        </div>
        <!-- Save Settings -->
        <div class="card border-0 shadow-sm">
          <div class="card-body p-4">
            <h6 class="fw-bold"> <i class="bi bi-cloud-check me-2 text-primary"></i> Save Changes </h6>
            <button type="submit" class="btn btn-primary w-100 py-2 mt-3"> <i class="bi bi-check-circle me-2"></i> Save Settings </button>
          </div>
        </div>
      </div>
    </div>
  </form>
</div>
@endsection 