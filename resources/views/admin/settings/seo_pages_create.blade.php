@extends('admin.layouts.app')
@section('content')
<div class="fw-bold fs-4 mb-3">Add Page SEO</div>
<form method="POST" action="{{ route('admin.settings.seo.pages.store') }}" enctype="multipart/form-data">
  @csrf
  @include('admin.settings.seo_pages_form')
</form>
@endsection
