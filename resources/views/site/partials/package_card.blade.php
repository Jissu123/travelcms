@php
  use Illuminate\Support\Facades\Storage;
  $img = $p->image_path ? Storage::url($p->image_path) : asset('assets/img/placeholder-package.svg');
  $price = number_format($p->price);
@endphp

<div class="pkg-card card-soft overflow-hidden h-100">
  <div class="pkg-img" style="height:170px;background-image:url('{{ $img }}');background-size:cover;background-position:center"></div>
  <div class="p-3">
    <div class="fw-semibold mb-1">{{ $p->title }}</div>
    <div class="small text-muted mb-2">{{ $p->duration_nights }}N/{{ $p->duration_days }}D @if($p->destination) • {{ $p->destination->name }} @endif</div>
    <div class="d-flex align-items-center justify-content-between gap-2">
      <div class="fw-bold">₹{{ $price }}</div>
      <a class="btn btn-primary btn-sm" href="{{ route('packages.show',$p->slug) }}">Book Now</a>
    </div>
  </div>
</div>
