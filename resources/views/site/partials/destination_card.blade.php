@php
  use Illuminate\Support\Facades\Storage;
  $img = $d->image_path ? Storage::url($d->image_path) : asset('assets/img/placeholder-destination.svg');
  $price = $d->starting_price ? number_format($d->starting_price) : null;
@endphp

<div class="dest-card card-soft overflow-hidden h-100">
  <div class="dest-img" style="height:170px;background-image:url('{{ $img }}');background-size:cover;background-position:center"></div>
  <div class="p-3">
    <div class="fw-semibold">{{ $d->name }}</div>
    <div class="small text-muted mb-2">@if($price) Starting @ ₹{{ $price }} @endif</div>
    <a href="{{ route('destinations.show',$d->slug) }}" class="btn btn-sm btn-outline-primary w-100">View Packages</a>
  </div>
</div>
