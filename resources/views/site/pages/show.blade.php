@extends('site.layouts.app')

@section('title', $page->page_title ?: $page->label)

@section('content')
<section class="py-3">
  <div class="container">
    <div class="mb-4">
      <h1 class="fw-bold">{{ $page->page_title ?: $page->label }}</h1>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
      <div class="card-body">
        {!! $page->page_content !!}
      </div>
    </div>
  </div>
</section>
@endsection