@extends('admin.layouts.app')
@section('content')
<div class="fw-bold fs-4 mb-3">Edit Testimonial</div>
<form method="POST" action="{{ route('admin.testimonials.update',$item->id) }}" enctype="multipart/form-data">
  @csrf @method('PUT')
  @include('admin.testimonials._form')
</form>
@endsection
