@php
    use Illuminate\Support\Facades\Storage;
    use Illuminate\Support\Str;
@endphp

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h4 class="mb-1">Gallery Manager</h4>
        <div class="text-muted small">Hero / Destination / Stay / Activity / Sightseeing / Other</div>
    </div>

    <button type="button"
            class="btn btn-primary js-open-workspace-modal"
            data-url="{{ route('admin.packages.workspace.gallery.create', $package->id) }}">
        <i class="bi bi-plus-lg me-1"></i> Add Media
    </button>
</div>

<div class="row g-3">
    @forelse($package->galleryImages as $img)
        @php
            $fileUrl = Str::startsWith($img->image_path, ['http://', 'https://', '//'])
                ? $img->image_path
                : Storage::url($img->image_path);

            $posterUrl = !empty($img->poster_path)
                ? (Str::startsWith($img->poster_path, ['http://', 'https://', '//']) ? $img->poster_path : Storage::url($img->poster_path))
                : $fileUrl;
        @endphp

        <div class="col-md-6 col-xl-4">
            <div class="pkg-stat-card">
                @if(($img->media_type ?? 'image') === 'video')
                    <video class="pkg-mini-thumb mb-3" muted playsinline poster="{{ $posterUrl }}">
                        <source src="{{ $fileUrl }}">
                    </video>
                @else
                    <img src="{{ $fileUrl }}" class="pkg-mini-thumb mb-3" alt="{{ $img->title }}">
                @endif

                <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                    <div class="fw-semibold">{{ $img->title ?: 'Untitled Media' }}</div>
                    <span class="badge text-bg-light border text-capitalize">{{ $img->category }}</span>
                </div>

                <div class="small text-muted">
                    {{ $img->media_type ?? 'image' }}
                    @if($img->city_name) • {{ $img->city_name }} @endif
                    @if($img->is_cover) • Cover @endif
                    • Sort {{ $img->sort_order }}
                </div>

                <div class="d-flex gap-2 mt-3 flex-wrap">
                    <button type="button"
                            class="btn btn-sm btn-outline-primary js-open-workspace-modal"
                            data-url="{{ route('admin.packages.workspace.gallery.edit', [$package->id, $img->id]) }}">
                        Edit
                    </button>

                    <button type="button"
                            class="btn btn-sm btn-outline-danger js-workspace-delete"
                            data-url="{{ route('admin.packages.workspace.gallery.destroy', [$package->id, $img->id]) }}"
                            data-refresh-url="{{ route('admin.packages.workspace.gallery.list', $package->id) }}"
                            data-confirm="Delete this gallery media?">
                        Delete
                    </button>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="alert alert-warning rounded-4 mb-0">No gallery media added yet.</div>
        </div>
    @endforelse
</div>