@extends('site.layouts.app')

@section('content')
@php
  $hero    = $sections['hero'] ?? $sections['home_hero'] ?? null;
  $why     = $sections['why'] ?? $sections['why_choose'] ?? $sections['why_choose_us'] ?? null;
  $dest    = $sections['destinations'] ?? $sections['top_destinations'] ?? null;
  $popular = $sections['popular_packages'] ?? $sections['popular'] ?? null;
  $care    = $sections['travel_care'] ?? $sections['care'] ?? null;
  $testi   = $sections['testimonials'] ?? $sections['reviews'] ?? null;

  $heroTitleFallback = '';
  $heroSubtitleFallback = '';

  if(isset($homeSliders) && count($homeSliders)) {
      $heroTitleFallback = $homeSliders[0]->title ?? ($hero->title ?? 'Explore The World');
      $heroSubtitleFallback = $homeSliders[0]->subtitle ?? ($hero->subtitle ?? 'Find your next unforgettable holiday');
  } else {
      $heroTitleFallback = $hero->title ?? 'Explore The World';
      $heroSubtitleFallback = $hero->subtitle ?? 'Find your next unforgettable holiday';
  }
@endphp

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/plugins/easy-slides/jquery.easy_slides.css') }}">

<style>
  :root{
    --hero-radius: 28px;
    --hero-shadow: 0 24px 70px rgba(11, 22, 44, .20);
    --hero-soft: #f7f9ff;
    --hero-line: rgba(255,255,255,.18);
  }

  .home-hero-circle{
    position: relative;
    padding: 30px 0 40px;
    background:
      radial-gradient(circle at top left, rgba(78,112,255,.12), transparent 32%),
      radial-gradient(circle at top right, rgba(0,200,160,.08), transparent 28%),
      linear-gradient(180deg, #f9fbff 0%, #ffffff 100%);
    overflow: hidden;
  }

  .home-hero-copy{
    max-width: 860px;
    margin: 0 auto 26px;
    text-align: center;
  }

  .home-hero-kicker{
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 8px 14px;
    border-radius: 999px;
    background: #fff;
    border: 1px solid #e9eefb;
    box-shadow: 0 10px 25px rgba(16,24,40,.05);
    font-size: .9rem;
    font-weight: 600;
    color: #3554d1;
    margin-bottom: 14px;
  }

  .home-hero-copy h1{
    font-size: clamp(2rem, 4vw, 4rem);
    line-height: 1.08;
    font-weight: 800;
    color: #111827;
    margin-bottom: 10px;
  }

  .home-hero-copy p{
    font-size: clamp(1rem, 1.4vw, 1.14rem);
    color: #6b7280;
    margin-bottom: 0;
  }

  .hero-circle-shell{
    position: relative;
    min-height: 58vw;
    max-height: 760px;
  }

  .hero-circle-loader{
    position: absolute;
    inset: 0;
    z-index: 4;
    display: flex;
    align-items: center;
    justify-content: center;
    pointer-events: none;
    transition: opacity .35s ease, visibility .35s ease;
  }

  .hero-circle-loader.is-hidden{
    opacity: 0;
    visibility: hidden;
  }

  .hero-loader-card{
    width: min(72vw, 980px);
    height: min(53.2vw, 720px);
    border-radius: 32px;
    position: relative;
    background: linear-gradient(135deg, #eef3ff 0%, #f8fbff 100%);
    box-shadow: var(--hero-shadow);
    overflow: hidden;
  }

  .hero-loader-card::before{
    content: "";
    position: absolute;
    inset: 0;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,.8), transparent);
    transform: translateX(-100%);
    animation: heroShimmer 1.5s infinite;
  }

  @keyframes heroShimmer {
    100% { transform: translateX(100%); }
  }

  .hero-loader-line{
    position: absolute;
    left: 50%;
    transform: translateX(-50%);
    background: #dbe6ff;
    border-radius: 999px;
  }

  .hero-loader-line.line-1{ top: 18%; width: 34%; height: 18px; }
  .hero-loader-line.line-2{ top: 23%; width: 48%; height: 14px; }
  .hero-loader-line.line-3{ top: 32%; width: 58%; height: 42%; border-radius: 24px; }

  .hero-easy-slider{
    opacity: 0;
    transition: opacity .35s ease;
  }

  .hero-easy-slider.is-ready{
    opacity: 1;
  }

  .hero-easy-slider,
  .hero-easy-slider.slider_circle_10{
    width: min(72vw, 980px);
    height: min(53.2vw, 720px);
  }

  .hero-easy-slider > div:not(.next_button):not(.prev_button){
    border-radius: var(--hero-radius);
    overflow: hidden;
    box-shadow: var(--hero-shadow);
    background: #fff;
  }

  .hero-easy-slide-item{
    position: relative;
  }

  .hero-easy-slide-item img{
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
  }

  .hero-slide-overlay{
    position: absolute;
    inset: 0;
    background: linear-gradient(180deg, rgba(12,18,31,.04) 0%, rgba(12,18,31,.28) 100%);
    pointer-events: none;
  }

  .hero-easy-slider .active{
    border: 6px solid rgba(255,255,255,.55);
    backdrop-filter: blur(8px);
  }

  .hero-easy-slider .prev1,
  .hero-easy-slider .next1,
  .hero-easy-slider .prev2,
  .hero-easy-slider .next2,
  .hero-easy-slider .prev3,
  .hero-easy-slider .next3,
  .hero-easy-slider .prev4,
  .hero-easy-slider .next4,
  .hero-easy-slider .prev5,
  .hero-easy-slider .next5{
    border: 3px solid rgba(255,255,255,.42);
  }

  .hero-easy-slider .next_button,
  .hero-easy-slider .prev_button{
    width: 52px !important;
    height: 52px !important;
    border-radius: 50% !important;
    border: 1px solid rgba(17,24,39,.08) !important;
    background: rgba(255,255,255,.96) !important;
    box-shadow: 0 10px 30px rgba(17,24,39,.12);
    opacity: 1 !important;
    z-index: 50 !important;
  }

  .hero-easy-slider .next_button:after{
    border-left-color: #111827 !important;
  }

  .hero-easy-slider .prev_button:after{
    border-right-color: #111827 !important;
  }

  .hero-search-modal .modal-content{
    border-radius: 24px;
    overflow: hidden;
  }

  .hero-search-modal-card{
    position: relative;
    padding: 28px;
    background: #fff;
  }

  .hero-search-close{
    position: absolute;
    top: 18px;
    right: 18px;
    z-index: 3;
  }

  .hero-modal-top-search{
    position: relative;
    margin-bottom: 24px;
  }

  .hero-modal-search-icon{
    position: absolute;
    left: 18px;
    top: 50%;
    transform: translateY(-50%);
    font-size: 1rem;
    color: #6b7280;
    z-index: 2;
  }

  .hero-modal-search-input{
    width: 100%;
    height: 62px;
    border-radius: 16px;
    border: 1px solid #e5e7eb;
    padding: 0 18px 0 48px;
    font-size: 1rem;
    outline: none;
    box-shadow: none;
  }

  .hero-modal-search-input:focus{
    border-color: #7c9cff;
    box-shadow: 0 0 0 4px rgba(59,130,246,.12);
  }

  .hero-modal-section{
    margin-bottom: 22px;
  }

  .hero-modal-title{
    font-size: 1rem;
    font-weight: 700;
    margin-bottom: 12px;
    color: #111827;
  }

  .hero-chip-wrap{
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
  }

  .hero-chip{
    position: relative;
    cursor: pointer;
  }

  .hero-chip input{
    position: absolute;
    opacity: 0;
    pointer-events: none;
  }

  .hero-chip span{
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 42px;
    padding: 10px 16px;
    border-radius: 999px;
    background: #f8fafc;
    border: 1px solid #e5e7eb;
    font-weight: 600;
    color: #374151;
    transition: .2s ease;
  }

  .hero-chip input:checked + span{
    background: #111827;
    color: #fff;
    border-color: #111827;
  }

  .hero-range-wrap{
    position: relative;
    padding: 8px 4px 0;
  }

  .hero-range-wrap input[type="range"]{
    width: 100%;
    appearance: none;
    background: transparent;
    position: relative;
    z-index: 1;
  }

  .hero-range-wrap input[type="range"]::-webkit-slider-runnable-track{
    height: 6px;
    border-radius: 999px;
    background: #dbe4ff;
  }

  .hero-range-wrap input[type="range"]::-webkit-slider-thumb{
    appearance: none;
    width: 18px;
    height: 18px;
    border-radius: 50%;
    background: #3554d1;
    margin-top: -6px;
    border: 2px solid #fff;
    box-shadow: 0 2px 8px rgba(0,0,0,.18);
  }

  .hero-price-box{
    background: #f8fafc;
    border: 1px solid #e5e7eb;
    border-radius: 16px;
    padding: 14px 16px;
  }

  .hero-price-label{
    display: block;
    font-size: .82rem;
    color: #6b7280;
    margin-bottom: 3px;
  }

  .hero-price-value{
    display: block;
    font-size: 1rem;
    font-weight: 800;
    color: #111827;
  }

  .hero-check-row{
    display: inline-flex;
    align-items: center;
    gap: 10px;
    font-weight: 600;
    color: #374151;
    cursor: pointer;
  }

  .hero-modal-footer{
    padding-top: 6px;
  }

  .hero-modal-submit-btn{
    width: 100%;
    min-height: 54px;
    border-radius: 16px;
    background: #111827;
    color: #fff;
    font-weight: 700;
    border: 0;
  }

  .hero-modal-submit-btn:hover{
    background: #000;
    color: #fff;
  }

  .header-search-btn{
    width: 42px;
    height: 42px;
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border: 1px solid #e5e7eb;
    background: #fff;
    color: #111827;
    box-shadow: 0 6px 18px rgba(15,23,42,.06);
    transition: .2s ease;
  }

  .header-search-btn:hover{
    transform: translateY(-1px);
    color: #111827;
    background: #f8fafc;
  }

  @media (max-width: 991.98px){
    .home-hero-circle{
      padding-top: 18px;
      padding-bottom: 26px;
    }

    .hero-circle-shell{
      min-height: 78vw;
    }

    .hero-easy-slider,
    .hero-easy-slider.slider_circle_10,
    .hero-loader-card{
      width: 92vw;
      height: 68vw;
    }

    .hero-easy-slider .next_button,
    .hero-easy-slider .prev_button{
      width: 44px !important;
      height: 44px !important;
    }

    .hero-easy-slider .next_button{
      left: calc(100% - 42px) !important;
    }

    .hero-easy-slider .prev_button{
      left: calc(0% + 42px) !important;
    }

    .hero-search-modal-card{
      padding: 22px 16px;
    }
  }
