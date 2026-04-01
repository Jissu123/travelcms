<div class="card border-0 shadow-sm rounded-4">
  <div class="card-body">
    <div class="row g-3">
      <div class="col-md-3">
        <label class="form-label">Title *</label>
        <input class="form-control" name="title" value="{{ old('title',$item->title ?? '') }}" required>
      </div>
      <div class="col-md-4">
        <label class="form-label">Bootstrap Icon class *</label>
        <input class="form-control" name="icon" value="{{ old('icon',$item->icon ?? 'bi-stars') }}" required>
        <div class="small text-muted mt-1">Example: bi-headset, bi-shield-check</div>
      </div>
      <div class="col-md-3">
        <label class="form-label">Sort</label>
        <input type="number" class="form-control" name="sort_order" value="{{ old('sort_order',$item->sort_order ?? 0) }}">
      </div>
      <div class="col-md-2 d-flex align-items-center">
        <div class="form-check">
          <input type="hidden" name="is_active" value="0">
          <input class="form-check-input" type="checkbox" name="is_active" value="1"
                @checked(old('is_active', $item->is_active ?? true))>
          <label class="form-check-label">Active</label>
        </div>
      </div>
    </div>

    <div class="d-flex justify-content-end gap-2 mt-4">
      <a class="btn btn-outline-secondary" href="{{ route('admin.why-choose.index') }}">Back</a>
      <button class="btn btn-primary">Save</button>
    </div>
  </div>
</div>
