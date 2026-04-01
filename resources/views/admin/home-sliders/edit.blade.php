@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">

    <div class="d-flex align-items-center justify-content-between mb-3">
        <div>
            <h2 class="mb-0">Edit Slider</h2>
            <div class="text-muted small">Update homepage hero slider</div>
        </div>
        <a href="{{ route('admin.home-sliders.index') }}" class="btn btn-light border">Back</a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <div class="fw-semibold mb-2">Please fix the errors:</div>
            <ul class="mb-0">
                @foreach ($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('admin.home-sliders.update', $slider->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row g-3">
            <div class="col-12 col-lg-7">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Heading <span class="text-danger">*</span></label>
                            <input type="text"
                                   name="heading"
                                   class="form-control form-control-lg"
                                   value="{{ old('heading', $slider->display_title ?? '') }}"
                                   >
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Subtitle</label>
                            <input type="text"
                                   name="subtitle"
                                   class="form-control"
                                   value="{{ old('subtitle', $slider->display_subtitle ?? '') }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Slider Variant <span class="text-danger">*</span></label>
                            <select name="variant" class="form-select" required>
                                <option value="circle" {{ old('variant', $slider->display_variant ?? 'circle') === 'circle' ? 'selected' : '' }}>
                                    Circle Slider
                                </option>
                                <option value="one_big_picture" {{ old('variant', $slider->display_variant ?? 'circle') === 'one_big_picture' ? 'selected' : '' }}>
                                    One Big Picture
                                </option>
                            </select>
                            <small class="text-muted d-block mt-1">
                                Homepage hero par isi style me slider show hoga.
                            </small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Sort Order</label>
                            <input type="number"
                                   name="sort_order"
                                   class="form-control"
                                   value="{{ old('sort_order', $slider->display_sort ?? 0) }}">
                        </div>

                        <div class="form-check">
                            <input class="form-check-input"
                                   type="checkbox"
                                   id="is_active"
                                   name="is_active"
                                   value="1"
                                   {{ old('is_active', $slider->display_active ?? 1) ? 'checked' : '' }}>
                            <label class="form-check-label fw-semibold" for="is_active">
                                Active
                            </label>
                        </div>

                    </div>
                </div>
            </div>

            <div class="col-12 col-lg-5">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <label class="form-label fw-semibold">Image</label>

                        @if(!empty($slider->display_image_url))
                            <div class="mb-3">
                                <img src="{{ $slider->display_image_url }}"
                                     alt="slider"
                                     style="width:100%;height:220px;object-fit:cover;border-radius:14px;">
                            </div>
                        @else
                            <div class="mb-3 bg-light border rounded d-flex align-items-center justify-content-center"
                                 style="width:100%;height:220px;">
                                <span class="text-muted">No image</span>
                            </div>
                        @endif

                        <input type="file"
                               name="image"
                               class="form-control"
                               accept=".jpg,.jpeg,.png,.webp,.avif,.gif,.bmp,.svg">

                        <div class="d-grid mt-3">
                            <button class="btn btn-primary btn-lg" type="submit">Save</button>
                        </div>

                        <div class="d-grid mt-2">
                            <a href="{{ route('admin.home-sliders.index') }}" class="btn btn-outline-secondary">Back</a>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </form>

</div>
@endsection