</style>
@endpush

@php
  $heroSliderVariant = 'circle';

  if (isset($homeSliders) && count($homeSliders)) {
      $firstActiveHeroSlide = collect($homeSliders)->first();
      $heroSliderVariant = $firstActiveHeroSlide->variant ?? 'circle';
  }
@endphp

@if($heroSliderVariant === 'one_big_picture')
    {{-- one big picture slider --}}
@else
    {{-- circle slider --}}
@endif
{{-- =========================
   HERO - EasySlides Circular
   ========================= --}}
@if(($hero->is_active ?? 1)==1)
<section class="home-hero-circle" id="secHero">
  <div class="container">
    <div class="home-hero-copy">
      <div class="home-hero-kicker">
        <i class="bi bi-stars"></i>
        <span>{{ $hero->kicker ?? 'Top Selling Destinations' }}</span>
      </div>

      <h1 id="heroActiveTitle">{{ $heroTitleFallback }}</h1>
      <p id="heroActiveSubtitle">{{ $heroSubtitleFallback }}</p>
    </div>

    <div class="hero-circle-shell">
      <div class="hero-circle-loader" id="heroCircleLoader">
        <div class="hero-loader-card">
          <div class="hero-loader-line line-1"></div>
          <div class="hero-loader-line line-2"></div>
          <div class="hero-loader-line line-3"></div>
        </div>
      </div>

      <div class="slider slider_circle_10 hero-easy-slider" id="homeEasyHero">
        @if(isset($homeSliders) && count($homeSliders))
          @foreach($homeSliders as $slide)
            <div class="hero-easy-slide-item"
                 data-title="{{ $slide->title ?? '' }}"
                 data-subtitle="{{ $slide->subtitle ?? '' }}"
                 data-link="{{ $slide->link ?? '' }}">
              <img
                src="{{ $slide->image_url }}"
                alt="{{ $slide->title ?? 'Travel Slide' }}"
                loading="{{ $loop->first ? 'eager' : 'lazy' }}"
                decoding="async"
              >
              <div class="hero-slide-overlay"></div>
            </div>
          @endforeach
        @else
          <div class="hero-easy-slide-item" data-title="Dubai" data-subtitle="Luxury city breaks and skyline views">
            <img src="https://images.unsplash.com/photo-1512453979798-5ea266f8880c?q=80&w=1600&auto=format&fit=crop" alt="Dubai">
            <div class="hero-slide-overlay"></div>
          </div>
          <div class="hero-easy-slide-item" data-title="Goa" data-subtitle="Beaches, sunsets and fun stays">
            <img src="https://images.unsplash.com/photo-1512343879784-a960bf40e7f2?q=80&w=1600&auto=format&fit=crop" alt="Goa">
            <div class="hero-slide-overlay"></div>
          </div>
          <div class="hero-easy-slide-item" data-title="Thailand" data-subtitle="Islands, nightlife and easy getaways">
            <img src="https://images.unsplash.com/photo-1508009603885-50cf7c579365?q=80&w=1600&auto=format&fit=crop" alt="Thailand">
            <div class="hero-slide-overlay"></div>
          </div>
          <div class="hero-easy-slide-item" data-title="Bali" data-subtitle="Tropical escapes with stunning views">
            <img src="https://images.unsplash.com/photo-1537953773345-d172ccf13cf1?q=80&w=1600&auto=format&fit=crop" alt="Bali">
            <div class="hero-slide-overlay"></div>
          </div>
          <div class="hero-easy-slide-item" data-title="Kashmir" data-subtitle="Snow peaks, valleys and houseboats">
            <img src="https://images.unsplash.com/photo-1614591276564-7b3e69347c59?q=80&w=1600&auto=format&fit=crop" alt="Kashmir">
            <div class="hero-slide-overlay"></div>
          </div>
        @endif

        <div class="next_button"></div>
        <div class="prev_button"></div>
      </div>
    </div>
  </div>
