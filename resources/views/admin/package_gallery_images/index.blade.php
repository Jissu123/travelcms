@extends('admin.layouts.app')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <div class="fw-bold fs-4">Package Gallery</div>
        <div class="text-muted small">{{ $package->title }} — category wise images</div>
    </div>

    <div class="d-flex gap-2">
        <a href="{{ route('admin.packages.edit', $package->id) }}" class="btn btn-outline-dark">
            <i class="bi bi-arrow-left me-1"></i> Back to Package
        </a>
        <a href="{{ route('admin.packages.gallery.create', $package->id) }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i> Add Image
        </a>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success rounded-4">{{ session('success') }}</div>
@endif

<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th style="width:90px;">Image</th>
                    <th>Title</th>
                    <th>Category</th>
                    <th>City</th>
                    <th>Cover</th>
                    <th>Status</th>
                    <th>Sort</th>
                    <th style="width:220px;">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($items as $image)
                    @php
                        $imgUrl = \Illuminate\Support\Str::startsWith($image->image_path, ['http://', 'https://', '//'])
                            ? $image->image_path
                            : \Illuminate\Support\Facades\Storage::url($image->image_path);
                    @endphp
                    <tr>
                        <td>
                            <img src="{{ $imgUrl }}" alt="{{ $image->title }}" style="width:68px;height:54px;object-fit:cover;border-radius:10px;">
                        </td>
                        <td>
                            <div class="fw-semibold">{{ $image->title ?: 'Untitled Image' }}</div>
                            @if($image->caption)
                                <div class="small text-muted text-truncate" style="max-width:280px;">{{ $image->caption }}</div>
                            @endif
                        </td>
                        <td>
                            <span class="badge text-bg-light border text-capitalize">{{ $image->category }}</span>
                        </td>
                        <td>{{ $image->city_name ?: '-' }}</td>
                        <td>
                            @if($image->is_cover)
                                <span class="badge text-bg-primary">Yes</span>
                            @else
                                <span class="badge text-bg-light border">No</span>
                            @endif
                        </td>
                        <td>
                            @if($image->is_active)
                                <span class="badge text-bg-success">Active</span>
                            @else
                                <span class="badge text-bg-secondary">Inactive</span>
                            @endif
                        </td>
                        <td>{{ $image->sort_order }}</td>
                        <td>
                            <div class="d-flex gap-2 flex-wrap">
                                <a href="{{ route('admin.packages.gallery.edit', [$package->id, $image->id]) }}" class="btn btn-sm btn-primary">Edit</a>

                                <form method="POST" action="{{ route('admin.packages.gallery.destroy', [$package->id, $image->id]) }}" onsubmit="return confirm('Delete this image?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-5 text-muted">No gallery images added yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection