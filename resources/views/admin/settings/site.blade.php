@extends('admin.layouts.app')

@section('content')
<div class="fw-bold fs-4 mb-3">Site Settings</div>

<form method="POST" action="{{ route('admin.settings.site.update') }}" enctype="multipart/form-data">
  @csrf

  <div class="row g-3">
    <div class="col-lg-8">
      <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Brand Name</label>
              <input class="form-control" name="brand_name" value="{{ old('brand_name',$item->brand_name ?? '') }}">
            </div>
            <div class="col-md-3">
              <label class="form-label">Primary Color</label>
              <input class="form-control" name="primary_color" value="{{ old('primary_color',$item->primary_color ?? '') }}" placeholder="#0d6efd">
            </div>
            <div class="col-md-3">
              <label class="form-label">Accent Color</label>
              <input class="form-control" name="accent_color" value="{{ old('accent_color',$item->accent_color ?? '') }}" placeholder="#ffb100">
            </div>
          </div>

          <div class="row g-3 mt-0">
            <div class="col-md-3">
              <label class="form-label">Currency</label>
              <input class="form-control" name="currency" value="{{ old('currency',$item->currency ?? 'INR') }}">
            </div>
            <div class="col-md-3">
              <label class="form-label">Language</label>
              <input class="form-control" name="language" value="{{ old('language',$item->language ?? 'en') }}">
            </div>
            <div class="col-md-6">
              <label class="form-label">Contact Phone</label>
              <input class="form-control" name="contact_phone" value="{{ old('contact_phone',$item->contact_phone ?? '') }}">
            </div>
          </div>

          <div class="row g-3 mt-0">
            <div class="col-md-6">
              <label class="form-label">Contact Email</label>
              <input class="form-control" name="contact_email" value="{{ old('contact_email',$item->contact_email ?? '') }}">
            </div>
            <div class="col-md-6">
              <label class="form-label">Address</label>
              <input class="form-control" name="contact_address" value="{{ old('contact_address',$item->contact_address ?? '') }}">
            </div>
          </div>

          <div class="mt-3">
            <label class="form-label">Footer About</label>
            <textarea class="form-control" name="footer_about" rows="3">{{ old('footer_about',$item->footer_about ?? '') }}</textarea>
          </div>

          <hr class="my-4">

          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Facebook URL</label>
              <input class="form-control" name="social_facebook" value="{{ old('social_facebook',$item->social_facebook ?? '') }}">
            </div>
            <div class="col-md-6">
              <label class="form-label">Instagram URL</label>
              <input class="form-control" name="social_instagram" value="{{ old('social_instagram',$item->social_instagram ?? '') }}">
            </div>
            <div class="col-md-6">
              <label class="form-label">YouTube URL</label>
              <input class="form-control" name="social_youtube" value="{{ old('social_youtube',$item->social_youtube ?? '') }}">
            </div>
            <div class="col-md-6">
              <label class="form-label">Twitter/X URL</label>
              <input class="form-control" name="social_twitter" value="{{ old('social_twitter',$item->social_twitter ?? '') }}">
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-lg-4">
      <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body">
          <div class="fw-semibold mb-2">Logo</div>
          <input type="file" class="form-control" name="logo">
        </div>
      </div>

      <div class="card border-0 shadow-sm rounded-4 mt-3">
        <div class="card-body">
          <div class="fw-semibold mb-2">Favicon</div>
          <input type="file" class="form-control" name="favicon">
        </div>
      </div>

      <div class="d-grid gap-2 mt-3">
        <button class="btn btn-primary btn-lg">Save Settings</button>
      </div>
    </div>
  </div>
</form>
@endsection
