@extends('layouts.site')
@section('title','Login - TravelCMS')

@section('content')
<div class="container py-5" style="max-width:520px">
  <div class="bg-white p-4 rounded-4 card-soft">
    <div class="d-flex align-items-center justify-content-between">
      <div class="fw-bold fs-4">Admin Login</div>
      <a class="text-decoration-none" href="{{ route('home') }}">Back</a>
    </div>

    @if($errors->any())
      <div class="alert alert-danger mt-3">
        {{ $errors->first() }}
      </div>
    @endif

    <form class="mt-3" method="POST" action="{{ route('login.post') }}">
      @csrf
      <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" class="form-control" name="email" value="{{ old('email') }}" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Password</label>
        <input type="password" class="form-control" name="password" required>
      </div>
      <div class="form-check mb-3">
        <input class="form-check-input" type="checkbox" name="remember" id="remember" value="1">
        <label class="form-check-label" for="remember">Remember me</label>
      </div>
      <button class="btn btn-dark w-100">Login</button>
      <div class="text-muted small mt-3">Default: admin@travelcms.test / Admin@12345</div>
    </form>
  </div>
</div>
@endsection
