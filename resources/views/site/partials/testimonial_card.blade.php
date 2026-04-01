@php
  use Illuminate\Support\Facades\Storage;
  $img = $t->photo_path ? Storage::url($t->photo_path) : asset('assets/img/user.svg');
@endphp

<div class="card-soft p-4 h-100">
  <div class="d-flex align-items-center gap-3 mb-3">
    <img src="{{ $img }}" class="rounded-circle" style="width:44px;height:44px;object-fit:cover" alt="{{ $t->name }}">
    <div class="flex-grow-1">
      <div class="fw-semibold">{{ $t->name }}</div>
      <div class="text-warning small">
        @for($i=1;$i<=5;$i++)
          <i class="bi {{ $i <= $t->rating ? 'bi-star-fill' : 'bi-star' }}"></i>
        @endfor
      </div>
    </div>
  </div>
  <div class="text-muted">{{ $t->review }}</div>
</div>
