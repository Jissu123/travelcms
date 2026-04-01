<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <title>@yield('title', 'TravelCMS')</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <style>
    :root{ --brand:#ffb100; }
    .brand{color:var(--brand)}
    .hero{background:linear-gradient(120deg, rgba(0,0,0,.65), rgba(0,0,0,.2)), url('https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?auto=format&fit=crop&w=1600&q=60') center/cover no-repeat;}
    .card-soft{border:1px solid rgba(0,0,0,.06); box-shadow:0 6px 18px rgba(0,0,0,.06);}
    .badge-soft{background:rgba(255,177,0,.15); color:#7a5400; border:1px solid rgba(255,177,0,.35)}
    .footer-link{color:rgba(255,255,255,.75); text-decoration:none}
    .footer-link:hover{color:#fff}
  </style>
  @stack('head')
</head>
<body class="bg-light">

  @include('site.partials.navbar')

  <main>
    @yield('content')
  </main>

  @include('site.partials.footer')

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  @stack('scripts')
</body>
</html>
