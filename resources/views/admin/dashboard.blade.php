@extends('admin.layouts.app')

@section('content')
<div class="row g-3">
  <div class="col-6 col-lg-3">
    <div class="stat-card">
      <div class="stat-icon"><i class="bi bi-receipt"></i></div>
      <div><div class="stat-label">Total Bookings</div><div class="stat-value">{{ $stats['bookings'] }}</div></div>
    </div>
  </div>
  <div class="col-6 col-lg-3">
    <div class="stat-card">
      <div class="stat-icon"><i class="bi bi-bag"></i></div>
      <div><div class="stat-label">Packages</div><div class="stat-value">{{ $stats['packages'] }}</div></div>
    </div>
  </div>
  <div class="col-6 col-lg-3">
    <div class="stat-card">
      <div class="stat-icon"><i class="bi bi-geo"></i></div>
      <div><div class="stat-label">Destinations</div><div class="stat-value">{{ $stats['destinations'] }}</div></div>
    </div>
  </div>
  <div class="col-6 col-lg-3">
    <div class="stat-card">
      <div class="stat-icon"><i class="bi bi-chat-quote"></i></div>
      <div><div class="stat-label">Testimonials</div><div class="stat-value">{{ $stats['testimonials'] }}</div></div>
    </div>
  </div>
</div>

<div class="row g-3 mt-1">
  <div class="col-lg-8">
    <div class="card border-0 shadow-sm rounded-4">
      <div class="card-body">
        <div class="d-flex align-items-center justify-content-between mb-2">
          <div class="fw-semibold">Bookings (Monthly)</div>
          <div class="small text-muted">Last 6 data points</div>
        </div>
        <canvas id="bookingChart" height="120"></canvas>
      </div>
    </div>
  </div>

  <div class="col-lg-4">
    <div class="card border-0 shadow-sm rounded-4">
      <div class="card-body">
        <div class="fw-semibold mb-2">Latest Enquiries</div>
        <div class="small text-muted mb-3">Recent contact submissions</div>

        <div class="vstack gap-2">
          @forelse($latestEnquiries as $e)
            <div class="p-2 rounded-3 bg-light border">
              <div class="fw-semibold">{{ $e->name }}</div>
              <div class="small text-muted">{{ $e->phone }} @if($e->email) • {{ $e->email }} @endif</div>
              @if($e->message)<div class="small mt-1">{{ \Illuminate\Support\Str::limit($e->message, 90) }}</div>@endif
            </div>
          @empty
            <div class="text-muted small">No enquiries yet.</div>
          @endforelse
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
  const chartData = @json($chart);
  const labels = chartData.map(x => x.ym);
  const totals = chartData.map(x => x.total);

  const ctx = document.getElementById('bookingChart');
  if (ctx) {
    new Chart(ctx, {
      type: 'line',
      data: { labels, datasets: [{ label: 'Bookings', data: totals, tension: 0.35 }] },
      options: { responsive: true, plugins: { legend: { display: false } } }
    });
  }
</script>
@endpush
