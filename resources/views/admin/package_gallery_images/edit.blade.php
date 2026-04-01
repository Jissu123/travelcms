@extends('admin.layouts.app')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <div class="fw-bold fs-4">Edit Gallery Image</div>
        <div class="text-muted small">{{ $package->title }}</div>
    </div>

    <a href="{{ route('admin.packages.gallery.index', $package->id) }}" class="btn btn-outline-dark">
        <i class="bi bi-arrow-left me-1"></i> Back
    </a>
</div>

@if($errors->any())
    <div class="alert alert-danger rounded-4">
        <ul class="mb-0 ps-3">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ route('admin.packages.gallery.update', [$package->id, $image->id]) }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    @include('admin.package_gallery_images._form', ['image' => $image])

    <div class="d-flex gap-2 mt-4">
        <button class="btn btn-primary px-4">Update Image</button>
        <a href="{{ route('admin.packages.gallery.index', $package->id) }}" class="btn btn-light border px-4">Cancel</a>
    </div>
</form>
@endsection