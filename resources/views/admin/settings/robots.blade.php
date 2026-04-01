@extends('admin.layouts.app')
@section('content')
<div class="fw-bold fs-4 mb-3">Robots.txt Control</div>
<div class="text-muted mb-3">Served at /robots.txt</div>

<form method="POST" action="{{ route('admin.settings.robots.update') }}">
  @csrf
  <div class="card border-0 shadow-sm rounded-4">
    <div class="card-body">
      <textarea class="form-control font-monospace" rows="12" name="content"
        placeholder="User-agent: *&#10;Disallow:&#10;Sitemap: {{ url('/sitemap.xml') }}">{{ old('content', $item->content ?? ("User-agent: *\nDisallow:\nSitemap: ".url('/sitemap.xml')."\n")) }}</textarea>

      <div class="d-grid d-md-flex justify-content-md-end mt-3">
        <button class="btn btn-primary btn-lg">Save Robots</button>
      </div>
    </div>
  </div>
</form>
@endsection
