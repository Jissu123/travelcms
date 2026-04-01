@extends('admin.layouts.app')

@section('content')
<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
  <div>
    <div class="fw-bold fs-4">Website Menu</div>
    <div class="text-muted small">Manage header, footer and page-based menu items</div>
  </div>
  <a class="btn btn-primary" href="{{ route('admin.nav-items.create') }}">
    <i class="bi bi-plus"></i> Add Menu
  </a>
</div>

@if(session('success'))
  <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card border-0 shadow-sm rounded-4">
  <div class="table-responsive">
    <table class="table align-middle mb-0">
      <thead class="table-light">
        <tr>
          <th>ID</th>
          <th>Label</th>
          <th>Type</th>
          <th>Placement</th>
          <th>Footer Group</th>
          <th>Link</th>
          <th>Sort</th>
          <th>Status</th>
          <th class="text-end">Action</th>
        </tr>
      </thead>
      <tbody>
        @forelse($items as $it)
          <tr>
            <td>#{{ $it->id }}</td>

            <td>
              <div class="fw-semibold">{{ $it->label }}</div>
              @if($it->icon_class)
                <div class="small text-muted"><i class="bi {{ $it->icon_class }}"></i> {{ $it->icon_class }}</div>
              @endif
            </td>

            <td>
              <span class="badge bg-light text-dark border">{{ strtoupper($it->link_type) }}</span>
            </td>

            <td>
              @if($it->show_in_header && $it->show_in_footer)
                <span class="badge bg-primary">Header + Footer</span>
              @elseif($it->show_in_header)
                <span class="badge bg-info text-dark">Header</span>
              @elseif($it->show_in_footer)
                <span class="badge bg-warning text-dark">Footer</span>
              @else
                <span class="badge bg-secondary">Hidden</span>
              @endif
            </td>

            <td>
              {{ $it->footer_group ?: '—' }}
            </td>

            <td class="small">
              @if($it->link_type === 'route')
                <div><span class="badge bg-light text-dark border">route</span> {{ $it->route_name }}</div>
              @elseif($it->link_type === 'url')
                <div><span class="badge bg-light text-dark border">url</span> {{ $it->url }}</div>
              @elseif($it->link_type === 'page')
                <div><span class="badge bg-light text-dark border">page</span> {{ $it->page_slug }}</div>
              @endif
            </td>

            <td>{{ $it->sort_order }}</td>

            <td>
              @if($it->is_active)
                <span class="badge bg-success">Active</span>
              @else
                <span class="badge bg-secondary">Inactive</span>
              @endif
            </td>

            <td class="text-end">
              <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.nav-items.edit', $it->id) }}">Edit</a>

              <form class="d-inline" method="POST" action="{{ route('admin.nav-items.destroy', $it->id) }}" onsubmit="return confirm('Delete this menu item?')">
                @csrf
                @method('DELETE')
                <button class="btn btn-sm btn-outline-danger">Delete</button>
              </form>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="9" class="text-center text-muted p-4">No menu items found.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

<div class="mt-3">{{ $items->links() }}</div>
@endsection