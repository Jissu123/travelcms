@extends('admin.layouts.app')
@section('content')
<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
  <div><div class="fw-bold fs-4">Destinations</div><div class="text-muted small">Domestic & International</div></div>
  <a class="btn btn-primary" href="{{ route('admin.destinations.create') }}"><i class="bi bi-plus"></i> Add New</a>
</div>

@if(session('success'))
  <div class="alert alert-success rounded-4">{{ session('success') }}</div>
@endif

<div class="card border-0 shadow-sm rounded-4">
  <div class="table-responsive">
    <table class="table align-middle mb-0">
      <thead class="table-light">
        <tr>
          <th>ID</th>
          <th>Name</th>
          <th>Category</th>
          <th>Starting Price</th>
          <th>Status</th>
          <th class="text-end">Actions</th>
        </tr>
      </thead>
      <tbody>
        @forelse($items as $it)
          <tr>
            <td>#{{ $it->id }}</td>
            <td>
              <div class="fw-semibold">{{ $it->name }}</div>
              <div class="small text-muted">{{ $it->slug }}</div>
            </td>
            <td><span class="badge bg-light text-dark border">{{ $it->category }}</span></td>
            <td>@if($it->starting_price) ₹{{ number_format($it->starting_price) }} @endif</td>
            <td>
              @if(!$it->is_active)
                <span class="badge bg-secondary">Inactive</span>
              @else
                <span class="badge bg-success">Active</span>
              @endif
            </td>
            <td class="text-end">
              <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.destinations.edit', $it->id) }}">Edit</a>

              <form class="d-inline" method="POST" action="{{ route('admin.destinations.destroy', $it->id) }}" onsubmit="return confirm('Delete this?')">
                @csrf
                @method('DELETE')
                <button class="btn btn-sm btn-outline-danger">Delete</button>
              </form>
            </td>
          </tr>
        @empty
          <tr><td colspan="6" class="text-center text-muted p-4">No records found.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

<div class="mt-3">{{ $items->links() }}</div>
@endsection