</section>
@endif

{{-- =========================
   WHY CHOOSE
   ========================= --}}
@if(($why->is_active ?? 1)==1)
<section class="backImage2 position-relative overflow-hidden" id="secWhy">
  
  <div class="backImage2-overlay"></div>

  <div class="container position-relative z-1">
    <div class="section-kicker">{{ $why->kicker ?? 'Why Choose Us' }}</div>
    <h2 class="section-title">{{ $why->title ?? 'Travel that feels effortless' }}</h2>

    @if($why?->subtitle)
      <div class="text-muted mb-4 why-subtitle">{{ $why->subtitle }}</div>
    @endif

    <div class="row g-3" id="whyChooseGrid">
      @for($i=0;$i<6;$i++)
        <div class="col-6 col-lg-2">
          <div class="card-soft why-card text-center p-3 h-100">
            <div class="skeleton-circle mx-auto mb-3"></div>
            <div class="skeleton-line w-75 mx-auto"></div>
          </div>
        </div>
      @endfor
    </div>
  </div>
</section>
@endif

{{-- =========================
   DESTINATIONS
   ========================= --}}
@if(($dest->is_active ?? 1)==1)
<section class="py-5 bg-soft" id="secDest">
  <div class="container">
    <div class="section-kicker">{{ $dest->kicker ?? 'Top Selling Destinations' }}</div>
    <h2 class="section-title">{{ $dest->title ?? 'Choose your vibe' }}</h2>
    @if($dest?->subtitle)<div class="text-muted mb-3">{{ $dest->subtitle }}</div>@endif

    <ul class="nav nav-pills mb-3">
      <li class="nav-item">
        <button class="nav-link active" data-bs-toggle="pill" data-bs-target="#domPane" type="button">
          Domestic Destinations
        </button>
      </li>
      <li class="nav-item">
        <button class="nav-link" data-bs-toggle="pill" data-bs-target="#intPane" type="button">
          International Destinations
        </button>
      </li>
    </ul>

    <div class="tab-content">
      <div class="tab-pane fade show active" id="domPane">
        <div class="row g-3" id="domesticGrid">
          @for($i=0;$i<8;$i++)
            <div class="col-6 col-lg-3">
              <div class="card-soft overflow-hidden">
                <div class="skeleton-img"></div>
                <div class="p-3">
                  <div class="skeleton-line w-60 mb-2"></div>
                  <div class="skeleton-line w-40 mb-3"></div>
                  <div class="skeleton-line w-50"></div>
                </div>
              </div>
            </div>
          @endfor
        </div>
      </div>

      <div class="tab-pane fade" id="intPane">
        <div class="row g-3" id="internationalGrid">
          @for($i=0;$i<8;$i++)
            <div class="col-6 col-lg-3">
              <div class="card-soft overflow-hidden">
                <div class="skeleton-img"></div>
                <div class="p-3">
                  <div class="skeleton-line w-60 mb-2"></div>
                  <div class="skeleton-line w-40 mb-3"></div>
                  <div class="skeleton-line w-50"></div>
                </div>
              </div>
            </div>
          @endfor
        </div>
      </div>
    </div>
  </div>
