@extends('admin.includes.base')
@section('title', 'Edit Category')

@section('content')
<div class="container-fluid py-4">
  <!-- Page Header -->
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
      <h4 class="fw-bold mb-1">Edit Category</h4>
    </div>
    <a href="{{ route('admin.category.index') }}" class="btn btn-outline-secondary"> <i class="bi bi-arrow-left me-1"></i> Back to Categories </a> </div>
  @include('common.notify')
  <!-- Edit Form -->
  <form action="{{ route('admin.category.update', $category->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <div class="row g-4">
      <!-- Main Content -->
      <div class="col-lg-8">
        <!-- Category Information -->
        <div class="card border-0 shadow-sm mb-4">
          <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0"> <i class="bi bi-grid me-2 text-primary"></i> Category Information </h5>
          </div>
          <div class="card-body">
            <div class="row g-3">
              <div class="col-md-6">
                <label for="name" class="form-label"> Category Name <span class="text-danger">*</span> </label>
                <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $category->name) }}" required>
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror </div>
              <div class="col-md-6">
                <label for="slug" class="form-label"> Category Slug </label>
                <input type="text" name="slug" id="slug" class="form-control @error('slug') is-invalid @enderror" value="{{ old('slug', $category->slug) }}">
                @error('slug')<div class="invalid-feedback">{{ $message }}</div>@enderror </div>
              <div class="col-12">
                <label for="description" class="form-label"> Description </label>
                <textarea name="description" id="description" rows="5" class="form-control @error('description') is-invalid @enderror">{{ old('description', $category->description) }}</textarea>
                @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror </div>
            </div>
          </div>
        </div>
        <!-- Category Appearance -->
        <div class="card border-0 shadow-sm mb-4">
          <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0"> <i class="bi bi-palette me-2 text-primary"></i> Category Appearance </h5>
          </div>
          <div class="card-body">
            <div class="row g-3">
              <!-- Icon -->
              <div class="col-md-6">
                <label for="icon" class="form-label"> Category Icon </label>
                <div class="input-group"> <span class="input-group-text"> <i id="iconPreview" class="bi {{ old('icon', $category->icon) ?: 'bi-grid' }}"></i> </span>
                  <input type="text" name="icon" id="icon" class="form-control @error('icon') is-invalid @enderror" value="{{ old('icon', $category->icon) }}" placeholder="e.g. bi-laptop">
                </div>
                <div class="form-text"> Use Bootstrap Icons such as <code>bi-laptop</code> or <code>bi-briefcase</code>. </div>
                @error('icon') <div class="text-danger small mt-1">{{ $message }}</div> @enderror </div>
              <!-- Image Upload -->
              <div class="col-md-6">
                <label for="image" class="form-label"> Replace Category Image </label>
                <input type="file" name="image" id="image" class="form-control @error('image') is-invalid @enderror" accept="image/jpeg,image/png,image/webp">
                <div class="form-text"> Leave empty to keep the existing image. Maximum 2 MB. </div>
                @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror </div>
              <!-- Existing Image / Preview -->
              <div class="col-12">
                <label class="form-label">Category Image Preview</label>
                <div> <img id="imagePreview" src="{{ $category->image ? asset('storage/' . $category->image) : '' }}" alt="{{ $category->name }}" class="img-thumbnail {{ $category->image ? '' : 'd-none' }}" style="max-width:180px;max-height:140px;object-fit:cover;"> </div>
                @if($category->image) <small class="text-muted d-block mt-2"> Current image. Upload a new file to replace it. </small> @endif </div>
            </div>
          </div>
        </div>
      </div>
      <!-- Right Sidebar -->
      <div class="col-lg-4">
        <!-- Category Settings -->
        <div class="card border-0 shadow-sm mb-4">
          <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0"> <i class="bi bi-gear me-2 text-primary"></i> Category Settings </h5>
          </div>
          <div class="card-body">
            <div class="mb-3">
              <label for="status" class="form-label"> Status </label>
              <select name="status" id="status" class="form-select @error('status') is-invalid @enderror">
                <option value="Active" @selected(old('status', $category->status) === 'Active')>Active </option>
                <option value="Inactive" @selected(old('status', $category->status) === 'Inactive')>Inactive </option>
              </select>
              @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror </div>
            <div class="mb-3">
              <label for="sort_order" class="form-label"> Sort Order </label>
              <input type="number" name="sort_order" id="sort_order" class="form-control @error('sort_order') is-invalid @enderror" value="{{ old('sort_order', $category->sort_order) }}" min="0">
              @error('sort_order') <div class="invalid-feedback">{{ $message }}</div> @enderror </div>
            <div class="form-check form-switch mb-4">
              <input type="hidden" name="is_featured" value="0">
              <input class="form-check-input" type="checkbox" name="is_featured" id="is_featured" value="1" @checked(old('is_featured', $category->is_featured))>
              <label class="form-check-label" for="is_featured"> Featured Category </label>
            </div>
            <hr>
            <div class="d-grid gap-2">
              <button type="submit" class="btn btn-primary"> <i class="bi bi-check-circle me-2"></i> Update Category </button>
              <a href="{{ route('admin.category.index') }}" class="btn btn-outline-secondary"> Cancel </a> </div>
          </div>
        </div>
        <!-- Category Information -->
        <div class="card border-0 shadow-sm">
          <div class="card-body">
            <h6 class="fw-bold mb-3"> <i class="bi bi-info-circle text-info me-2"></i> Category Details </h6>
            <p class="small mb-2"> <strong>Category ID:</strong> {{ $category->id }} </p>
            <p class="small mb-2"> <strong>Created:</strong> {{ $category->created_at?->format('d M Y, h:i A') }} </p>
            <p class="small mb-0"> <strong>Last Updated:</strong> {{ $category->updated_at?->format('d M Y, h:i A') }} </p>
          </div>
        </div>
      </div>
    </div>
  </form>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    // Live icon preview
    const iconInput = document.getElementById('icon');
    const iconPreview = document.getElementById('iconPreview');

    iconInput.addEventListener('input', function () {
        const iconClass = this.value.trim();
        iconPreview.className = 'bi ' + (iconClass || 'bi-grid');
    });

    // Image preview
    const imageInput = document.getElementById('image');
    const imagePreview = document.getElementById('imagePreview');

    imageInput.addEventListener('change', function () {
        const file = this.files[0];

        if (file) {
            const reader = new FileReader();

            reader.onload = function (event) {
                imagePreview.src = event.target.result;
                imagePreview.classList.remove('d-none');
            };

            reader.readAsDataURL(file);
        }
    });

});
</script>
@endpush 