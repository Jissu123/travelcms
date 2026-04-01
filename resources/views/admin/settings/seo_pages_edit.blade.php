@extends('admin.layouts.app')
@section('content')
<div class="fw-bold fs-4 mb-3">Edit Page SEO</div>
<form method="POST" action="{{ route('admin.settings.seo.pages.update',$item->id) }}" enctype="multipart/form-data">
  @csrf
  @include('admin.settings.seo_pages_form')
</form>
@endsection