</section>
@endif

{{-- =========================
   POPULAR PACKAGES
   ========================= --}}
@if(($popular->is_active ?? 1)==1)
<section class="py-5" id="secPopular">
  <div class="container">
    <div class="d-flex align-items-end justify-content-between mb-3">
      <div>
        <div class="section-kicker">{{ $popular->kicker ?? 'Most Popular Packages' }}</div>
        <h2 class="section-title mb-0">{{ $popular->title ?? 'Hot picks right now' }}</h2>
        @if($popular?->subtitle)<div class="text-muted mt-1">{{ $popular->subtitle }}</div>@endif
      </div>
      <div class="d-none d-lg-flex gap-2">
        <button class="btn btn-light border" id="popPrev" type="button"><i class="bi bi-arrow-left"></i></button>
        <button class="btn btn-light border" id="popNext" type="button"><i class="bi bi-arrow-right"></i></button>
      </div>
    </div>

    <div class="swiper pop-swiper">
      <div class="swiper-wrapper" id="popularSlides">
        @for($i=0;$i<6;$i++)
          <div class="swiper-slide">
            <div class="card-soft overflow-hidden">
              <div class="skeleton-img" style="height:190px"></div>
              <div class="p-3">
                <div class="skeleton-line w-75 mb-2"></div>
                <div class="skeleton-line w-50 mb-3"></div>
                <div class="skeleton-line w-60"></div>
              </div>
            </div>
          </div>
        @endfor
      </div>
    </div>
  </div>
</section>
@endif

