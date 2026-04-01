<!doctype html>
<html lang="en">
<head>
@php
    use Illuminate\Support\Facades\Storage;
    use App\Models\SiteSetting;

    // Safe fallback: agar $settings pass na ho
    $settings = $settings ?? SiteSetting::first();

    $brand = $settings?->brand_name ?? 'TravelCMS';
    $favicon = !empty($settings?->favicon_path) ? Storage::url($settings->favicon_path) : null;

    // Null-safe SEO objects
    $seoTitle = $seoPage?->meta_title ?? $seoGlobal?->meta_title ?? $brand;
    $seoDesc  = $seoPage?->meta_description ?? $seoGlobal?->meta_description ?? '';
    $seoKeys  = $seoPage?->meta_keywords ?? $seoGlobal?->meta_keywords ?? '';

    $ogTitle  = $seoPage?->og_title ?? $seoGlobal?->og_title ?? $seoTitle;
    $ogDesc   = $seoPage?->og_description ?? $seoGlobal?->og_description ?? $seoDesc;

    $ogImg = null;
    if (!empty($seoPage?->og_image_path)) {
        $ogImg = Storage::url($seoPage->og_image_path);
    } elseif (!empty($seoGlobal?->og_image_path)) {
        $ogImg = Storage::url($seoGlobal->og_image_path);
    }

    $canonical = $seoPage?->canonical_url ?? null;
@endphp

  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="format-detection" content="telephone=no">
  <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
  <meta http-equiv="Pragma" content="no-cache">
  <meta http-equiv="Expires" content="0">
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <title>{{ $seoTitle }}</title>

  @if($seoDesc)
    <meta name="description" content="{{ $seoDesc }}">
  @endif

  @if($seoKeys)
    <meta name="keywords" content="{{ $seoKeys }}">
  @endif

  @if($canonical)
    <link rel="canonical" href="{{ $canonical }}">
  @endif

  @if($favicon)
    <link rel="icon" href="{{ $favicon }}">
  @endif

  <meta property="og:title" content="{{ $ogTitle }}">
  @if($ogDesc)
    <meta property="og:description" content="{{ $ogDesc }}">
  @endif
  <meta property="og:type" content="website">
  <meta property="og:url" content="{{ url()->current() }}">
  @if($ogImg)
    <meta property="og:image" content="{{ $ogImg }}">
  @endif

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Afacad:ital,wght@0,400..700;1,400..700&family=Figtree:ital,wght@0,300..900;1,300..900&family=Kaushan+Script&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">


  <link rel="stylesheet" href="{{ asset('assets/css/site.css') }}">

  @stack('head')
  @stack('styles')
</head>
<body>
  @yield('body')
  <script>
      window.APP_CURRENCY = "{{ session('currency', 'INR') }}";
  </script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
  <script src="{{ asset('assets/js/site.js') }}"></script>
  <script src="{{ asset('assets/plugins/easy-slides/jquery.easy_slides.js') }}"></script>
  <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
  @stack('scripts')
</body>
</html>