@extends('admin.layouts.app')
@section('content')
<div class="fw-bold fs-4 mb-3">Edit Destination</div>
<form method="POST" action="{{ route('admin.destinations.update', $item->id) }}" enctype="multipart/form-data">
  @csrf
  @method('PUT')
  @include('admin.destinations._form')
</form>
@endsection