{{-- =========================
   TRAVEL CARE
   ========================= --}}
@if(($care->is_active ?? 1)==1)
<section class="py-5 bg-soft" id="secCare">
  <div class="container text-center">
    <div class="section-kicker">{{ $care->kicker ?? 'Your Travel, Our Care' }}</div>
    <h2 class="section-title">{{ $care->title ?? 'Your Travel, Our Care' }}</h2>
    <div class="text-muted">{{ $care->subtitle ?? '24×7 Trip Support' }}</div>

    <div class="row g-3 mt-3">
      <div class="col-12 col-md-4">
        <div class="card-soft p-4 h-100">
          <div class="icon-bubble mx-auto mb-3"><i class="bi bi-headset"></i></div>
          <div class="fw-semibold">Customer Support</div>
          <div class="text-muted small">Quick assistance before and after booking.</div>
        </div>
      </div>
      <div class="col-12 col-md-4">
        <div class="card-soft p-4 h-100">
          <div class="icon-bubble mx-auto mb-3"><i class="bi bi-shield-check"></i></div>
          <div class="fw-semibold">Emergency Assistance</div>
          <div class="text-muted small">We’re there when you need us the most.</div>
        </div>
      </div>
      <div class="col-12 col-md-4">
        <div class="card-soft p-4 h-100">
          <div class="icon-bubble mx-auto mb-3"><i class="bi bi-compass"></i></div>
          <div class="fw-semibold">On-Trip Guidance</div>
          <div class="text-muted small">Guides, tips and on-ground coordination.</div>
        </div>
      </div>
    </div>
  </div>
</section>
@endif

{{-- =========================
   TESTIMONIALS
   ========================= --}}
@if(($testi->is_active ?? 1)==1)
<section class="py-5" id="secTesti">
  <div class="container">
    <div class="section-kicker">{{ $testi->kicker ?? 'Testimonials' }}</div>
    <h2 class="section-title">{{ $testi->title ?? 'Loved by travelers' }}</h2>
    @if($testi?->subtitle)<div class="text-muted mb-3">{{ $testi->subtitle }}</div>@endif

    <div class="swiper testi-swiper">
      <div class="swiper-wrapper" id="testiSlides">
        @for($i=0;$i<6;$i++)
          <div class="swiper-slide">
            <div class="card-soft p-4 h-100">
              <div class="d-flex align-items-center gap-3 mb-3">
                <div class="skeleton-circle"></div>
                <div class="flex-grow-1">
                  <div class="skeleton-line w-50 mb-2"></div>
                  <div class="skeleton-line w-30"></div>
                </div>
              </div>
              <div class="skeleton-line w-100 mb-2"></div>
              <div class="skeleton-line w-90 mb-2"></div>
              <div class="skeleton-line w-75"></div>
            </div>
          </div>
        @endfor
      </div>
      <div class="swiper-pagination"></div>
    </div>
  </div>
</section>
@endif

{{-- =========================
   SEARCH MODAL
   ========================= --}}
<div class="modal fade hero-search-modal" id="heroSearchModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content border-0 shadow-lg">
      <div class="modal-body p-0">
        <div class="hero-search-modal-card">
          <button type="button" class="btn-close hero-search-close" data-bs-dismiss="modal" aria-label="Close"></button>

          <form action="{{ route('packages.index') }}" method="GET" id="heroSearchFormModal">
            <div class="hero-modal-top-search">
              <span class="hero-modal-search-icon"><i class="bi bi-search"></i></span>
              <input
                type="text"
                name="destination"
                id="heroModalDestination"
                class="hero-modal-search-input"
                placeholder="Search for destinations..."
                autocomplete="off"
              >
            </div>

            <div class="hero-modal-section">
              <h5 class="hero-modal-title">Product Type</h5>
              <div class="hero-chip-wrap">
                <label class="hero-chip">
                  <input type="radio" name="q" value="tour">
                  <span>Tour</span>
                </label>
                <label class="hero-chip">
                  <input type="radio" name="q" value="activity">
                  <span>Activity</span>
                </label>
              </div>
            </div>

            <div class="hero-modal-section">
              <h5 class="hero-modal-title">Trip Duration</h5>
              <div class="hero-chip-wrap">
                <label class="hero-chip"><input type="radio" name="duration" value="upto-1-day"><span>Upto 1 Day</span></label>
                <label class="hero-chip"><input type="radio" name="duration" value="2-to-3-days"><span>2 to 3 days</span></label>
                <label class="hero-chip"><input type="radio" name="duration" value="3-to-5-days"><span>3 to 5 days</span></label>
                <label class="hero-chip"><input type="radio" name="duration" value="5-to-7-days"><span>5 to 7 days</span></label>
                <label class="hero-chip"><input type="radio" name="duration" value="7-plus-days"><span>7+ Days</span></label>
              </div>
            </div>

            <div class="hero-modal-section">
              <h5 class="hero-modal-title">Price Range</h5>

              <div class="hero-range-wrap">
                <input type="range" id="minRange" min="0" max="500000" step="1000" value="0">
                <input type="range" id="maxRange" min="0" max="500000" step="1000" value="500000">
              </div>

              <div class="row g-3 mt-1">
                <div class="col-12 col-md-6">
                  <div class="hero-price-box">
                    <span class="hero-price-label">Min</span>
                    <span class="hero-price-value">INR <span id="minRangeText">0</span></span>
                  </div>
                </div>

                <div class="col-12 col-md-6">
                  <div class="hero-price-box">
                    <span class="hero-price-label">Max</span>
                    <span class="hero-price-value">INR <span id="maxRangeText">500000</span></span>
                  </div>
                </div>
              </div>

              <input type="hidden" name="min_price" id="minPriceHidden" value="0">
              <input type="hidden" name="max_price" id="maxPriceHidden" value="500000">
            </div>

            <div class="hero-modal-section">
              <label class="hero-check-row">
                <input type="checkbox" name="flight_included" value="1">
                <span>I want Flights to be included</span>
              </label>
            </div>

            <div class="hero-modal-footer">
              <button type="submit" class="btn hero-modal-submit-btn">Search For Packages</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('assets/plugins/easy-slides/easy_slides.js') }}"></script>

