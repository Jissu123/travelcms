@extends('admin.layouts.app')

@section('content')

<div class="container py-4">
    <h3>Add Offer</h3>

    <form method="POST" enctype="multipart/form-data" action="{{ route('admin.offers.store') }}">
        @csrf

        <input type="text" name="title" class="form-control mb-2" placeholder="Title">

        <textarea name="description" class="form-control mb-2" placeholder="Description"></textarea>

        <input type="file" name="image" class="form-control mb-2">

        <label>Start Date</label>
        <input type="date" name="start_date" class="form-control mb-2">

        <label>End Date</label>
        <input type="date" name="end_date" class="form-control mb-2">

        <select name="is_active" class="form-control mb-2">
            <option value="1">Active</option>
            <option value="0">Inactive</option>
        </select>

        <button class="btn btn-success">Save</button>

    </form>
</div>

@endsection