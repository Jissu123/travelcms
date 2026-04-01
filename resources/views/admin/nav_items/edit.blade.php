@extends('admin.layouts.app')

@section('content')
<div class="fw-bold fs-4 mb-3">Edit Menu Item</div>

<form method="POST" action="{{ route('admin.nav-items.update', $item->id) }}">
  @csrf
  @method('PUT')
  @include('admin.nav_items._form')
</form>
@endsection