<script>
window.TRAVELCMS_HOME_API = @json(route('api.home'));
window.TRAVELCMS_DEST_BASE = @json(url('/destinations'));
window.TRAVELCMS_PKG_BASE  = @json(url('/packages'));

document.addEventListener('DOMContentLoaded', function () {
  initEasyHeroSlider();
  initHeaderSearchModal();
  initSearchTypingAnimation();
  initRangeSync();
  loadHomeData();
});

/* =========================
   HERO EASY SLIDER
   ========================= */
function initEasyHeroSlider() {
  const slider = document.getElementById('homeEasyHero');
  const loader = document.getElementById('heroCircleLoader');
  const titleEl = document.getElementById('heroActiveTitle');
  const subtitleEl = document.getElementById('heroActiveSubtitle');

  if (!slider) return;

  const slides = slider.querySelectorAll('.hero-easy-slide-item');
  const totalSlides = slides.length;

  const syncHeroText = () => {
    const active = slider.querySelector('.hero-easy-slide-item.active') || slides[0];
    if (!active) return;

    const title = active.getAttribute('data-title') || '{{ addslashes($heroTitleFallback) }}';
    const subtitle = active.getAttribute('data-subtitle') || '{{ addslashes($heroSubtitleFallback) }}';

    if (titleEl) titleEl.textContent = title;
    if (subtitleEl) subtitleEl.textContent = subtitle;

    const activeImg = active.querySelector('img');
    if (activeImg) {
      if (activeImg.complete) {
        revealHeroSlider();
      } else {
        activeImg.addEventListener('load', revealHeroSlider, { once: true });
        activeImg.addEventListener('error', revealHeroSlider, { once: true });
      }
    } else {
      revealHeroSlider();
    }
  };

  const revealHeroSlider = () => {
    slider.classList.add('is-ready');
    if (loader) loader.classList.add('is-hidden');
  };

  if (typeof EasySlides === 'function') {
    EasySlides('#homeEasyHero', {
      autoplay: totalSlides > 1,
      timeout: 4200,
      show: 13,
      loop: totalSlides > 1,
      touchevents: true,
      delayaftershow: 300,
      startslide: 0,
      stepbystep: true,
      aftershow: function () {
        syncHeroText();
      }
    });

    setTimeout(syncHeroText, 150);
  } else {
    revealHeroSlider();
  }
}

/* =========================
   HEADER SEARCH MODAL
   ========================= */
function initHeaderSearchModal() {
  const modalEl = document.getElementById('heroSearchModal');
  const modalInput = document.getElementById('heroModalDestination');
  if (!modalEl || !window.bootstrap) return;

  document.querySelectorAll('.js-open-hero-search').forEach((btn) => {
    btn.addEventListener('click', function (e) {
      e.preventDefault();
      const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
      modal.show();
    });
  });

  modalEl.addEventListener('shown.bs.modal', function () {
    if (modalInput) modalInput.focus();
  });
}

/* =========================
   SEARCH INPUT TYPING PLACEHOLDER
   ========================= */
