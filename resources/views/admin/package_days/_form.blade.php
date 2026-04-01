@php
    $dayItem = $item ?? $day ?? null;
@endphp

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-4">
        <div class="row g-3">
            <div class="col-md-2">
                <label class="form-label">Day No</label>
                <input type="number" min="1" class="form-control" name="day_no" value="{{ old('day_no', $dayItem->day_no ?? 1) }}" required>
            </div>

            <div class="col-md-4">
                <label class="form-label">City Name</label>
                <input type="text" class="form-control" name="city_name" value="{{ old('city_name', $dayItem->city_name ?? '') }}" placeholder="Reykjavik">
            </div>

            <div class="col-md-6">
                <label class="form-label">Day Title</label>
                <input type="text" class="form-control" name="day_title" value="{{ old('day_title', $dayItem->day_title ?? '') }}" placeholder="Arrival in Reykjavik | Day at Leisure">
            </div>

            <div class="col-md-4">
                <label class="form-label">Day Badge Text</label>
                <input type="text" class="form-control" name="day_badge_text" value="{{ old('day_badge_text', $dayItem->day_badge_text ?? '') }}" placeholder="DAY 1">
            </div>

            <div class="col-md-4">
                <label class="form-label">Hero Title</label>
                <input type="text" class="form-control" name="hero_title" value="{{ old('hero_title', $dayItem->hero_title ?? '') }}" placeholder="3 Days in Reykjavik">
            </div>

            <div class="col-md-4">
                <label class="form-label">Hero Subtitle</label>
                <input type="text" class="form-control" name="hero_subtitle" value="{{ old('hero_subtitle', $dayItem->hero_subtitle ?? '') }}" placeholder="City intro / short text">
            </div>

            <div class="col-md-8">
                <label class="form-label">Hero Image Path / URL</label>
                <input type="text" class="form-control" name="hero_image" value="{{ old('hero_image', $dayItem->hero_image ?? '') }}" placeholder="storage path or full image URL">
            </div>

            <div class="col-md-2">
                <label class="form-label">Status</label>
                <select name="is_active" class="form-select">
                    <option value="1" @selected((string)old('is_active', $dayItem->is_active ?? 1) === '1')>Active</option>
                    <option value="0" @selected((string)old('is_active', $dayItem->is_active ?? 1) === '0')>Inactive</option>
                </select>
            </div>

            <div class="col-md-2">
                <label class="form-label">Sort Order</label>
                <input type="number" min="0" class="form-control" name="sort_order" value="{{ old('sort_order', $dayItem->sort_order ?? 0) }}">
            </div>
        </div>
    </div>
</div>