@extends('admin.includes.base')

@section('content')
<main class="container-fluid px-3 px-lg-4 py-4 flex-grow-1">
  <!-- Page Heading -->
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
      <h4 class="fw-bold mb-1">Contact Inquiries</h4>
      <p class="text-muted mb-0"> View and manage inquiries received through the contact form. </p>
    </div>
    <span class="badge bg-primary"> <i class="bi bi-envelope me-1"></i> Total Inquiries: {{ $inquiries->count() }} </span> </div>
  @include('common.notify')
  <!-- Inquiries Table -->
  <div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3">
      <h5 class="fw-bold mb-0"> <i class="bi bi-envelope-paper me-2 text-primary"></i> All Contact Inquiries </h5>
    </div>
    <div class="card-body">
      <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle mb-0"
                       id="listTable">
          <thead class="table-light">
            <tr>
              <th width="60">#</th>
              <th>Name</th>
              <th>Email</th>
              <th>Phone</th>
              <th>Subject</th>
              <th>Received On</th>
              <th width="140" class="text-center">Actions</th>
            </tr>
          </thead>
          <tbody>
          
          @foreach($inquiries as $inquiry)
          <tr>
            <td>{{ $loop->iteration }}</td>
            <td class="fw-semibold"> {{ $inquiry->name }} </td>
            <td><a href="mailto:{{ $inquiry->email }}"
                                   class="text-decoration-none"> {{ $inquiry->email }} </a> </td>
            <td> {{ $inquiry->phone ?: '-' }} </td>
            <td> {{ $inquiry->subject ?: '-' }} </td>
            <td class="text-nowrap"> {{ $inquiry->created_at
              ? \Carbon\Carbon::parse($inquiry->created_at)->format('d M Y, h:i A')
              : '-' }} </td>
            <td class="text-center text-nowrap"><!-- View -->
              <a href="{{ route('admin.inquiry.show', $inquiry->id) }}"
                                   class="btn btn-sm btn-outline-primary"
                                   title="View Inquiry"> <i class="bi bi-eye"></i> </a>
              <!-- Reply -->
              <a href="mailto:{{ $inquiry->email }}?subject={{ rawurlencode('Re: ' . ($inquiry->subject ?? 'Your Inquiry')) }}"
                                   class="btn btn-sm btn-outline-success"
                                   title="Reply via Email"> <i class="bi bi-reply"></i> </a>
              <!-- Delete -->
              <form action="{{ route('admin.inquiry.destroy', $inquiry->id) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Are you sure you want to delete this inquiry?')">
                @csrf
                @method('DELETE')
                <button type="submit"
                                            class="btn btn-sm btn-outline-danger"
                                            title="Delete Inquiry"> <i class="bi bi-trash"></i> </button>
              </form></td>
          </tr>
          @endforeach
          </tbody>
          
        </table>
      </div>
    </div>
  </div>
</main>
@endsection 