function initSearchTypingAnimation() {
  const input = document.getElementById('heroModalDestination');
  if (!input) return;

  const words = ['Dubai', 'Goa', 'Thailand', 'Bali', 'Kashmir', 'Manali', 'Singapore'];
  let wordIndex = 0;
  let charIndex = 0;
  let deleting = false;

  function tick() {
    if (!document.body.contains(input)) return;

    const currentWord = words[wordIndex];
    let text = '';

    if (!deleting) {
      charIndex++;
      text = currentWord.slice(0, charIndex);

      if (charIndex >= currentWord.length) {
        input.setAttribute('placeholder', 'Search for ' + text);
        deleting = true;
        setTimeout(tick, 1000);
        return;
      }
    } else {
      charIndex--;
      text = currentWord.slice(0, charIndex);

      if (charIndex <= 0) {
        deleting = false;
        wordIndex = (wordIndex + 1) % words.length;
      }
    }

    input.setAttribute('placeholder', 'Search for ' + text);
    setTimeout(tick, deleting ? 45 : 90);
  }

  tick();
}

/* =========================
   RANGE SYNC
   ========================= */
function initRangeSync() {
  const minRange = document.getElementById('minRange');
  const maxRange = document.getElementById('maxRange');
  const minText = document.getElementById('minRangeText');
  const maxText = document.getElementById('maxRangeText');
  const minHidden = document.getElementById('minPriceHidden');
  const maxHidden = document.getElementById('maxPriceHidden');

  if (!minRange || !maxRange) return;

  const syncPriceInputs = (e) => {
    let minVal = parseInt(minRange.value, 10);
    let maxVal = parseInt(maxRange.value, 10);

    if (minVal > maxVal) {
      if (e && e.target === minRange) {
        maxVal = minVal;
        maxRange.value = maxVal;
      } else {
        minVal = maxVal;
        minRange.value = minVal;
      }
    }

    if (minText) minText.textContent = Number(minVal).toLocaleString('en-IN');
    if (maxText) maxText.textContent = Number(maxVal).toLocaleString('en-IN');
    if (minHidden) minHidden.value = minVal;
    if (maxHidden) maxHidden.value = maxVal;
  };

  minRange.addEventListener('input', syncPriceInputs);
  maxRange.addEventListener('input', syncPriceInputs);
  syncPriceInputs();
}

/* =========================
   HOME API
   ========================= */
async function loadHomeData() {
  try {
    const res = await fetch(window.TRAVELCMS_HOME_API, {
      headers: { 'Accept': 'application/json' }
    });

    const data = await res.json();

    applySectionVisibility(data.sections || {});

    if (Array.isArray(data.why)) renderWhy(data.why);

    if (data.destinations) {
      renderDestinations('domesticGrid', data.destinations.domestic || []);
      renderDestinations('internationalGrid', data.destinations.international || []);
    }

    if (Array.isArray(data.popularPackages)) renderPopularPackages(data.popularPackages);
    if (Array.isArray(data.testimonials)) renderTestimonials(data.testimonials);

  } catch (e) {
    console.error('Home API load failed:', e);
  }
}

function applySectionVisibility(sections) {
  const map = {
    secHero: ['hero','home_hero'],
    secWhy: ['why','why_choose','why_choose_us'],
    secDest: ['destinations','top_destinations'],
    secPopular: ['popular_packages','popular'],
    secCare: ['travel_care','care'],
    secTesti: ['testimonials','reviews']
  };

  Object.keys(map).forEach((secId) => {
    const el = document.getElementById(secId);
    if (!el) return;

    const keys = map[secId];
    let isActive = null;

    keys.forEach(k => {
      if (sections && sections[k] && typeof sections[k].is_active !== 'undefined') {
        isActive = parseInt(sections[k].is_active, 10);
      }
    });

    if (isActive === 0) el.style.display = 'none';
  });
}

/* WHY */
function renderWhy(items) {
  const grid = document.getElementById('whyChooseGrid');
  if (!grid) return;
  if (!items.length) {
    grid.innerHTML = '';
    return;
  }

  grid.innerHTML = items.map((i) => {
    const icon = normalizeBI(i.icon || 'bi-stars');
    return `
      <div class="col-6 col-lg-2">
        <div class="card-soft text-center p-3 h-100">
          <div class="icon-bubble mx-auto mb-3"><i class="${icon}"></i></div>
          <div class="fw-semibold small">${escapeHtml(i.title || '')}</div>
        </div>
      </div>
    `;
  }).join('');
}

/* DEST */
function renderDestinations(gridId, items) {
  const grid = document.getElementById(gridId);
  if (!grid) return;

  if (!items.length) {
    grid.innerHTML = '';
    return;
  }

  grid.innerHTML = items.slice(0, 8).map((d) => {
    const img = d.image_url ? d.image_url : '';
    const href = `${window.TRAVELCMS_DEST_BASE}/${encodeURIComponent(d.slug || '')}`;

    return `
      <div class="col-6 col-lg-3">
        <a href="${href}" class="text-decoration-none">
          <div class="card-soft overflow-hidden h-100">
            <div style="height:170px;background:#eef2ff;${img ? `background-image:url('${img}');background-size:cover;background-position:center;` : ''}"></div>
            <div class="p-3">
              <div class="fw-semibold text-dark">${escapeHtml(d.name || '')}</div>
              <div class="text-muted small">Starting from ₹${formatINR(d.starting_price || 0)}</div>
            </div>
          </div>
        </a>
      </div>
    `;
  }).join('');
}

