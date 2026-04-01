@extends('admin.layouts.app')

@section('content')
<div class="fw-bold fs-4 mb-3">Add Menu Item</div>

<form method="POST" action="{{ route('admin.nav-items.store') }}">
  @csrf
  @include('admin.nav_items._form')
</form>
@endsection