@extends('admin.layouts.app')
@section('content')
<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
  <div><div class="fw-bold fs-4">Why Choose Us</div><div class="text-muted small">Manage icons/titles</div></div>
  <a class="btn btn-primary" href="{{ route('admin.why-choose.create') }}"><i class="bi bi-plus"></i> Add New</a>
</div>

<div class="card border-0 shadow-sm rounded-4">
  <div class="table-responsive">
    <table class="table align-middle mb-0">
      <thead class="table-light">
        <tr>
          <th>ID</th><th>Title</th><th>Icon</th><th>Sort</th><th>Status</th>
          <th class="text-end">Actions</th>
        </tr>
      </thead>
      <tbody>
        @forelse($items as $it)
          <tr>
            <td>#{{ $it->id }}</td>
            <td class="fw-semibold">{{ $it->title }}</td>
            <td><i class="bi {{ $it->icon }}"></i> <span class="small text-muted ms-1">{{ $it->icon }}</span></td>
            <td>{{ $it->sort_order }}</td>
            <td>@if(!$it->is_active)<span class="badge bg-secondary">Inactive</span>@else <span class="badge bg-success">Active</span>@endif</td>
            <td class="text-end">
              <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.why-choose.edit',$it->id) }}">Edit</a>
              <form class="d-inline" method="POST" action="{{ route('admin.why-choose.destroy',$it->id) }}" onsubmit="return confirm('Delete this?')">
                @csrf @method('DELETE')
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
