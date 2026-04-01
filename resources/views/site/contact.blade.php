@extends('site.layouts.app')

@section('content')
<section class="py-4 bg-soft border-bottom">
  <div class="container">
    <h1 class="h3 mb-1">Contact Us</h1>
    <div class="text-muted">We reply fast • 24×7 trip support</div>
  </div>
</section>

<section class="py-5">
  <div class="container">
    @if(session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="row g-4">
      <div class="col-lg-6">
        <div class="card-soft p-4">
          <form method="POST" action="{{ route('contact.store') }}">
            @csrf
            <div class="mb-3">
              <label class="form-label">Name *</label>
              <input class="form-control" name="name" value="{{ old('name') }}" required>
              @error('name')<div class="text-danger small">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
              <label class="form-label">Phone *</label>
              <input class="form-control" name="phone" value="{{ old('phone') }}" required>
              @error('phone')<div class="text-danger small">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
              <label class="form-label">Email</label>
              <input class="form-control" name="email" value="{{ old('email') }}">
              @error('email')<div class="text-danger small">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
              <label class="form-label">Message</label>
              <textarea class="form-control" rows="4" name="message">{{ old('message') }}</textarea>
              @error('message')<div class="text-danger small">{{ $message }}</div>@enderror
            </div>
            <button class="btn btn-primary btn-lg w-100">Send Enquiry</button>
          </form>
        </div>
      </div>

      <div class="col-lg-6">
        <div class="card-soft p-4 h-100">
          <div class="fw-semibold mb-2">Support</div>
          <div class="text-muted small mb-3">Call or email us anytime.</div>
          @if($settings->contact_phone)<div class="mb-2"><i class="bi bi-telephone"></i> {{ $settings->contact_phone }}</div>@endif
          @if($settings->contact_email)<div class="mb-2"><i class="bi bi-envelope"></i> {{ $settings->contact_email }}</div>@endif
          @if($settings->contact_address)<div class="mb-2"><i class="bi bi-geo-alt"></i> {{ $settings->contact_address }}</div>@endif
        </div>
      </div>
    </div>
  </div>
</section>
@endsection
