@extends('admin.layouts.app')
@section('content')
<div class="fw-bold fs-4 mb-3">Add Destination</div>
<form method="POST" action="{{ route('admin.destinations.store') }}" enctype="multipart/form-data">
  @csrf
  @include('admin.destinations._form')
</form>
@endsection