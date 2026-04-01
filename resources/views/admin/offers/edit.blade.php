@extends('admin.layouts.app')

@section('content')

<div class="container py-4">
    <h3>Edit Offer</h3>

    <form method="POST" enctype="multipart/form-data" action="{{ route('admin.offers.update',$offer->id) }}">
        @csrf @method('PUT')

        <input type="text" name="title" value="{{ $offer->title }}" class="form-control mb-2">

        <textarea name="description" class="form-control mb-2">{{ $offer->description }}</textarea>

        <img src="{{ asset('storage/'.$offer->image) }}" width="120" class="mb-2">

        <input type="file" name="image" class="form-control mb-2">

        <input type="date" name="start_date" value="{{ $offer->start_date }}" class="form-control mb-2">

        <input type="date" name="end_date" value="{{ $offer->end_date }}" class="form-control mb-2">

        <select name="is_active" class="form-control mb-2">
            <option value="1" {{ $offer->is_active ? 'selected':'' }}>Active</option>
            <option value="0" {{ !$offer->is_active ? 'selected':'' }}>Inactive</option>
        </select>

        <button class="btn btn-primary">Update</button>

    </form>
</div>

@endsection