@php
    use Illuminate\Support\Facades\Storage;

    $mainImage = !empty($item->image_path) ? Storage::url($item->image_path) : null;

    if (is_array($item->banner_images ?? null)) {
        $bannerImages = $item->banner_images;
    } elseif (is_string($item->banner_images ?? null) && !empty($item->banner_images)) {
        $decoded = json_decode($item->banner_images, true);
        $bannerImages = is_array($decoded) ? $decoded : [];
    } else {
        $bannerImages = [];
    }
@endphp

<div class="row g-3">
  <div class="col-lg-8">
    <div class="card border-0 shadow-sm rounded-4">
      <div class="card-body">
        <div class="mb-3">
          <label class="form-label">Name *</label>
          <input class="form-control" name="name" value="{{ old('name', $item->name ?? '') }}" required>
        </div>

        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label">Slug</label>
            <input class="form-control" name="slug" value="{{ old('slug', $item->slug ?? '') }}" placeholder="auto-generate if empty">
          </div>
          <div class="col-md-6">
            <label class="form-label">Category *</label>
            <select class="form-select" name="category" required>
              <option value="domestic" @selected(old('category', $item->category ?? '') == 'domestic')>Domestic</option>
              <option value="international" @selected(old('category', $item->category ?? '') == 'international')>International</option>
            </select>
          </div>
        </div>

        <div class="row g-3 mt-0">
          <div class="col-md-6">
            <label class="form-label">Starting Price</label>
            <input type="number" step="0.01" class="form-control" name="starting_price" value="{{ old('starting_price', $item->starting_price ?? '') }}">
          </div>
          <div class="col-md-6">
            <div class="form-check mt-4">
              <input class="form-check-input" type="checkbox" name="is_active" value="1" @checked(old('is_active', $item->is_active ?? true))>
              <label class="form-check-label">Active</label>
            </div>
          </div>
        </div>

        <div class="mb-3 mt-2">
          <label class="form-label">Short Description</label>
          <textarea class="form-control" rows="3" name="short_desc">{{ old('short_desc', $item->short_desc ?? '') }}</textarea>
        </div>

        <div class="mb-3">
          <label class="form-label">Long Description</label>
          <textarea class="form-control" rows="6" name="long_desc">{{ old('long_desc', $item->long_desc ?? '') }}</textarea>
        </div>
      </div>
    </div>
  </div>

  <div class="col-lg-4">
    <div class="card border-0 shadow-sm rounded-4 mb-3">
      <div class="card-body">
        <div class="fw-semibold mb-2">Main Image</div>
        @if($mainImage)
          <img src="{{ $mainImage }}" class="w-100 rounded-3 mb-2" style="height:180px;object-fit:cover" alt="">
        @endif
        <input type="file" class="form-control" name="image" accept=".jpg,.jpeg,.png,.webp">
      </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
      <div class="card-body">
        <div class="fw-semibold mb-2">Banner Images</div>
        <input type="file" class="form-control" name="banner_images[]" accept=".jpg,.jpeg,.png,.webp" multiple>
        <small class="text-muted d-block mt-2">Upload multiple banner images for auto carousel.</small>

        @if(!empty($bannerImages))
          <div class="mt-3">
            <div class="small fw-semibold mb-2">Existing Banners</div>
            <div class="row g-2">
              @foreach($bannerImages as $banner)
                <div class="col-6">
                  <div class="border rounded-3 p-2">
                    <img src="{{ Storage::url($banner) }}" class="w-100 rounded-2 mb-2" style="height:90px;object-fit:cover" alt="Banner">

                    <div class="form-check">
                      <input class="form-check-input" type="checkbox" name="remove_banner_images[]" value="{{ $banner }}" id="remove_banner_{{ $loop->index }}">
                      <label class="form-check-label small" for="remove_banner_{{ $loop->index }}">
                        Remove
                      </label>
                    </div>
                  </div>
                </div>
              @endforeach
            </div>
          </div>
        @endif
      </div>
    </div>

    <div class="d-grid gap-2 mt-3">
      <button class="btn btn-primary btn-lg">Save</button>
      <a class="btn btn-outline-secondary" href="{{ route('admin.destinations.index') }}">Back</a>
    </div>
  </div>
</div>