/* POPULAR */
function renderPopularPackages(items) {
  const wrap = document.getElementById('popularSlides');
  if (!wrap) return;

  if (!items.length) {
    wrap.innerHTML = '';
    return;
  }

  wrap.innerHTML = items.slice(0, 10).map((p) => {
    const img = p.image_url ? p.image_url : '';
    const href = `${window.TRAVELCMS_PKG_BASE}/${encodeURIComponent(p.slug || '')}`;
    const dest = p.destination ? `<div class="text-muted small mb-1">${escapeHtml(p.destination)}</div>` : '';
    const duration = p.duration ? `<div class="text-muted small">${escapeHtml(p.duration)}</div>` : '';

    return `
      <div class="swiper-slide">
        <a href="${href}" class="text-decoration-none">
          <div class="card-soft overflow-hidden h-100">
            <div style="height:190px;background:#eef2ff;${img ? `background-image:url('${img}');background-size:cover;background-position:center;` : ''}"></div>
            <div class="p-3">
              ${dest}
              <div class="fw-semibold text-dark mb-1">${escapeHtml(p.title || '')}</div>
              <div class="d-flex align-items-center justify-content-between">
                ${duration}
                <div class="fw-semibold text-dark">${escapeHtml(p.currency || 'INR')} ${formatINR(p.price || 0)}</div>
              </div>
            </div>
          </div>
        </a>
      </div>
    `;
  }).join('');

  initSwiperOnce('pop-swiper', {
    loop: items.length > 3,
    slidesPerView: 1.2,
    spaceBetween: 14,
    breakpoints: {
      576: { slidesPerView: 2.2, spaceBetween: 16 },
      992: { slidesPerView: 3.2, spaceBetween: 18 },
      1200: { slidesPerView: 4, spaceBetween: 18 }
    },
    navigation: { nextEl: '#popNext', prevEl: '#popPrev' }
  }, '__popSwiper');
}

/* TESTI */
function renderTestimonials(items) {
  const wrap = document.getElementById('testiSlides');
  if (!wrap) return;

  if (!items.length) {
    wrap.innerHTML = '';
    return;
  }

  wrap.innerHTML = items.slice(0, 10).map((t) => {
    const photo = t.photo_url
      ? `<img src="${t.photo_url}" style="width:44px;height:44px;border-radius:50%;object-fit:cover;">`
      : `<div style="width:44px;height:44px;border-radius:50%;background:#e5e7eb;"></div>`;

    return `
      <div class="swiper-slide">
        <div class="card-soft p-4 h-100">
          <div class="d-flex align-items-center gap-3 mb-2">
            ${photo}
            <div>
              <div class="fw-semibold">${escapeHtml(t.name || '')}</div>
              <div class="small text-warning">${renderStars(t.rating || 5)}</div>
            </div>
          </div>
          <div class="text-muted">${escapeHtml(t.review || '')}</div>
        </div>
      </div>
    `;
  }).join('');

  initSwiperOnce('testi-swiper', {
    loop: items.length > 2,
    slidesPerView: 1.1,
    spaceBetween: 14,
    breakpoints: {
      768: { slidesPerView: 2, spaceBetween: 16 },
      1200: { slidesPerView: 3, spaceBetween: 18 }
    },
    pagination: { el: '.testi-swiper .swiper-pagination', clickable: true }
  }, '__testiSwiper');
}

/* HELPERS */
function initSwiperOnce(className, opts, globalKey) {
  if (!window.Swiper) return;
  const el = document.querySelector('.' + className);
  if (!el) return;

  if (window[globalKey] && typeof window[globalKey].destroy === 'function') {
    window[globalKey].destroy(true, true);
  }

  window[globalKey] = new Swiper('.' + className, opts);
}

function normalizeBI(icon) {
  icon = String(icon || '').trim();
  if (!icon) return 'bi bi-stars';
  if (icon.startsWith('bi ')) return icon;
  if (icon.startsWith('bi-')) return 'bi ' + icon;
  return 'bi bi-' + icon;
}

function renderStars(n) {
  const v = Math.max(1, Math.min(5, parseInt(n, 10) || 5));
  let out = '';
  for (let i = 1; i <= 5; i++) {
    out += (i <= v) ? '<i class="bi bi-star-fill"></i>' : '<i class="bi bi-star"></i>';
  }
  return out;
}

function formatINR(val) {
  try {
    return Number(val).toLocaleString('en-IN');
  } catch {
    return val;
  }
}

function escapeHtml(str) {
  return String(str).replace(/[&<>"']/g, s => ({
    '&': '&amp;',
    '<': '&lt;',
    '>': '&gt;',
    '"': '&quot;',
    "'": '&#39;'
  }[s]));
}
</script>
@endpush