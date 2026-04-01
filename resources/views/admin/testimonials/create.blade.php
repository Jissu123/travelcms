@extends('admin.layouts.app')
@section('content')
<div class="fw-bold fs-4 mb-3">Add Testimonial</div>
<form method="POST" action="{{ route('admin.testimonials.store') }}" enctype="multipart/form-data">
  @csrf
  @include('admin.testimonials._form')
</form>
@endsection
