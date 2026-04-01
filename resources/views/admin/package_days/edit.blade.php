@extends('admin.layouts.app')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <div class="fw-bold fs-4">Edit Package Day</div>
        <div class="text-muted small">{{ $package->title }} — Day {{ $day->day_no }}</div>
    </div>

    <div class="d-flex gap-2">
        <a href="{{ route('admin.packages.days.sections.create', [$package->id, $day->id]) }}" class="btn btn-outline-info">
            <i class="bi bi-plus-lg me-1"></i> Add Section
        </a>
        <a href="{{ route('admin.packages.days.index', $package->id) }}" class="btn btn-outline-dark">
            <i class="bi bi-arrow-left me-1"></i> Back
        </a>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success rounded-4">{{ session('success') }}</div>
@endif

@if($errors->any())
    <div class="alert alert-danger rounded-4">
        <ul class="mb-0 ps-3">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ route('admin.packages.days.update', [$package->id, $day->id]) }}">
    @csrf
    @method('PUT')
    @include('admin.package_days._form', ['day' => $day])

    <div class="d-flex gap-2 mt-4 mb-4">
        <button class="btn btn-primary px-4">Update Day</button>
        <a href="{{ route('admin.packages.days.index', $package->id) }}" class="btn btn-light border px-4">Cancel</a>
    </div>
</form>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="mb-0">Day Sections</h5>
            <a href="{{ route('admin.packages.days.sections.create', [$package->id, $day->id]) }}" class="btn btn-sm btn-primary">Add Section</a>
        </div>

        @forelse($day->sections as $section)
            <div class="border rounded-4 p-3 mb-3">
                <div class="d-flex justify-content-between align-items-start gap-3">
                    <div>
                        <div class="fw-semibold text-capitalize">
                            {{ str_replace('_', ' ', $section->section_type) }}
                        </div>
                        <div class="text-muted small">{{ $section->title ?: 'No title' }}</div>
                        <div class="small text-muted">Sort: {{ $section->sort_order }}</div>
                    </div>

                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.packages.days.sections.edit', [$package->id, $day->id, $section->id]) }}" class="btn btn-sm btn-outline-primary">Edit</a>

                        <form method="POST" action="{{ route('admin.packages.days.sections.destroy', [$package->id, $day->id, $section->id]) }}" onsubmit="return confirm('Delete this section?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Delete</button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="alert alert-warning rounded-4 mb-0">No sections added for this day yet.</div>
        @endforelse
    </div>
</div>
@endsection