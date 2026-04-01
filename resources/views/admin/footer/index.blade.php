@extends('admin.layouts.app')

@section('content')
<div class="container-fluid py-4">

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0 ps-3">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row g-4">
        @foreach($sections as $section)
            <div class="col-12">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white">
                        <h4 class="mb-0">{{ $section->title }}</h4>
                    </div>

                    <div class="card-body">
                        <form action="{{ route('admin.footer.section.update', $section->id) }}" method="POST" class="row g-3 mb-4">
                            @csrf

                            <div class="col-md-3">
                                <label class="form-label">Title</label>
                                <input type="text" name="title" class="form-control" value="{{ $section->title }}" required>
                            </div>

                            <div class="col-md-3">
                                <label class="form-label">Key</label>
                                <input type="text" name="key" class="form-control" value="{{ $section->key }}" required>
                            </div>

                            <div class="col-md-2">
                                <label class="form-label">Sort Order</label>
                                <input type="number" name="sort_order" class="form-control" value="{{ $section->sort_order }}">
                            </div>

                            <div class="col-md-2 d-flex align-items-end">
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" name="is_active" value="1" {{ $section->is_active ? 'checked' : '' }}>
                                    <label class="form-check-label">Active</label>
                                </div>
                            </div>

                            <div class="col-md-2 d-flex align-items-end">
                                <button class="btn btn-primary w-100">Update Section</button>
                            </div>
                        </form>

                        <hr>

                        @forelse($section->links as $link)
                            <form action="{{ route('admin.footer.link.update', $link->id) }}" method="POST" class="row g-2 align-items-end mb-2">
                                @csrf

                                <div class="col-md-3">
                                    <label class="form-label">Label</label>
                                    <input type="text" name="label" class="form-control" value="{{ $link->label }}" required>
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label">URL</label>
                                    <input type="text" name="url" class="form-control" value="{{ $link->url }}" required>
                                </div>

                                <div class="col-md-2">
                                    <label class="form-label">Target</label>
                                    <select name="target" class="form-select">
                                        <option value="_self" {{ $link->target == '_self' ? 'selected' : '' }}>Same Tab</option>
                                        <option value="_blank" {{ $link->target == '_blank' ? 'selected' : '' }}>New Tab</option>
                                    </select>
                                </div>

                                <div class="col-md-1">
                                    <label class="form-label">Sort</label>
                                    <input type="number" name="sort_order" class="form-control" value="{{ $link->sort_order }}">
                                </div>

                                <div class="col-md-1">
                                    <div class="form-check mt-4">
                                        <input type="checkbox" class="form-check-input" name="is_active" value="1" {{ $link->is_active ? 'checked' : '' }}>
                                        <label class="form-check-label">On</label>
                                    </div>
                                </div>

                                <div class="col-md-1 d-grid">
                                    <button class="btn btn-success btn-sm">Save</button>
                                </div>
                            </form>

                            <form action="{{ route('admin.footer.link.delete', $link->id) }}" method="POST" class="mb-3" onsubmit="return confirm('Delete this link?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-outline-danger btn-sm">Delete</button>
                            </form>
                        @empty
                            <div class="text-muted mb-3">No links found.</div>
                        @endforelse

                        <hr>

                        <form action="{{ route('admin.footer.link.store', $section->id) }}" method="POST" class="row g-3">
                            @csrf

                            <div class="col-md-3">
                                <label class="form-label">Label</label>
                                <input type="text" name="label" class="form-control" placeholder="About us" required>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">URL</label>
                                <input type="text" name="url" class="form-control" placeholder="/about-us" required>
                            </div>

                            <div class="col-md-2">
                                <label class="form-label">Target</label>
                                <select name="target" class="form-select">
                                    <option value="_self">Same Tab</option>
                                    <option value="_blank">New Tab</option>
                                </select>
                            </div>

                            <div class="col-md-1">
                                <label class="form-label">Sort</label>
                                <input type="number" name="sort_order" class="form-control" value="0">
                            </div>

                            <div class="col-md-1 d-flex align-items-end">
                                <div class="form-check mb-2">
                                    <input type="checkbox" class="form-check-input" name="is_active" value="1" checked>
                                    <label class="form-check-label">On</label>
                                </div>
                            </div>

                            <div class="col-md-1 d-grid">
                                <button class="btn btn-dark">Add</button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection