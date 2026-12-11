@if($errors->any())
<!-- Validation Errors -->
  <div class="alert alert-danger alert-dismissible fade show" role="alert"> <strong>Please correct the following errors:</strong>
    <ul class="mb-0 mt-2">
      @foreach($errors->all() as $error)
      <li>{{ $error }}</li>
      @endforeach
    </ul>
    <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"
                    aria-label="Close"></button>
  </div>
  @endif

<!--@if(Session::has('flash_error'))
    <div class="alert alert-danger">
        {{ Session::get('flash_error') }}
    </div>
@endif


@if(Session::has('flash_success'))
    <div class="alert alert-success">
        {{ Session::get('flash_success') }}
    </div>
@endif-->


<!-- Flash Messages -->
  @if(session('flash_success'))
  <div class="alert alert-success alert-dismissible fade show" role="alert"> {{ session('flash_success') }}
    <button type="button" class="btn-close"
                    data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
  @endif
  
  @if(session('flash_error'))
  <div class="alert alert-danger alert-dismissible fade show" role="alert"> {{ session('flash_error') }}
    <button type="button" class="btn-close"
                    data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
  @endif