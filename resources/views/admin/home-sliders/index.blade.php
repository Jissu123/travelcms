@extends('admin.layouts.app')

@section('content')

@php
    $currentVariant = collect($sliders)->first()->display_variant ?? 'circle';
@endphp

<div class="alert alert-info">
    Current Hero Variant:
    <strong>{{ $currentVariant === 'one_big_picture' ? 'One Big Picture' : 'Circle Slider' }}</strong>
</div>
<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
    <div>
        <div class="fw-bold fs-4">Homepage Sliders</div>
        <div class="text-muted small">Manage hero slides</div>
    </div>
    <a class="btn btn-primary" href="{{ route('admin.home-sliders.create') }}">
        <i class="bi bi-plus"></i> Add New
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card border-0 shadow-sm rounded-4">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Image</th>
                    <th>Title</th>
                    <th>Subtitle</th>
                    <th>Variant</th>
                    <th>Sort</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($sliders as $it)
                    <tr>
                        <td>#{{ $it->id }}</td>

                        <td>
                            @if(!empty($it->display_image_url))
                                <img
                                    src="{{ $it->display_image_url }}"
                                    alt="{{ $it->display_title }}"
                                    style="width:100px;height:60px;object-fit:cover;border-radius:10px;"
                                >
                            @else
                                <span class="text-muted small">No image</span>
                            @endif
                        </td>

                        <td class="fw-semibold">{{ $it->display_title }}</td>
                        <td class="text-muted small">{{ $it->display_subtitle }}</td>

                        <td>
                            @if(($it->display_variant ?? 'circle') === 'one_big_picture')
                                <span class="badge bg-info text-dark">One Big Picture</span>
                            @else
                                <span class="badge bg-secondary">Circle</span>
                            @endif
                        </td>

                        <td>{{ $it->display_sort }}</td>

                        <td>
                            @if(($it->display_active ?? 0) == 1)
                                <span class="badge bg-success">Active</span>
                            @else
                                <span class="badge bg-secondary">Inactive</span>
                            @endif
                        </td>

                        <td class="text-end">
                            <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.home-sliders.edit', $it->id) }}">
                                Edit
                            </a>

                            <form
                                class="d-inline"
                                method="POST"
                                action="{{ route('admin.home-sliders.destroy', $it->id) }}"
                                onsubmit="return confirm('Delete this slider?')"
                            >
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted p-4">No records found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection