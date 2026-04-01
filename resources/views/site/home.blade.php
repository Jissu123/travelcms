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
  $heroSliderVariant = 'circle';

  if (isset($homeSliders) && count($homeSliders)) {
      $firstHeroSlide = collect($homeSliders)->first();
      $heroTitleFallback = $firstHeroSlide->title ?? ($hero->title ?? '');
      $heroSubtitleFallback = $firstHeroSlide->subtitle ?? ($hero->subtitle ?? 'Find your next unforgettable holiday');
      $heroSliderVariant = $firstHeroSlide->variant ?? 'circle';
  } else {
      $heroTitleFallback = $hero->title ?? '';
      $heroSubtitleFallback = $hero->subtitle ?? 'Find your next unforgettable holiday';
  }
@endphp

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/plugins/easy-slides/jquery.easy_slides.css') }}">


@endpush

@if(($hero->is_active ?? 1)==1)
<section class="home-hero-circle" id="secHero">
  <div class="hero-blur-layer"></div>

  <div class="hero-bg-icons">
    <span class="hero-bg-icon icon-1"><i class="bi bi-airplane"></i></span>
    <span class="hero-bg-icon icon-2"><i class="bi bi-geo-alt"></i></span>
    <span class="hero-bg-icon icon-3"><i class="bi bi-camera"></i></span>
    <span class="hero-bg-icon icon-4"><i class="bi bi-suitcase2"></i></span>
    <span class="hero-bg-icon icon-5"><i class="bi bi-compass"></i></span>
    <span class="hero-bg-icon icon-6"><i class="bi bi-stars"></i></span>
  </div>

  <div class="container">
    <div class="home-hero-copy">
      <h1 id="heroActiveTitle">
          {{ __('messages.explore_world') }}
      </h1>

      <p id="heroActiveSubtitle">
          {{ __('messages.find_holiday') }}
      </p>
    </div>

    <div class="hero-circle-shell">
      <div class="hero-circle-loader" id="heroCircleLoader">
        <div class="hero-loader-card">
          <div class="hero-loader-line line-1"></div>
          <div class="hero-loader-line line-2"></div>
          <div class="hero-loader-line line-3"></div>
        </div>
      </div>

      @if($heroSliderVariant === 'one_big_picture')
        <div class="slider slider_one_big_picture hero-easy-slider hero-big-picture-slider" id="homeEasyHero" data-variant="one_big_picture">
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
          @endif

          <div class="next_button"></div>
          <div class="prev_button"></div>
          <div class="nav_indicators"></div>
        </div>
      @else
        <div class="slider slider_circle_10 hero-easy-slider" id="homeEasyHero" data-variant="circle">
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
          @endif

          <div class="next_button"></div>
          <div class="prev_button"></div>
        </div>
      @endif
    </div>
  </div>
</section>

<div class="modal fade hero-image-modal" id="heroImageModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-xl">
    <div class="modal-content">
      <div class="modal-body">
        <div class="hero-image-stage">
          <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3 z-3" data-bs-dismiss="modal" aria-label="Close"></button>

          <button type="button" class="hero-image-nav prev" id="heroImagePrev" aria-label="Previous slide">
            <i class="bi bi-chevron-left"></i>
          </button>

          <img id="heroImageModalImg" src="" alt="Hero Slide">

          <button type="button" class="hero-image-nav next" id="heroImageNext" aria-label="Next slide">
            <i class="bi bi-chevron-right"></i>
          </button>

          <div class="hero-image-counter" id="heroImageCounter">1 / 1</div>
        </div>

        <div class="hero-image-meta">
          <a id="heroImageModalTitleLink" href="#" class="text-decoration-none">
            <h4 id="heroImageModalTitle">Travel Package</h4>
          </a>

          <p id="heroImageModalSubtitle">Explore curated packages.</p>

          <div class="mt-3">
            <a id="heroImageModalBtn" href="#" class="btn btn-warning px-4 py-2 fw-semibold">
              Explore Now
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endif



@if(($why->is_active ?? 1)==1)
<section class="backImage2 hotballon-wrap" id="secWhy">
  <div class="container">
      <!-- <div class="-mt-7">
        <img src="assets/img/Title-Separator.png" alt="Image" class="w-117.5 inline-block" width="470" height="70">
      </div> -->
    <div class="section-kicker">{{ $why->kicker ?? 'Why Choose Us' }}</div>
      
      @php
        $whyTitle = $why->title ?? 'Why Choose Us';
        $whyParts = explode(' ', $whyTitle, 2);
      @endphp

      <h2 class="section-title fancy-heading">
        <span class="text-citrusyellow">{{ $whyParts[0] }}</span>
        {{ $whyParts[1] ?? '' }}
      </h2>
    @if($why?->subtitle)
      <div class="text-muted mb-3">{{ $why->subtitle }}</div>
      
    @endif

    <div class="row g-3" id="whyChooseGrid">
      @for($i=0;$i<6;$i++)
        <div class="col-6 col-lg-2">
          <div class="card-soft text-center p-3">
            <div class="skeleton-circle mx-auto mb-3"></div>
            <div class="skeleton-line w-75 mx-auto"></div>
          </div>
        </div>
      @endfor
    </div>
  </div>
  <div class="hotballon-left">
        <img src="assets/img/hotballon-Left.png" alt="image" width="233" height="333">
    </div>

    <div class="hotballon-right">
        <img src="/assets/img/hotballon-right.png" alt="image" width="110" height="166">
    </div>
</section>
@endif

@if(($dest->is_active ?? 1)==1)
<section class="py-5 bg-soft" id="secDest">
  <div class="container">
    <div class="section-kicker">{{ $dest->kicker ?? 'Top Selling Destinations' }}</div>

    @php
      $destTitle = $dest->title ?? 'Popular Destination';
      $destParts = explode(' ', $destTitle, 2);
    @endphp

    <h2 class="section-title fancy-heading">
      <span class="text-citrusyellow">{{ $destParts[0] }}</span>
      {{ $destParts[1] ?? '' }}
    </h2>

    @if($dest?->subtitle)
      <div class="text-muted mb-3">{{ $dest->subtitle }}</div>
    @endif

    <ul class="nav nav-pills mb-3 tabs">
      <li class="nav-item tabItem">
        <button class="nav-link active" data-bs-toggle="pill" data-bs-target="#domPane" type="button">
          Domestic Destinations
        </button>
      </li>
      <li class="nav-item tabItem">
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

        <div class="text-center mt-3" id="domesticMoreWrap" style="display:none;">
          <button class="btn view-more-btn" type="button" id="domesticMoreBtn">
            <span class="label-text">View More</span>
            <i class="bi bi-chevron-down ms-2"></i>
          </button>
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

        <div class="text-center mt-3" id="internationalMoreWrap" style="display:none;">
          <button class="btn view-more-btn" type="button" id="internationalMoreBtn">
            <span class="label-text">View More</span>
            <i class="bi bi-chevron-down ms-2"></i>
          </button>
        </div>
      </div>
    </div>
  </div>
</section>
@endif

@if(($popular->is_active ?? 1)==1)
<section class="py-5" id="secPopular">
  <div class="container">
    <div class="d-flex align-items-end justify-content-between mb-3">
      <div>
        <div class="section-kicker">{{ $popular->kicker ?? 'Most Popular Packages' }}</div>

        @php
          $popularTitle = $popular->title ?? 'Hot picks right now';
          $popularParts = explode(' ', $popularTitle, 2);
        @endphp

        <h2 class="section-title fancy-heading mb-0">
          <span class="text-citrusyellow">{{ $popularParts[0] }}</span>
          {{ $popularParts[1] ?? '' }}
        </h2>

        @if($popular?->subtitle)
          <div class="text-muted mt-1">{{ $popular->subtitle }}</div>
        @endif
      </div>
    </div>

    <div class="popular-carousel" id="popularCarousel">
      <button class="popular-nav prev" id="popularPrevBtn" type="button" aria-label="Previous">
        <!-- <i class="bi bi-chevron-left"></i> -->
      </button>

      <div class="popular-viewport" id="popularViewport">
        <div class="popular-track" id="popularSlidesTrack">
          @for($i=0;$i<4;$i++)
            <div class="popular-slide">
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

      <button class="popular-nav next" id="popularNextBtn" type="button" aria-label="Next">
        <!-- <i class="bi bi-chevron-right"></i> -->
      </button>
    </div>
  </div>
</section>
@endif

@if(($care->is_active ?? 1)==1)
<section class="py-5 bg-soft" id="secCare">
  <div class="container text-center">
    <div class="section-kicker">{{ $care->kicker ?? 'Your Travel, Our Care' }}</div>

    @php
      $careTitle = $care->title ?? 'Your Travel, Our Care';
      $careParts = explode(' ', $careTitle, 2);
    @endphp

    <h2 class="section-title fancy-heading">
      <span class="text-citrusyellow">{{ $careParts[0] }}</span>
      {{ $careParts[1] ?? '' }}
    </h2>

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

@if(($testi->is_active ?? 1)==1)
<section class="py-5" id="secTesti">
  <div class="container">
    <div class="section-kicker">{{ $testi->kicker ?? 'Testimonials' }}</div>

    @php
      $testiTitle = $testi->title ?? 'Loved by travelers';
      $testiParts = explode(' ', $testiTitle, 2);
    @endphp

    <h2 class="section-title fancy-heading">
      <span class="text-citrusyellow">{{ $testiParts[0] }}</span>
      {{ $testiParts[1] ?? '' }}
    </h2>

    @if($testi?->subtitle)
      <div class="text-muted mb-3">{{ $testi->subtitle }}</div>
    @endif

    <div class="swiper testi-swiper">
      <div class="swiper-wrapper" id="testiSlides">
        @for($i=0;$i<6;$i++)
          <div class="swiper-slide">
            <div class="card-soft p-4">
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

@endsection

@push('scripts')
<script src="{{ asset('assets/plugins/easy-slides/easy_slides.js') }}"></script>

<script>
window.TRAVELCMS_HOME_API = @json(url('/api/home'));
window.TRAVELCMS_DEST_BASE = @json(url('/destinations'));
window.TRAVELCMS_PKG_BASE  = @json(url('/packages'));

let heroModalIndex = 0;

document.addEventListener('DOMContentLoaded', function () {
  initEasyHeroSlider();
  initHeroImageModal();
  initHeaderSearchModal();
  initSearchTypingAnimation();
  initRangeSync();
  loadHomeData();
});

