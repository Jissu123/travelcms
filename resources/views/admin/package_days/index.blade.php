@extends('admin.layouts.app')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <div class="fw-bold fs-4">Package Days</div>
        <div class="text-muted small">{{ $package->title }} — day wise builder</div>
    </div>

    <div class="d-flex gap-2">
        <a href="{{ route('admin.packages.edit', $package->id) }}" class="btn btn-outline-dark">
            <i class="bi bi-arrow-left me-1"></i> Back to Package
        </a>
        <a href="{{ route('admin.packages.days.create', $package->id) }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i> Add Day
        </a>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success rounded-4">{{ session('success') }}</div>
@endif

<div class="row g-4">
    @forelse($items as $day)
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start gap-3 mb-3">
                        <div>
                            <span class="badge text-bg-primary mb-2">Day {{ $day->day_no }}</span>
                            <h5 class="mb-1">{{ $day->day_title ?: ('Day '.$day->day_no) }}</h5>
                            <div class="text-muted small">{{ $day->city_name ?: '-' }}</div>
                        </div>

                        <div class="text-end">
                            @if($day->is_active)
                                <span class="badge text-bg-success">Active</span>
                            @else
                                <span class="badge text-bg-secondary">Inactive</span>
                            @endif
                        </div>
                    </div>

                    <div class="small text-muted mb-3">
                        Sections: {{ $day->sections->count() }} <br>
                        Sort Order: {{ $day->sort_order }}
                    </div>

                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('admin.packages.days.edit', [$package->id, $day->id]) }}" class="btn btn-sm btn-primary">Edit Day</a>
                        <a href="{{ route('admin.packages.days.sections.create', [$package->id, $day->id]) }}" class="btn btn-sm btn-outline-info">Add Section</a>

                        <form method="POST" action="{{ route('admin.packages.days.destroy', [$package->id, $day->id]) }}" onsubmit="return confirm('Delete this day?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Delete</button>
                        </form>
                    </div>

                    @if($day->sections->count())
                        <hr>
                        <div class="small">
                            @foreach($day->sections as $section)
                                <div class="d-flex justify-content-between align-items-center border rounded-3 px-3 py-2 mb-2">
                                    <div>
                                        <div class="fw-semibold text-capitalize">{{ str_replace('_', ' ', $section->section_type) }}</div>
                                        <div class="text-muted small">{{ $section->title ?: 'No title' }}</div>
                                    </div>
                                    <a href="{{ route('admin.packages.days.sections.edit', [$package->id, $day->id, $section->id]) }}" class="btn btn-sm btn-light border">Edit</a>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="alert alert-warning rounded-4">No days created yet.</div>
        </div>
    @endforelse
</div>
@endsection