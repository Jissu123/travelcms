@php
    use Illuminate\Support\Facades\Storage;
    use Illuminate\Support\Str;

    $isEdit = !empty($image->id);
    $action = $isEdit
        ? route('admin.packages.workspace.gallery.update', [$package->id, $image->id])
        : route('admin.packages.workspace.gallery.store', $package->id);

    $preview = null;
    if ($isEdit && !empty($image->image_path)) {
        $preview = Str::startsWith($image->image_path, ['http://', 'https://', '//'])
            ? $image->image_path
            : Storage::url($image->image_path);
    }

    $posterPreview = null;
    if ($isEdit && !empty($image->poster_path)) {
        $posterPreview = Str::startsWith($image->poster_path, ['http://', 'https://', '//'])
            ? $image->poster_path
            : Storage::url($image->poster_path);
    }
@endphp

<form class="js-workspace-form"
      method="POST"
      action="{{ $action }}"
      enctype="multipart/form-data"
      data-refresh-url="{{ route('admin.packages.workspace.gallery.list', $package->id) }}">
    @csrf

    <div class="row g-3">
        <div class="col-md-4">
            <label class="form-label">Category</label>
            <select name="category" class="form-select" required>
                @php $cat = old('category', $image->category ?? 'hero'); @endphp
                <option value="hero" @selected($cat === 'hero')>Hero / Main Slider</option>
                <option value="destination" @selected($cat === 'destination')>Destination</option>
                <option value="stay" @selected($cat === 'stay')>Stay</option>
                <option value="activity" @selected($cat === 'activity')>Activity</option>
                <option value="sightseeing" @selected($cat === 'sightseeing')>Sightseeing</option>
                <option value="other" @selected($cat === 'other')>Other</option>
            </select>
        </div>

        <div class="col-md-4">
            <label class="form-label">Media Type</label>
            <select name="media_type" class="form-select" required>
                @php $mediaType = old('media_type', $image->media_type ?? 'image'); @endphp
                <option value="image" @selected($mediaType === 'image')>Image</option>
                <option value="video" @selected($mediaType === 'video')>Video</option>
            </select>
        </div>

        <div class="col-md-4">
            <label class="form-label">City</label>
            <input type="text" class="form-control" name="city_name" value="{{ old('city_name', $image->city_name ?? '') }}">
        </div>

        <div class="col-md-6">
            <label class="form-label">Title</label>
            <input type="text" class="form-control" name="title" value="{{ old('title', $image->title ?? '') }}">
        </div>

        <div class="col-md-6">
            <label class="form-label">Caption</label>
            <input type="text" class="form-control" name="caption" value="{{ old('caption', $image->caption ?? '') }}">
        </div>

        <div class="col-md-6">
            <label class="form-label">{{ $isEdit ? 'Replace Media' : 'Upload Media' }}</label>
            <input type="file" class="form-control" name="media_file" {{ $isEdit ? '' : 'required' }} accept=".jpg,.jpeg,.png,.webp,.mp4,.mov,.webm">
        </div>

        <div class="col-md-6">
            <label class="form-label">Video Poster (optional)</label>
            <input type="file" class="form-control" name="poster_file" accept=".jpg,.jpeg,.png,.webp">
        </div>

        <div class="col-md-2">
            <label class="form-label">Cover</label>
            <select class="form-select" name="is_cover">
                <option value="0" @selected((string)old('is_cover', $image->is_cover ?? 0) === '0')>No</option>
                <option value="1" @selected((string)old('is_cover', $image->is_cover ?? 0) === '1')>Yes</option>
            </select>
        </div>

        <div class="col-md-2">
            <label class="form-label">Status</label>
            <select class="form-select" name="is_active">
                <option value="1" @selected((string)old('is_active', $image->is_active ?? 1) === '1')>Active</option>
                <option value="0" @selected((string)old('is_active', $image->is_active ?? 1) === '0')>Inactive</option>
            </select>
        </div>

        <div class="col-md-2">
            <label class="form-label">Sort</label>
            <input type="number" min="0" class="form-control" name="sort_order" value="{{ old('sort_order', $image->sort_order ?? 0) }}">
        </div>

        @if($preview)
            <div class="col-md-4">
                <label class="form-label">Current Media</label>
                @if(($image->media_type ?? 'image') === 'video')
                    <video controls style="max-width:100%;height:170px;border-radius:16px;">
                        <source src="{{ $preview }}">
                    </video>
                @else
                    <img src="{{ $preview }}" alt="Preview" style="max-width:100%;height:170px;object-fit:cover;border-radius:16px;">
                @endif
            </div>
        @endif

        @if($posterPreview)
            <div class="col-md-4">
                <label class="form-label">Current Poster</label>
                <img src="{{ $posterPreview }}" alt="Poster Preview" style="max-width:100%;height:170px;object-fit:cover;border-radius:16px;">
            </div>
        @endif
    </div>

    <div class="d-flex gap-2 mt-4">
        <button class="btn btn-primary">{{ $isEdit ? 'Update Media' : 'Save Media' }}</button>
        <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
    </div>
</form>