function initEasyHeroSlider() {
  const slider = document.getElementById('homeEasyHero');
  const loader = document.getElementById('heroCircleLoader');
  const titleEl = document.getElementById('heroActiveTitle');
  const subtitleEl = document.getElementById('heroActiveSubtitle');

  if (!slider) return;

  const slides = Array.from(slider.querySelectorAll('.hero-easy-slide-item'));
  const variant = slider.dataset.variant || 'circle';

  window.heroGallerySlides = slides.map((slide) => {
    const img = slide.querySelector('img');
    const title = slide.getAttribute('data-title') || '';
    const customLink = slide.getAttribute('data-link') || '';

    return {
      src: img ? img.getAttribute('src') : '',
      alt: img ? (img.getAttribute('alt') || 'Hero Slide') : 'Hero Slide',
      title: title,
      subtitle: slide.getAttribute('data-subtitle') || '',
      link: customLink || buildHeroPackageUrl(title)
    };
  });

  const revealHeroSlider = () => {
    slider.classList.add('is-ready');
    if (loader) loader.classList.add('is-hidden');
  };

  const syncHeroText = () => {
    const active = slider.querySelector('.hero-easy-slide-item.active') || slides[0];
    if (!active) return;

    const title = active.getAttribute('data-title') || @json($heroTitleFallback);
    const subtitle = active.getAttribute('data-subtitle') || @json($heroSubtitleFallback);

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

  slides.forEach((slide, index) => {
    const img = slide.querySelector('img');
    if (!img || img.dataset.modalBound === '1') return;

    img.dataset.modalBound = '1';

    img.addEventListener('click', function (e) {
      if (!slide.classList.contains('active')) return;
      e.preventDefault();
      e.stopPropagation();
      openHeroImageModal(index);
    });
  });

  if (typeof EasySlides === 'function') {
    EasySlides('#homeEasyHero', {
      autoplay: slides.length > 1,
      timeout: 4200,
      show: variant === 'one_big_picture' ? 5 : 13,
      loop: variant === 'one_big_picture' ? false : true,
      touchevents: true,
      delayaftershow: 300,
      startslide: 0,
      stepbystep: variant === 'one_big_picture' ? false : true,
      aftershow: function () {
        syncHeroText();
      }
    });

    setTimeout(syncHeroText, 250);
  } else {
    revealHeroSlider();
  }
}

function buildHeroPackageUrl(title) {
  const safeTitle = String(title || '').trim();
  return `${window.TRAVELCMS_PKG_BASE}?destination=${encodeURIComponent(safeTitle)}`;
}

function initHeroImageModal() {
  const modalEl = document.getElementById('heroImageModal');
  const prevBtn = document.getElementById('heroImagePrev');
  const nextBtn = document.getElementById('heroImageNext');

  if (!modalEl || !window.bootstrap) return;

  if (prevBtn) {
    prevBtn.addEventListener('click', function () {
      changeHeroImageModal(-1);
    });
  }

  if (nextBtn) {
    nextBtn.addEventListener('click', function () {
      changeHeroImageModal(1);
    });
  }

  document.addEventListener('keydown', function (e) {
    if (!modalEl.classList.contains('show')) return;
    if (e.key === 'ArrowLeft') changeHeroImageModal(-1);
    if (e.key === 'ArrowRight') changeHeroImageModal(1);
  });
}

function openHeroImageModal(index) {
  const modalEl = document.getElementById('heroImageModal');
  if (!modalEl || !window.bootstrap || !Array.isArray(window.heroGallerySlides) || !window.heroGallerySlides.length) return;

  heroModalIndex = index;
  renderHeroImageModal();

  const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
  modal.show();
}

function changeHeroImageModal(step) {
  if (!Array.isArray(window.heroGallerySlides) || !window.heroGallerySlides.length) return;

  const total = window.heroGallerySlides.length;
  heroModalIndex = (heroModalIndex + step + total) % total;
  renderHeroImageModal();
}

function renderHeroImageModal() {
  const slides = window.heroGallerySlides || [];
  if (!slides.length) return;

  const item = slides[heroModalIndex];
  const imgEl = document.getElementById('heroImageModalImg');
  const titleEl = document.getElementById('heroImageModalTitle');
  const subtitleEl = document.getElementById('heroImageModalSubtitle');
  const counterEl = document.getElementById('heroImageCounter');
  const titleLinkEl = document.getElementById('heroImageModalTitleLink');
  const btnEl = document.getElementById('heroImageModalBtn');

  const finalUrl = item.link || buildHeroPackageUrl(item.title);

  if (imgEl) {
    imgEl.src = item.src || '';
    imgEl.alt = item.alt || item.title || 'Hero Slide';
  }

  if (titleEl) titleEl.textContent = item.title || 'Travel Package';
  if (subtitleEl) subtitleEl.textContent = item.subtitle || 'Explore curated packages for this destination.';
  if (counterEl) counterEl.textContent = (heroModalIndex + 1) + ' / ' + slides.length;
  if (titleLinkEl) titleLinkEl.href = finalUrl;

  if (btnEl) {
    btnEl.href = finalUrl;
    btnEl.textContent = item.title ? `Book ${item.title}` : 'Explore Now';
  }
}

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

function initSearchTypingAnimation() {
  const input = document.getElementById('heroModalDestination');
  if (!input) return;

  const words = ['Dubai', 'Goa', 'Thailand', 'Bali', 'Kashmir', 'Manali', 'Singapore'];
  let wordIndex = 0;
  let charIndex = 0;
  let deleting = false;

  function tick() {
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

/* ---------- HOME DATA ---------- */

async function loadHomeData() {
  try {
    const res = await fetch(window.TRAVELCMS_HOME_API, {
      headers: { 'Accept': 'application/json' }
    });

    const data = await res.json();
    console.log('HOME API RESPONSE:', data);

    applySectionVisibility(data.sections || {});

    const whyItems = normalizeWhyItems(data);
    const domesticItems = normalizeDomesticItems(data);
    const internationalItems = normalizeInternationalItems(data);
    const popularItems = normalizePopularItems(data);
    const testimonialItems = normalizeTestimonialItems(data);

    renderWhy(whyItems);
    renderDestinations('domesticGrid', domesticItems);
    renderDestinations('internationalGrid', internationalItems);
    renderPopularPackages(popularItems);
    renderTestimonials(testimonialItems);
    updateAllPrices(); // 🔥 ADD THIS


  } catch (e) {
    console.error('Home API load failed:', e);
    // API fail ho to skeleton blank hone ke bajay fallback text/card dikhao
    renderWhy([], true);
    renderDestinations('domesticGrid', [], true);
    renderDestinations('internationalGrid', [], true);
    renderPopularPackages([], true);
    renderTestimonials([], true);
  }
}

/* ---------- NORMALIZERS ---------- */

function normalizeWhyItems(data) {
  const raw =
    data.why ||
    data.whyChoose ||
    data.why_choose ||
    data.why_choose_us ||
    [];

  return Array.isArray(raw) ? raw : [];
}

function normalizeDomesticItems(data) {
  const raw =
    (data.destinations && data.destinations.domestic) ||
    data.domesticDestinations ||
    data.domestic ||
    [];

  return Array.isArray(raw) ? raw : [];
}

function normalizeInternationalItems(data) {
  const raw =
    (data.destinations && data.destinations.international) ||
    data.internationalDestinations ||
    data.international ||
    [];

  return Array.isArray(raw) ? raw : [];
}

function normalizePopularItems(data) {
  const raw =
    data.popularPackages ||
    data.popular_packages ||
    data.popular ||
    data.packages ||
    [];

  return Array.isArray(raw) ? raw : [];
}

function normalizeTestimonialItems(data) {
  const raw =
    data.testimonials ||
    data.reviews ||
    data.review ||
    [];

  return Array.isArray(raw) ? raw : [];
}

/* ---------- SECTION VISIBILITY ---------- */

function applySectionVisibility(sections) {
  const map = {
    secHero: ['hero', 'home_hero'],
    secWhy: ['why', 'why_choose', 'why_choose_us'],
    secDest: ['destinations', 'top_destinations'],
    secPopular: ['popular_packages', 'popular'],
    secCare: ['travel_care', 'care'],
    secTesti: ['testimonials', 'reviews']
  };

  Object.keys(map).forEach((secId) => {
    const el = document.getElementById(secId);
    if (!el) return;

    const keys = map[secId];
    let isActive = null;

    keys.forEach((k) => {
      if (sections && sections[k] && typeof sections[k].is_active !== 'undefined') {
        isActive = parseInt(sections[k].is_active, 10);
      }
    });

    if (isActive === 0) {
      el.style.display = 'none';
    } else {
      el.style.display = '';
    }
  });
}

/* ---------- RENDERERS ---------- */

function renderWhy(items, fallbackMode = false) {
  const grid = document.getElementById('whyChooseGrid');
  const sec = document.getElementById('secWhy');
  if (!grid) return;

  if (!items.length) {
    if (fallbackMode) {
      grid.innerHTML = `
        <div class="col-12">
          <div class="card-soft p-4 text-muted small">Why Choose Us data not available right now.</div>
        </div>
      `;
    }
    return;
  }

  if (sec) sec.style.display = '';

  grid.innerHTML = items.map((i) => {
    const icon = normalizeBI(i.icon || 'bi-stars');
    return `
      <div class="col-6 col-lg-2">
        <div class="why-card text-center p-3 h-100">
          <div class="icon-bubble mx-auto mb-3">
            <span class="icon-bubble-pulse"></span>
            <span class="shine"></span>
            <i class="${icon}"></i>
          </div>
          <div class="fw-semibold small">${escapeHtml(i.title || i.name || '')}</div>
        </div>
      </div>
    `;
  }).join('');
}

function renderDestinations(gridId, items, fallbackMode = false) {
  const grid = document.getElementById(gridId);
  const sec = document.getElementById('secDest');
  if (!grid) return;

  if (!items || !items.length) {
    if (fallbackMode) {
      grid.innerHTML = `
        <div class="col-12">
          <div class="card-soft p-4 text-muted small">No destinations available right now.</div>
        </div>
      `;
    } else {
      grid.innerHTML = '';
    }
    return;
  }

  if (sec) sec.style.display = '';

  const isDomestic = gridId === 'domesticGrid';
  const moreWrap = document.getElementById(isDomestic ? 'domesticMoreWrap' : 'internationalMoreWrap');
  const moreBtn = document.getElementById(isDomestic ? 'domesticMoreBtn' : 'internationalMoreBtn');

  if (moreWrap) {
    moreWrap.style.display = items.length > 8 ? '' : 'none';
  }

  grid.innerHTML = items.map((d, index) => {
    const img = d.image_url || d.image || '/assets/img/no-image.jpg';
    const slug = d.slug || d.name || d.title || '';
    const href = `${window.TRAVELCMS_DEST_BASE}/${encodeURIComponent(slug)}`;
    const title = escapeHtml(d.name || d.title || '');
    const price = formatINR(d.starting_price || d.price || 0);
    const rawDesc = d.short_desc ?? d.short_description ?? '';
    const desc = escapeHtml(String(rawDesc).trim());

    const hiddenClass = index >= 8 ? 'extra-destination extra-hidden' : '';

    return `
      <div class="col-6 col-lg-3 destination-col ${hiddenClass}">
        <a href="${href}" class="spotLightCard text-decoration-none d-flex flex-column h-100">
          <div class="spotLightImage">
            <img
              loading="lazy"
              src="${img}"
              alt="${title}"
              onerror="this.onerror=null;this.src='/assets/img/no-image.jpg';"
            >
          </div>

          <div class="spotLightText">
            <div class="spotLightTextBody">
              <h2>${title}</h2>
            
                <p>Starting @ 
                  <span class="price" data-price="${d.starting_price}">
                    ₹${price}*
                  </span>
                </p>
              ${desc ? `<p class="appendTop15">${desc}</p>` : ''}
            </div>

            <div class="spotLightTextFoot">
              <span class="primaryBtn appendTop15">Explore Now</span>
            </div>
          </div>
        </a>
      </div>
    `;
  }).join('');

  if (moreBtn) {
    moreBtn.onclick = function () {
      const hiddenCards = Array.from(grid.querySelectorAll('.extra-destination'));
      const expanded = grid.classList.contains('expanded');

      if (expanded) {
        hiddenCards.forEach((card, i) => {
          setTimeout(() => {
            card.classList.remove('extra-show');
            card.classList.add('extra-hidden');
          }, i * 40);
        });

        grid.classList.remove('expanded');
        moreBtn.classList.remove('expanded');
        moreBtn.querySelector('.label-text').textContent = 'View More';
      } else {
        hiddenCards.forEach((card, i) => {
          setTimeout(() => {
            card.classList.remove('extra-hidden');
            card.classList.add('extra-show');
          }, i * 60);
        });

        grid.classList.add('expanded');
        moreBtn.classList.add('expanded');
        moreBtn.querySelector('.label-text').textContent = 'View Less';
      }
    };
  }
}

let popularSliderState = {
  items: [],
  current: 0,
  originalCount: 0,
  cloneCount: 0,
  perView: 4,
  gap: 24,
  step: 0,
  autoTimer: null,
  isDragging: false,
  startX: 0,
  currentTranslate: 0,
  prevTranslate: 0,
  dragMoved: false,
  suppressClick: false,
  pointerId: null,
  bound: false
};

function getPopularSliderConfig() {
  if (window.innerWidth <= 767) return { perView: 1, gap: 12 };
  if (window.innerWidth <= 991) return { perView: 2, gap: 18 };
  if (window.innerWidth <= 1199) return { perView: 3, gap: 20 };
  return { perView: 4, gap: 24 };
}

function stopPopularAuto() {
  clearInterval(popularSliderState.autoTimer);
}

function startPopularAuto() {
  stopPopularAuto();

  if (popularSliderState.originalCount <= popularSliderState.perView) return;

  popularSliderState.autoTimer = setInterval(() => {
    popularNextSlide();
  }, 3200);
}

function setPopularTrackPosition(animate = true, dragOffset = 0) {
  const track = document.getElementById('popularSlidesTrack');
  if (!track) return;

  track.style.transition = animate ? 'transform 0.5s ease' : 'none';
  track.style.transform = `translate3d(${(-popularSliderState.current * popularSliderState.step) + dragOffset}px,0,0)`;
}

function updatePopularMetrics() {
  const carousel = document.getElementById('popularCarousel');
  const track = document.getElementById('popularSlidesTrack');
  const firstSlide = track ? track.querySelector('.popular-slide') : null;
  if (!carousel || !track || !firstSlide) return;

  const cfg = getPopularSliderConfig();
  popularSliderState.perView = cfg.perView;
  popularSliderState.gap = cfg.gap;

  carousel.style.setProperty('--popular-cards', cfg.perView);
  carousel.style.setProperty('--popular-gap', `${cfg.gap}px`);

  const rect = firstSlide.getBoundingClientRect();
  popularSliderState.step = rect.width + cfg.gap;
}

function createPopularPackageCard(p) {
  const img = p.image_url || p.image || p.hero_image || p.image_path || '/assets/img/no-image.jpg';
  const slug = p.slug || p.title || p.name || '';
  const href = `${window.TRAVELCMS_PKG_BASE}/${encodeURIComponent(slug)}`;

  const badge = escapeHtml(
    p.badge ||
    p.tag ||
    p.package_type ||
    p.category ||
    'POPULAR'
  );

  const title = escapeHtml(p.title || p.name || '');

  const subtitle = escapeHtml(
    p.subtitle ||
    p.sub_title ||
    p.destination ||
    p.duration ||
    `${p.duration_nights || 0}N / ${p.duration_days || 0}D`
  );

  const price = formatINR(p.price || p.price_from || p.starting_price || 0);

  return `
    <div class="popular-slide">
      <div class="packagesCard">
        <a href="${href}" class="track text-decoration-none d-block h-100 package-link">
          <div class="packagesImage">
            <img
              loading="lazy"
              draggable="false"
              src="${img}"
              alt="${title}"
              onerror="this.onerror=null;this.src='/assets/img/no-image.jpg';"
            >
            <span class="absTag">${badge}</span>
          </div>

          <div class="packagesDetail">
            <div class="packagesDetailTop">
              <h2>${title}</h2>
              <h3>${subtitle}</h3>
              
              <p class="appendTop10">
                Starting @ 
                <span class="price" data-price="${p.price}">
                  ₹${price}*
                </span>
              </p>
            </div>

            <div class="packagesDetailBottom appendTop10">
              <span class="primaryBtn">Explore Now</span>
            </div>
          </div>
        </a>
      </div>
    </div>
  `;
}

function buildPopularInfiniteTrack(items) {
  const track = document.getElementById('popularSlidesTrack');
  const carousel = document.getElementById('popularCarousel');
  if (!track || !carousel) return;

  const cfg = getPopularSliderConfig();
  popularSliderState.perView = cfg.perView;
  popularSliderState.gap = cfg.gap;
  popularSliderState.originalCount = items.length;
  popularSliderState.cloneCount = Math.min(cfg.perView, items.length);

  carousel.style.setProperty('--popular-cards', cfg.perView);
  carousel.style.setProperty('--popular-gap', `${cfg.gap}px`);

  const originals = items.map(createPopularPackageCard);
  const clonesBefore = items.slice(-popularSliderState.cloneCount).map(createPopularPackageCard);
  const clonesAfter = items.slice(0, popularSliderState.cloneCount).map(createPopularPackageCard);

  track.innerHTML = [...clonesBefore, ...originals, ...clonesAfter].join('');

  popularSliderState.current = popularSliderState.cloneCount;

  requestAnimationFrame(() => {
    updatePopularMetrics();
    setPopularTrackPosition(false);
    bindPopularSliderEvents();
    startPopularAuto();
  });
}

function normalizePopularInfiniteLoop() {
  if (popularSliderState.current >= popularSliderState.originalCount + popularSliderState.cloneCount) {
    popularSliderState.current -= popularSliderState.originalCount;
    setPopularTrackPosition(false);
  }

  if (popularSliderState.current < popularSliderState.cloneCount) {
    popularSliderState.current += popularSliderState.originalCount;
    setPopularTrackPosition(false);
  }
}

function popularNextSlide() {
  if (popularSliderState.originalCount <= popularSliderState.perView) return;
  popularSliderState.current += 1;
  setPopularTrackPosition(true);
}

function popularPrevSlide() {
  if (popularSliderState.originalCount <= popularSliderState.perView) return;
  popularSliderState.current -= 1;
  setPopularTrackPosition(true);
}

function bindPopularSliderEvents() {
  if (popularSliderState.bound) return;

  const track = document.getElementById('popularSlidesTrack');
  const prevBtn = document.getElementById('popularPrevBtn');
  const nextBtn = document.getElementById('popularNextBtn');
  const viewport = document.getElementById('popularViewport');

  if (!track || !prevBtn || !nextBtn || !viewport) return;

  prevBtn.addEventListener('click', () => {
    stopPopularAuto();
    popularPrevSlide();
    setTimeout(startPopularAuto, 1600);
  });

  nextBtn.addEventListener('click', () => {
    stopPopularAuto();
    popularNextSlide();
    setTimeout(startPopularAuto, 1600);
  });

  track.addEventListener('transitionend', normalizePopularInfiniteLoop);

  viewport.addEventListener('dragstart', (e) => e.preventDefault());

  track.addEventListener('click', function (e) {
    if (popularSliderState.suppressClick) {
      e.preventDefault();
      e.stopPropagation();
      popularSliderState.suppressClick = false;
    }
  }, true);

  const onPointerDown = (e) => {
    if (e.button !== undefined && e.button !== 0) return;

    popularSliderState.isDragging = true;
    popularSliderState.dragMoved = false;
    popularSliderState.suppressClick = false;
    popularSliderState.pointerId = e.pointerId;
    popularSliderState.startX = e.clientX;
    popularSliderState.prevTranslate = -popularSliderState.current * popularSliderState.step;
    popularSliderState.currentTranslate = popularSliderState.prevTranslate;

    stopPopularAuto();
    track.style.transition = 'none';
    viewport.classList.add('dragging');
  };

  const onPointerMove = (e) => {
    if (!popularSliderState.isDragging) return;
    if (popularSliderState.pointerId !== null && e.pointerId !== popularSliderState.pointerId) return;

    const movedBy = e.clientX - popularSliderState.startX;

    if (Math.abs(movedBy) > 4) {
      popularSliderState.dragMoved = true;
    }

    popularSliderState.currentTranslate = popularSliderState.prevTranslate + movedBy;
    track.style.transform = `translate3d(${popularSliderState.currentTranslate}px,0,0)`;
  };

  const onPointerUp = (e) => {
    if (!popularSliderState.isDragging) return;
    if (popularSliderState.pointerId !== null && e.pointerId !== popularSliderState.pointerId) return;

    const movedBy = popularSliderState.currentTranslate - popularSliderState.prevTranslate;

    popularSliderState.isDragging = false;
    popularSliderState.pointerId = null;
    viewport.classList.remove('dragging');

    const threshold = popularSliderState.step * 0.15;
    const wasDragged = Math.abs(movedBy) > threshold;

    if (wasDragged) {
      popularSliderState.suppressClick = true;

      if (movedBy < 0) {
        popularNextSlide();
      } else {
        popularPrevSlide();
      }
    } else {
      popularSliderState.suppressClick = false;
      setPopularTrackPosition(true);
    }

    setTimeout(() => {
      popularSliderState.dragMoved = false;
      startPopularAuto();
    }, 250);
  };

  viewport.addEventListener('pointerdown', onPointerDown);
  window.addEventListener('pointermove', onPointerMove);
  window.addEventListener('pointerup', onPointerUp);
  window.addEventListener('pointercancel', onPointerUp);

  viewport.addEventListener('mouseenter', stopPopularAuto);
  viewport.addEventListener('mouseleave', startPopularAuto);

  popularSliderState.bound = true;
}

function renderPopularPackages(items, fallbackMode = false) {
  const track = document.getElementById('popularSlidesTrack');
  const sec = document.getElementById('secPopular');
  if (!track) return;

  popularSliderState.items = Array.isArray(items) ? items.slice(0, 10) : [];

  if (!popularSliderState.items.length) {
    stopPopularAuto();

    if (fallbackMode) {
      track.innerHTML = `
        <div class="popular-slide">
          <div class="card-soft p-4 text-muted small">No packages available right now.</div>
        </div>
      `;
    } else {
      track.innerHTML = '';
    }
    return;
  }

  if (sec) sec.style.display = '';
  buildPopularInfiniteTrack(popularSliderState.items);
}

window.addEventListener('resize', function () {
  if (!popularSliderState.items.length) return;
  stopPopularAuto();
  clearTimeout(window.__popularResizeTimer);
  window.__popularResizeTimer = setTimeout(() => {
    buildPopularInfiniteTrack(popularSliderState.items);
  }, 220);
});

function renderTestimonials(items, fallbackMode = false) {
  const wrap = document.getElementById('testiSlides');
  const sec = document.getElementById('secTesti');
  if (!wrap) return;

  if (!items.length) {
    if (fallbackMode) {
      wrap.innerHTML = `
        <div class="swiper-slide">
          <div class="card-soft p-4 text-muted small">No testimonials available right now.</div>
        </div>
      `;
    }
    return;
  }

  if (sec) sec.style.display = '';

  wrap.innerHTML = items.slice(0, 10).map((t) => {
    const photo = t.photo_url
      ? `<img src="${t.photo_url}" style="width:44px;height:44px;border-radius:50%;object-fit:cover;">`
      : `<div style="width:44px;height:44px;border-radius:50%;background:#e5e7eb;"></div>`;

    return `
      <div class="swiper-slide">
        <div class="card-soft p-4">
          <div class="d-flex align-items-center gap-3 mb-2">
            ${photo}
            <div>
              <div class="fw-semibold">${escapeHtml(t.name || '')}</div>
              <div class="small text-warning">${renderStars(t.rating || 5)}</div>
            </div>
          </div>
          <div class="text-muted">${escapeHtml(t.review || t.message || '')}</div>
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
  try { return Number(val).toLocaleString('en-IN'); } catch { return val; }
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