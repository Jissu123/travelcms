@extends('admin.layouts.app')
@section('content')
<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
  <div><div class="fw-bold fs-4">Testimonials</div><div class="text-muted small">Manage customer reviews</div></div>
  <a class="btn btn-primary" href="{{ route('admin.testimonials.create') }}"><i class="bi bi-plus"></i> Add New</a>
</div>

<div class="card border-0 shadow-sm rounded-4">
  <div class="table-responsive">
    <table class="table align-middle mb-0">
      <thead class="table-light">
        <tr>
          <th>ID</th><th>Name</th><th>Rating</th><th>Review</th><th>Sort</th><th>Status</th>
          <th class="text-end">Actions</th>
        </tr>
      </thead>
      <tbody>
        @forelse($items as $it)
          <tr>
            <td>#{{ $it->id }}</td>
            <td class="fw-semibold">{{ $it->name }}</td>
            <td class="text-warning">
              @for($i=1;$i<=5;$i++)<i class="bi {{ $i <= $it->rating ? 'bi-star-fill' : 'bi-star' }}"></i>@endfor
            </td>
            <td class="text-muted small">{{ \Illuminate\Support\Str::limit($it->review, 60) }}</td>
            <td>{{ $it->sort_order }}</td>
            <td>@if(!$it->is_active)<span class="badge bg-secondary">Inactive</span>@else <span class="badge bg-success">Active</span>@endif</td>
            <td class="text-end">
              <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.testimonials.edit',$it->id) }}">Edit</a>
              <form class="d-inline" method="POST" action="{{ route('admin.testimonials.destroy',$it->id) }}" onsubmit="return confirm('Delete this?')">
                @csrf @method('DELETE')
                <button class="btn btn-sm btn-outline-danger">Delete</button>
              </form>
            </td>
          </tr>
        @empty
          <tr><td colspan="7" class="text-center text-muted p-4">No records found.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

<div class="mt-3">{{ $items->links() }}</div>
@endsection
