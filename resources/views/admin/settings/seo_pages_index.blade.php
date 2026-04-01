@extends('admin.layouts.app')
@section('content')
<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
  <div>
    <div class="fw-bold fs-4">Page-wise SEO</div>
    <div class="text-muted small">Homepage, packages, destination pages etc.</div>
  </div>
  <a class="btn btn-primary" href="{{ route('admin.settings.seo.pages.create') }}"><i class="bi bi-plus"></i> Add Page SEO</a>
</div>

<div class="card border-0 shadow-sm rounded-4">
  <div class="table-responsive">
    <table class="table align-middle mb-0">
      <thead class="table-light">
        <tr>
          <th>ID</th><th>Page Key</th><th>Title</th><th>Status</th>
          <th class="text-end">Actions</th>
        </tr>
      </thead>
      <tbody>
        @forelse($items as $it)
          <tr>
            <td>#{{ $it->id }}</td>
            <td class="fw-semibold">{{ $it->page_key }}</td>
            <td class="text-muted small">{{ \Illuminate\Support\Str::limit($it->meta_title, 60) }}</td>
            <td>@if(!$it->is_active)<span class="badge bg-secondary">Inactive</span>@else <span class="badge bg-success">Active</span>@endif</td>
            <td class="text-end">
              <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.settings.seo.pages.edit',$it->id) }}">Edit</a>
              <form class="d-inline" method="POST" action="{{ route('admin.settings.seo.pages.delete',$it->id) }}" onsubmit="return confirm('Delete this?')">
                @csrf
                <button class="btn btn-sm btn-outline-danger">Delete</button>
              </form>
            </td>
          </tr>
        @empty
          <tr><td colspan="5" class="text-center text-muted p-4">No page SEO records.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

<div class="mt-3">{{ $items->links() }}</div>
@endsection
