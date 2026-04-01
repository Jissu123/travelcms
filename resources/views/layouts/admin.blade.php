<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <title>@yield('title','Admin - TravelCMS')</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <style>
    :root{ --brand:#ffb100; }
    .sidebar{width:260px; min-height:100vh; position:sticky; top:0}
    .nav-pills .nav-link{border-radius:12px}
    .nav-pills .nav-link.active{background:#111827}
    .card-soft{border:1px solid rgba(0,0,0,.06); box-shadow:0 6px 18px rgba(0,0,0,.06);}
  </style>
  @stack('head')
</head>
<body class="bg-light">

<div class="d-flex">
  <aside class="sidebar bg-white border-end p-3">
    <div class="fw-bold fs-5"><span style="color:var(--brand)">HPD</span> Admin</div>
    <div class="text-muted small">TravelCMS Starter</div>

    <div class="mt-3">
      <div class="text-muted small">Signed in as</div>
      <div class="fw-semibold">{{ auth()->user()->name }}</div>
    </div>

    <hr>

    <div class="nav nav-pills flex-column gap-1">
      <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}"><i class="fa-solid fa-gauge me-2"></i> Dashboard</a>
      <a class="nav-link {{ request()->routeIs('admin.destinations.*') ? 'active' : '' }}" href="{{ route('admin.destinations.index') }}"><i class="fa-solid fa-location-dot me-2"></i> Destinations</a>
      <a class="nav-link {{ request()->routeIs('admin.packages.*') ? 'active' : '' }}" href="{{ route('admin.packages.index') }}"><i class="fa-solid fa-suitcase-rolling me-2"></i> Packages</a>
      <a class="nav-link" href="{{ route('home') }}"><i class="fa-solid fa-arrow-up-right-from-square me-2"></i> View Site</a>
    </div>

    <hr>

    <form method="POST" action="{{ route('logout') }}">
      @csrf
      <button class="btn btn-outline-dark w-100"><i class="fa-solid fa-right-from-bracket me-2"></i> Logout</button>
    </form>
  </aside>

  <main class="flex-grow-1">
    <div class="bg-white border-bottom">
      <div class="container-fluid py-3 px-4 d-flex align-items-center justify-content-between">
        <div>
          <div class="fw-bold">@yield('page_title','Dashboard')</div>
          <div class="text-muted small">@yield('page_subtitle','Manage your content')</div>
        </div>
      </div>
    </div>

    <div class="container-fluid p-4">
      @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
      @endif

      @yield('content')
    </div>
  </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
