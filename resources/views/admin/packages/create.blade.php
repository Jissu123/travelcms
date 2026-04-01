@extends('admin.layouts.app')

@section('content')
<style>
    .pkg-admin-workspace .nav-pills .nav-link{
        border-radius: 14px;
        padding: 10px 16px;
        font-weight: 700;
        color: #475467;
        background: #f5f7fa;
    }
    .pkg-admin-workspace .nav-pills .nav-link.active{
        background: #0d6efd;
        color: #fff;
    }
    .pkg-admin-card{
        border: 0;
        border-radius: 22px;
        box-shadow: 0 10px 28px rgba(15,23,42,.06);
        background: #fff;
    }
</style>

<div class="pkg-admin-workspace">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
        <div>
            <div class="fw-bold fs-3">Create Package</div>
            <div class="text-muted small">Save basic package first, then Gallery / Days / Sections unlock ho jayenge.</div>
        </div>

        <a class="btn btn-outline-dark" href="{{ route('admin.packages.index') }}">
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

    <ul class="nav nav-pills gap-2 mb-4">
        <li class="nav-item"><button class="nav-link active" type="button">Basic Details</button></li>
        <li class="nav-item"><button class="nav-link disabled" type="button">Gallery</button></li>
        <li class="nav-item"><button class="nav-link disabled" type="button">Days</button></li>
        <li class="nav-item"><button class="nav-link disabled" type="button">Pricing</button></li>
        <li class="nav-item"><button class="nav-link disabled" type="button">Payment</button></li>
        <li class="nav-item"><button class="nav-link disabled" type="button">Preview</button></li>
    </ul>

    <form action="{{ route('admin.packages.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="pkg-admin-card p-4">
            @include('admin.packages._form', ['package' => $item, 'destinations' => $destinations])
        </div>

        <div class="d-flex gap-2 mt-4">
            <button class="btn btn-primary btn-lg px-4">Save Package</button>
            <a href="{{ route('admin.packages.index') }}" class="btn btn-light border btn-lg px-4">Cancel</a>
        </div>
    </form>
</div>
@endsection