@extends('admin.layouts.app')
@section('content')
<div class="fw-bold fs-4 mb-3">Edit Why Choose Item</div>
<form method="POST" action="{{ route('admin.why-choose.update',$item->id) }}">
  @csrf @method('PUT')
  @include('admin.why_choose._form')
</form>
@endsection
