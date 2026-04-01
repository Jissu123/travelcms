@php
    $isEdit = !empty($day->id);
    $action = $isEdit
        ? route('admin.packages.workspace.days.update', [$package->id, $day->id])
        : route('admin.packages.workspace.days.store', $package->id);
@endphp

<form class="js-workspace-form"
      method="POST"
      action="{{ $action }}"
      data-refresh-url="{{ route('admin.packages.workspace.days.list', $package->id) }}">
    @csrf

    <div class="row g-3">
        <div class="col-md-2">
            <label class="form-label">Day No</label>
            <input type="number" min="1" class="form-control" name="day_no" value="{{ old('day_no', $day->day_no ?? 1) }}" required>
        </div>

        <div class="col-md-4">
            <label class="form-label">City</label>
            <input type="text" class="form-control" name="city_name" value="{{ old('city_name', $day->city_name ?? '') }}">
        </div>

        <div class="col-md-6">
            <label class="form-label">Day Title</label>
            <input type="text" class="form-control" name="day_title" value="{{ old('day_title', $day->day_title ?? '') }}">
        </div>

        <div class="col-md-4">
            <label class="form-label">Badge Text</label>
            <input type="text" class="form-control" name="day_badge_text" value="{{ old('day_badge_text', $day->day_badge_text ?? '') }}" placeholder="DAY 1">
        </div>

        <div class="col-md-4">
            <label class="form-label">Hero Title</label>
            <input type="text" class="form-control" name="hero_title" value="{{ old('hero_title', $day->hero_title ?? '') }}">
        </div>

        <div class="col-md-4">
            <label class="form-label">Hero Subtitle</label>
            <input type="text" class="form-control" name="hero_subtitle" value="{{ old('hero_subtitle', $day->hero_subtitle ?? '') }}">
        </div>

        <div class="col-md-8">
            <label class="form-label">Hero Image URL / Path</label>
            <input type="text" class="form-control" name="hero_image" value="{{ old('hero_image', $day->hero_image ?? '') }}">
        </div>

        <div class="col-md-2">
            <label class="form-label">Status</label>
            <select class="form-select" name="is_active">
                <option value="1" @selected((string)old('is_active', $day->is_active ?? 1) === '1')>Active</option>
                <option value="0" @selected((string)old('is_active', $day->is_active ?? 1) === '0')>Inactive</option>
            </select>
        </div>

        <div class="col-md-2">
            <label class="form-label">Sort</label>
            <input type="number" min="0" class="form-control" name="sort_order" value="{{ old('sort_order', $day->sort_order ?? 0) }}">
        </div>
    </div>

    <div class="d-flex gap-2 mt-4">
        <button class="btn btn-primary">{{ $isEdit ? 'Update Day' : 'Save Day' }}</button>
        <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
    </div>
</form>