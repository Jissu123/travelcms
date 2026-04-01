@extends('site.layouts.app')

@section('content')
<section class="py-4 bg-soft border-bottom">
  <div class="container">
    <div class="d-flex flex-column flex-lg-row gap-3 align-items-lg-center justify-content-between">
      <div>
        <h1 class="h3 mb-1">Packages</h1>
        <div class="text-muted">Search by destination or keyword</div>
      </div>

      <form class="row g-2" action="{{ route('packages.index') }}" method="GET" style="max-width:760px;width:100%;">
        
        <div class="col-12 col-md-5">
          <input class="form-control" 
                 name="destination" 
                 value="{{ $destination ?? request('destination') }}" 
                 placeholder="Destination">
        </div>

        <div class="col-12 col-md-5">
          <input class="form-control" 
                 name="q" 
                 value="{{ $q ?? request('q') }}" 
                 placeholder="Keyword">
        </div>

        <div class="col-12 col-md-2 d-grid">
          <button class="btn btn-primary">
            <i class="bi bi-search"></i> Search
          </button>
        </div>

      </form>
    </div>
  </div>
</section>

<section class="py-5">
  <div class="container">
    <div class="row g-3">
      @forelse($packages ?? [] as $p)
        <div class="col-12 col-md-6 col-lg-4">
          @include('site.partials.package_card',['p'=>$p])
        </div>
      @empty
        <div class="col-12">
          <div class="alert alert-warning">No packages found.</div>
        </div>
      @endforelse
    </div>

    <div class="mt-4">
      @if(isset($packages) && method_exists($packages, 'links'))
          {{ $packages->links() }}
      @endif
    </div>
  </div>
</section>
@endsection