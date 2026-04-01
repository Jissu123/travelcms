@extends('admin.layouts.app')
@section('content')
<div class="fw-bold fs-4 mb-3">Global SEO Settings</div>

<form method="POST" action="{{ route('admin.settings.seo.update') }}" enctype="multipart/form-data">
  @csrf

  <div class="row g-3">
    <div class="col-lg-8">
      <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body">
          <div class="mb-3">
            <label class="form-label">Meta Title</label>
            <input class="form-control" name="meta_title" value="{{ old('meta_title',$item->meta_title ?? '') }}">
          </div>
          <div class="mb-3">
            <label class="form-label">Meta Description</label>
            <textarea class="form-control" rows="3" name="meta_description">{{ old('meta_description',$item->meta_description ?? '') }}</textarea>
          </div>
          <div class="mb-3">
            <label class="form-label">Meta Keywords</label>
            <input class="form-control" name="meta_keywords" value="{{ old('meta_keywords',$item->meta_keywords ?? '') }}">
          </div>

          <hr>

          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">OG Title</label>
              <input class="form-control" name="og_title" value="{{ old('og_title',$item->og_title ?? '') }}">
            </div>
            <div class="col-md-6">
              <label class="form-label">Twitter Handle</label>
              <input class="form-control" name="twitter_handle" value="{{ old('twitter_handle',$item->twitter_handle ?? '') }}" placeholder="@yourbrand">
            </div>
          </div>

          <div class="mt-3">
            <label class="form-label">OG Description</label>
            <textarea class="form-control" rows="3" name="og_description">{{ old('og_description',$item->og_description ?? '') }}</textarea>
          </div>
        </div>
      </div>
    </div>

    <div class="col-lg-4">
      <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body">
          <div class="fw-semibold mb-2">OG Image</div>
          <input type="file" class="form-control" name="og_image">
        </div>
      </div>

      <div class="d-grid gap-2 mt-3">
        <button class="btn btn-primary btn-lg">Save SEO</button>
      </div>
    </div>
  </div>
</form>
@endsection
