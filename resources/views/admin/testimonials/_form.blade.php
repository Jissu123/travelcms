@php use Illuminate\Support\Facades\Storage; @endphp

<div class="row g-3">
  <div class="col-lg-8">
    <div class="card border-0 shadow-sm rounded-4">
      <div class="card-body">
        <div class="mb-3">
          <label class="form-label">Name *</label>
          <input class="form-control" name="name" value="{{ old('name', $item->name ?? '') }}" required>
        </div>

        <div class="row g-3">
          <div class="col-md-4">
            <label class="form-label">Rating *</label>
            <select class="form-select" name="rating" required>
              @for($r=5;$r>=1;$r--)
                <option value="{{ $r }}" @selected(old('rating', $item->rating ?? 5) == $r)>{{ $r }}</option>
              @endfor
            </select>
          </div>
          <div class="col-md-4">
            <label class="form-label">Sort Order</label>
            <input type="number" class="form-control" name="sort_order" value="{{ old('sort_order', $item->sort_order ?? 0) }}">
          </div>
          <div class="col-md-4">
            <div class="form-check mt-4">
              <input class="form-check-input" type="checkbox" name="is_active" value="1" @checked(old('is_active', $item->is_active ?? true))>
              <label class="form-check-label">Active</label>
            </div>
          </div>
        </div>

        <div class="mb-3 mt-2">
          <label class="form-label">Review *</label>
          <textarea class="form-control" rows="5" name="review" required>{{ old('review', $item->review ?? '') }}</textarea>
        </div>
      </div>
    </div>
  </div>

  <div class="col-lg-4">
    <div class="card border-0 shadow-sm rounded-4">
      <div class="card-body">
        <div class="fw-semibold mb-2">Photo</div>
        @if(isset($item) && $item->photo_path)
          <img src="{{ Storage::url($item->photo_path) }}" class="w-100 rounded-3 mb-2" style="height:180px;object-fit:cover" alt="">
        @endif
        <input type="file" class="form-control" name="photo">
      </div>
    </div>

    <div class="d-grid gap-2 mt-3">
      <button class="btn btn-primary btn-lg">Save</button>
      <a class="btn btn-outline-secondary" href="{{ route('admin.testimonials.index') }}">Back</a>
    </div>
  </div>
</div>
