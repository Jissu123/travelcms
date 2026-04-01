@extends('admin.layouts.app')

@section('content')
<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
    <div>
        <div class="fw-bold fs-4">Packages</div>
        <div class="text-muted small">Add / Edit / Delete / View package detail pages</div>
    </div>
    <a class="btn btn-primary" href="{{ route('admin.packages.create') }}">
        <i class="bi bi-plus-lg me-1"></i> Add New
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success rounded-4">{{ session('success') }}</div>
@endif

<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th style="min-width: 260px;">Package</th>
                        <th>Destination</th>
                        <th>Badge</th>
                        <th>Duration</th>
                        <th>Price</th>
                        <th>Sort</th>
                        <th>Status</th>
                        <th style="min-width: 240px;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($items as $package)
                        @php
                            $img = null;

                            if (!empty($package->image_path)) {
                                if (\Illuminate\Support\Str::startsWith($package->image_path, ['http://', 'https://', '//'])) {
                                    $img = $package->image_path;
                                } elseif (\Illuminate\Support\Str::startsWith($package->image_path, ['assets/', 'images/', 'img/'])) {
                                    $img = asset($package->image_path);
                                } else {
                                    $img = \Illuminate\Support\Facades\Storage::url($package->image_path);
                                }
                            }

                            $finalDuration = $package->duration_text;

                            if (empty($finalDuration)) {
                                $days = $package->duration_days ?? $package->total_days ?? null;
                                $nights = $package->duration_nights ?? (($days && $days > 0) ? $days - 1 : null);

                                if ($days !== null && $nights !== null) {
                                    $finalDuration = $days . 'D/' . $nights . 'N';
                                }
                            }
                        @endphp

                        <tr>
                            <td>{{ $package->id }}</td>

                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <div class="flex-shrink-0">
                                        @if($img)
                                            <img src="{{ $img }}"
                                                 alt="{{ $package->title }}"
                                                 style="width: 86px; height: 62px; object-fit: cover; border-radius: 12px; border: 1px solid #e5e7eb;">
                                        @else
                                            <div class="d-flex align-items-center justify-content-center text-muted bg-light border"
                                                 style="width: 86px; height: 62px; border-radius: 12px;">
                                                <i class="bi bi-image"></i>
                                            </div>
                                        @endif
                                    </div>

                                    <div>
                                        <div class="fw-semibold">{{ $package->title }}</div>
                                        <div class="small text-muted">{{ $package->slug }}</div>
                                    </div>
                                </div>
                            </td>

                            <td>{{ $package->destination->name ?? '-' }}</td>

                            <td>
                                @if(!empty($package->badge_text))
                                    <span class="badge bg-warning text-dark">{{ $package->badge_text }}</span>
                                @else
                                    <span class="text-muted small">-</span>
                                @endif
                            </td>

                            <td>{{ $finalDuration ?? '-' }}</td>

                            <td>
                                <div class="fw-semibold">₹{{ number_format((float)($package->offer_price ?? 0), 0) }}</div>

                                @if(!empty($package->actual_price) && $package->actual_price > $package->offer_price)
                                    <div class="small text-muted text-decoration-line-through">
                                        ₹{{ number_format((float)$package->actual_price, 0) }}
                                    </div>
                                @endif
                            </td>

                            <td>{{ $package->sort_order ?? 0 }}</td>

                            <td>
                                @if($package->is_active)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-secondary">Inactive</span>
                                @endif
                            </td>

                            <td>
                                <div class="d-flex flex-wrap gap-2">
                                    <a href="{{ route('admin.packages.edit', $package->id) }}" class="btn btn-sm btn-primary">
                                        Workspace
                                    </a>

                                    @if(!empty($package->destination?->slug) && !empty($package->slug))
                                        <a href="{{ route('packages.show', ['destinationSlug' => $package->destination->slug, 'packageSlug' => $package->slug]) }}"
                                        class="btn btn-sm btn-outline-info"
                                        target="_blank">
                                            View
                                        </a>
                                    @endif

                                    <form action="{{ route('admin.packages.destroy', $package->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Delete this package?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-4 text-muted">No packages found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@if(method_exists($items, 'links'))
    <div class="mt-3">{{ $items->links() }}</div>
@endif
@endsection