@php use Illuminate\Support\Facades\Storage; @endphp

<div class="row g-3">
  <div class="col-lg-8">
    <div class="card border-0 shadow-sm rounded-4">
      <div class="card-body">
        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label">Page Key *</label>
            <input class="form-control" name="page_key" value="{{ old('page_key',$item->page_key ?? '') }}" placeholder="home, packages, destination:goa, package:goa-3n4d" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">Page URL (optional)</label>
            <input class="form-control" name="page_url" value="{{ old('page_url',$item->page_url ?? '') }}" placeholder="/, /packages, /destinations/goa">
          </div>
        </div>

        <div class="mt-3">
          <label class="form-label">Meta Title</label>
          <input class="form-control" name="meta_title" value="{{ old('meta_title',$item->meta_title ?? '') }}">
        </div>
        <div class="mt-3">
          <label class="form-label">Meta Description</label>
          <textarea class="form-control" rows="3" name="meta_description">{{ old('meta_description',$item->meta_description ?? '') }}</textarea>
        </div>
        <div class="mt-3">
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
            <label class="form-label">Canonical URL</label>
            <input class="form-control" name="canonical_url" value="{{ old('canonical_url',$item->canonical_url ?? '') }}">
          </div>
        </div>

        <div class="mt-3">
          <label class="form-label">OG Description</label>
          <textarea class="form-control" rows="3" name="og_description">{{ old('og_description',$item->og_description ?? '') }}</textarea>
        </div>

        <div class="form-check mt-3">
          <input class="form-check-input" type="checkbox" name="is_active" value="1" @checked(old('is_active',$item->is_active ?? true))>
          <label class="form-check-label">Active</label>
        </div>
      </div>
    </div>
  </div>

  <div class="col-lg-4">
    <div class="card border-0 shadow-sm rounded-4">
      <div class="card-body">
        <div class="fw-semibold mb-2">OG Image</div>
        @if(isset($item) && $item->og_image_path)
          <img src="{{ Storage::url($item->og_image_path) }}" class="w-100 rounded-3 mb-2" style="height:180px;object-fit:cover" alt="">
        @endif
        <input type="file" class="form-control" name="og_image">
      </div>
    </div>

    <div class="d-grid gap-2 mt-3">
      <button class="btn btn-primary btn-lg">Save</button>
      <a class="btn btn-outline-secondary" href="{{ route('admin.settings.seo.pages') }}">Back</a>
    </div>
  </div>
</div>
