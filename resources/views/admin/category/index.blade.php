@extends('admin.includes.base')
@section('content')
<div class="container-fluid py-4">
  <!-- Page Header -->
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
      <h4 class="fw-bold mb-1">Job Categories</h4>
    </div>
    <a href="{{ route('admin.category.create') }}" class="btn btn-primary"> <i class="bi bi-plus-circle me-2"></i> Add Category </a> </div>
  <!-- Statistics -->
  <div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
      <div class="card border-0 shadow-sm h-100">
        <div class="card-body d-flex align-items-center justify-content-between">
          <div>
            <p class="text-muted mb-1">Total Categories</p>
            <h3 class="fw-bold mb-0"> {{ number_format($totalCategories ?? 0) }} </h3>
          </div>
          <i class="bi bi-grid fs-2 text-primary"></i> </div>
      </div>
    </div>
    <div class="col-6 col-xl-3">
      <div class="card border-0 shadow-sm h-100">
        <div class="card-body d-flex align-items-center justify-content-between">
          <div>
            <p class="text-muted mb-1">Active Categories</p>
            <h3 class="fw-bold mb-0"> {{ number_format($activeCategories ?? 0) }} </h3>
          </div>
          <i class="bi bi-check-circle fs-2 text-success"></i> </div>
      </div>
    </div>
    <div class="col-6 col-xl-3">
      <div class="card border-0 shadow-sm h-100">
        <div class="card-body d-flex align-items-center justify-content-between">
          <div>
            <p class="text-muted mb-1">Inactive Categories</p>
            <h3 class="fw-bold mb-0"> {{ number_format($inactiveCategories ?? 0) }} </h3>
          </div>
          <i class="bi bi-x-circle fs-2 text-danger"></i> </div>
      </div>
    </div>
    <div class="col-6 col-xl-3">
      <div class="card border-0 shadow-sm h-100">
        <div class="card-body d-flex align-items-center justify-content-between">
          <div>
            <p class="text-muted mb-1">Featured Categories</p>
            <h3 class="fw-bold mb-0"> {{ number_format($featuredCategories ?? 0) }} </h3>
          </div>
          <i class="bi bi-star fs-2 text-warning"></i> </div>
      </div>
    </div>
  </div>
  @include('common.notify')
  <!-- Categories Table -->
  <div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3">
      <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
        <h5 class="fw-bold mb-0"> <i class="bi bi-list-ul me-2"></i> All Categories </h5>
        <!--<form method="GET"
                      action="{{ route('admin.category.index') }}"
                      class="d-flex flex-wrap gap-2">
          <input type="search"
                           name="search"
                           class="form-control"
                           placeholder="Search categories..."
                           value="{{ request('search') }}"
                           style="max-width: 220px;">
          <select name="status"
                            class="form-select"
                            style="max-width: 160px;">
            <option value="">All Statuses</option>
            <option value="Active"
                            @selected(request('status') === 'Active')> Active </option>
            <option value="Inactive"
                            @selected(request('status') === 'Inactive')> Inactive </option>
          </select>
          <button type="submit" class="btn btn-primary"> <i class="bi bi-search"></i> <span class="d-none d-sm-inline ms-1">Search</span> </button>
          <a href="{{ route('admin.category.index') }}"
                       class="btn btn-outline-secondary"
                       title="Reset Filters"> <i class="bi bi-arrow-clockwise"></i> </a>
        </form>-->
      </div>
    </div>
    <div class="card-body p-0">
	
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0" id="listTable">
          <thead class="table-light">
            <tr>
              <th class="ps-3">#</th>
              <th>Category</th>
              <th>Slug</th>
              <th>Jobs</th>
              <th>Sort Order</th>
              <th>Featured</th>
              <th>Status</th>
              <th>Created</th>
              <th class="text-end pe-3">Actions</th>
            </tr>
          </thead>
          <tbody>
          @forelse($categories as $k=>$category)
          <tr>
            <td class="ps-3 text-muted"> {{ $k+1 }} </td>
            <td><div class="d-flex align-items-center gap-3"> @if($category->image) <img src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->name }}" width="45" height="45" class="rounded border" style="object-fit: cover;"> @else <div class="bg-light border rounded d-flex align-items-center justify-content-center" style="width:45px;height:45px;flex-shrink:0;"> <i class="bi {{ $category->icon ?: 'bi-grid' }} fs-4 text-primary"></i> </div>
                @endif
                <div>
                  <div class="fw-semibold"> {{ $category->name }} </div>
                  @if($category->description) <small class="text-muted"> {{ \Illuminate\Support\Str::limit($category->description, 55) }} </small> @endif </div>
              </div></td>
            <td><small class="text-muted"> {{ $category->slug }} </small> </td>
            <td><span class="badge bg-primary"> {{ $category->jobs_count ?? 0 }} </span> </td>
            <td>{{ $category->sort_order }}</td>
            <td> @if($category->is_featured) <span class="badge bg-warning text-white"> <i class="bi bi-star-fill me-1"></i> Yes </span> @else <span class="badge bg-light text-dark border"> No </span> @endif </td>
            <td> @if($category->status === 'Active') <span class="badge bg-success">Active</span> @else <span class="badge bg-secondary">Inactive</span> @endif </td>
            <td class="text-nowrap"> {{ $category->created_at?->format('d M Y') ?? '-' }} </td>
            <td class="text-end pe-3"><div class="d-inline-flex gap-1"> <a href="{{ route('admin.category.edit', $category->id) }}" class="btn btn-sm btn-outline-primary" title="Edit Category"> <i class="bi bi-pencil-square"></i> </a>
                <form method="POST" action="{{ route('admin.category.destroy', $category->id) }}" onsubmit="return confirm('Are you sure you want to delete this category?');">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete Category"> <i class="bi bi-trash"></i> </button>
                </form>
              </div></td>
          </tr>
          @empty
          <tr>
            <td colspan="9" class="text-center py-5"><i class="bi bi-grid fs-1 text-muted"></i>
              <h5 class="mt-3">No Categories Found</h5>
              <p class="text-muted"> No categories match your search. </p>
              <a href="{{ route('admin.category.create') }}" class="btn btn-primary"> <i class="bi bi-plus-circle me-1"></i> Add Category </a> </td>
          </tr>
          @endforelse
          </tbody>
          
        </table>
      </div>
    </div>
  </div>
</div>
@endsection 