@php
    use Illuminate\Support\Facades\Storage;
    use Illuminate\Support\Str;

    $imageItem = $item ?? $image ?? null;

    $previewImage = null;
    if ($imageItem && !empty($imageItem->image_path)) {
        $previewImage = Str::startsWith($imageItem->image_path, ['http://', 'https://', '//'])
            ? $imageItem->image_path
            : Storage::url($imageItem->image_path);
    }
@endphp

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-4">
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label">Category</label>
                <select name="category" class="form-select" required>
                    @php $selectedCategory = old('category', $imageItem->category ?? 'destination'); @endphp
                    <option value="destination" @selected($selectedCategory === 'destination')>Destination</option>
                    <option value="stay" @selected($selectedCategory === 'stay')>Stay</option>
                    <option value="activity" @selected($selectedCategory === 'activity')>Activity</option>
                    <option value="sightseeing" @selected($selectedCategory === 'sightseeing')>Sightseeing</option>
                    <option value="other" @selected($selectedCategory === 'other')>Other</option>
                </select>
            </div>

            <div class="col-md-4">
                <label class="form-label">City Name</label>
                <input type="text" class="form-control" name="city_name" value="{{ old('city_name', $imageItem->city_name ?? '') }}" placeholder="Reykjavik / Akureyri">
            </div>

            <div class="col-md-4">
                <label class="form-label">Title</label>
                <input type="text" class="form-control" name="title" value="{{ old('title', $imageItem->title ?? '') }}" placeholder="Northern Lights / Hotel Exterior">
            </div>

            <div class="col-12">
                <label class="form-label">Caption</label>
                <textarea class="form-control" name="caption" rows="3">{{ old('caption', $imageItem->caption ?? '') }}</textarea>
            </div>

            <div class="col-md-6">
                <label class="form-label">{{ isset($image) ? 'Replace Image' : 'Upload Image' }}</label>
                <input type="file" class="form-control" name="image_file" {{ isset($image) ? '' : 'required' }} accept=".jpg,.jpeg,.png,.webp">
            </div>

            <div class="col-md-2">
                <label class="form-label">Cover Image</label>
                <select name="is_cover" class="form-select">
                    <option value="0" @selected((string)old('is_cover', $imageItem->is_cover ?? 0) === '0')>No</option>
                    <option value="1" @selected((string)old('is_cover', $imageItem->is_cover ?? 0) === '1')>Yes</option>
                </select>
            </div>

            <div class="col-md-2">
                <label class="form-label">Status</label>
                <select name="is_active" class="form-select">
                    <option value="1" @selected((string)old('is_active', $imageItem->is_active ?? 1) === '1')>Active</option>
                    <option value="0" @selected((string)old('is_active', $imageItem->is_active ?? 1) === '0')>Inactive</option>
                </select>
            </div>

            <div class="col-md-2">
                <label class="form-label">Sort Order</label>
                <input type="number" min="0" class="form-control" name="sort_order" value="{{ old('sort_order', $imageItem->sort_order ?? 0) }}">
            </div>

            @if($previewImage)
                <div class="col-12">
                    <label class="form-label">Current Image</label>
                    <div>
                        <img src="{{ $previewImage }}" alt="Preview" style="max-width:280px;height:180px;object-fit:cover;border-radius:16px;">
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>