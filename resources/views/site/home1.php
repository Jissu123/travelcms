@extends('site.layouts.app')

@section('content')
@php
  $hero   = $sections['hero'] ?? $sections['home_hero'] ?? null;
  $why    = $sections['why'] ?? $sections['why_choose'] ?? $sections['why_choose_us'] ?? null;
  $dest   = $sections['destinations'] ?? $sections['top_destinations'] ?? null;
  $popular= $sections['popular_packages'] ?? $sections['popular'] ?? null;
  $care   = $sections['travel_care'] ?? $sections['care'] ?? null;
  $testi  = $sections['testimonials'] ?? $sections['reviews'] ?? null;
@endphp

@if(($hero->is_active ?? 1)==1)
<section class="hero">
  <div class="swiper hero-swiper">
    <div class="swiper-wrapper" id="heroSlides">
      @if(isset($homeSliders) && count($homeSliders))
        @foreach($homeSliders as $slide)
          <div class="swiper-slide hero-slide">
            <div class="hero-bg-blur" style="background-image:url('{{ $slide->image_url }}');"></div>
            <div class="hero-bg-main" style="background-image:url('{{ $slide->image_url }}');"></div>
            <div class="hero-overlay"></div>

            <div class="container hero-inner">
              <div class="hero-copy text-white">
                @if($slide->title !== '')
                  <h1 class="display-5 fw-bold mb-3">{{ $slide->title }}</h1>
                @endif

                @if($slide->subtitle !== '')
                  <p class="lead mb-0">{{ $slide->subtitle }}</p>
                @endif
              </div>
            </div>
          </div>
        @endforeach
      @else
        <div class="swiper-slide hero-slide hero-skeleton">
          <div class="hero-overlay"></div>
          <div class="container hero-inner">
            <div class="skeleton-line w-50 mb-3"></div>
            <div class="skeleton-line w-75 mb-4"></div>
            <div class="search-box skeleton-box"></div>
          </div>
        </div>
      @endif
    </div>

    <div class="swiper-pagination"></div>
  </div>

  <div class="hero-search-wrap">
    <div class="container">
      <div class="hero-search-center">
        <button type="button" class="hero-search-trigger" id="openHeroSearchModal">
          <span class="hero-search-trigger-icon">
            <i class="bi bi-search"></i>
          </span>

          <span class="hero-search-trigger-text">
            <span class="hero-search-label">Search for </span>
            <span id="typedDestinationText" class="hero-search-typed"></span>
          </span>
        </button>

        <div class="small text-white-50 mt-2 text-center" id="heroSearchSubText">
          @if(isset($homeSliders) && count($homeSliders) && $homeSliders[0]->subtitle !== '')
            {{ $homeSliders[0]->subtitle }}
          @else
            {{ $hero->subtitle ?? '' }}
          @endif
        </div>
      </div>
    </div>
  </div>
</section>
@endif


@if(($why->is_active ?? 1)==1)
<section class="py-5" id="whySection">
  <div class="container">
    <div class="section-kicker">{{ $why->kicker ?? 'Why Choose Us' }}</div>
    <h2 class="section-title">{{ $why->title ?? 'Travel that feels effortless' }}</h2>
    @if($why?->subtitle)
      <div class="text-muted mb-3">{{ $why->subtitle }}</div>
    @endif

    <div class="row g-3" id="whyChooseGrid">
      @for($i=0;$i<6;$i++)
        <div class="col-6 col-lg-2">
          <div class="card-soft text-center p-3 h-100">
            <div class="skeleton-circle mx-auto mb-3"></div>
            <div class="skeleton-line w-75 mx-auto"></div>
          </div>
        </div>
      @endfor
    </div>
  </div>
</section>
@endif


@if(($dest->is_active ?? 1)==1)
<section class="py-5 bg-soft" id="destSection">
  <div class="container">
    <div class="section-kicker">{{ $dest->kicker ?? 'Top Selling Destinations' }}</div>
    <h2 class="section-title">{{ $dest->title ?? 'Choose your vibe' }}</h2>
    @if($dest?->subtitle)
      <div class="text-muted mb-3">{{ $dest->subtitle }}</div>
    @endif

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


@if(($popular->is_active ?? 1)==1)
<section class="py-5" id="popularSection">
  <div class="container">
    <div class="d-flex align-items-end justify-content-between mb-3">
      <div>
        <div class="section-kicker">{{ $popular->kicker ?? 'Most Popular Packages' }}</div>
        <h2 class="section-title mb-0">{{ $popular->title ?? 'Hot picks right now' }}</h2>
        @if($popular?->subtitle)
          <div class="text-muted mt-1">{{ $popular->subtitle }}</div>
        @endif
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


@if(($care->is_active ?? 1)==1)
<section class="py-5 bg-soft">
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


@if(($testi->is_active ?? 1)==1)
<section class="py-5" id="testiSection">
  <div class="container">
    <div class="section-kicker">{{ $testi->kicker ?? 'Testimonials' }}</div>
    <h2 class="section-title">{{ $testi->title ?? 'Loved by travelers' }}</h2>
    @if($testi?->subtitle)
      <div class="text-muted mb-3">{{ $testi->subtitle }}</div>
    @endif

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


{{-- Search Modal --}}
<div class="modal fade hero-search-modal" id="heroSearchModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content border-0 shadow-lg">
      <div class="modal-body p-0">
        <div class="hero-search-modal-card">
          <button type="button" class="btn-close hero-search-close" data-bs-dismiss="modal" aria-label="Close"></button>

          <form action="{{ route('packages.index') }}" method="GET" id="heroSearchFormModal">
            <div class="hero-modal-top-search">
              <span class="hero-modal-search-icon">
                <i class="bi bi-search"></i>
              </span>
              <input
                type="text"
                name="destination"
                id="heroModalDestination"
                class="hero-modal-search-input"
                placeholder="Search for destinations.."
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
                <label class="hero-chip">
                  <input type="radio" name="duration" value="upto-1-day">
                  <span>Upto 1 Day</span>
                </label>

                <label class="hero-chip">
                  <input type="radio" name="duration" value="2-to-3-days">
                  <span>2 to 3 days</span>
                </label>

                <label class="hero-chip">
                  <input type="radio" name="duration" value="3-to-5-days">
                  <span>3 to 5 days</span>
                </label>

                <label class="hero-chip">
                  <input type="radio" name="duration" value="5-to-7-days">
                  <span>5 to 7 days</span>
                </label>

                <label class="hero-chip">
                  <input type="radio" name="duration" value="7-plus-days">
                  <span>7+ Days</span>
                </label>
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
              <button type="submit" class="btn hero-modal-submit-btn">
                Search For Packages
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection


@push('scripts')
<script>
window.TRAVELCMS_HOME_API  = @json(route('api.home'));
window.TRAVELCMS_DEST_BASE = @json(url('/destinations'));
window.TRAVELCMS_PKG_BASE  = @json(url('/packages'));

document.addEventListener('DOMContentLoaded', function () {
  // =========================
  // HERO SWIPER
  // =========================
  if (window.heroSwiper && typeof window.heroSwiper.destroy === 'function') {
    window.heroSwiper.destroy(true, true);
  }

  if (document.querySelector('.hero-swiper') && window.Swiper) {
    window.heroSwiper = new Swiper('.hero-swiper', {
      loop: {{ (isset($homeSliders) && count($homeSliders) > 1) ? 'true' : 'false' }},
      speed: 700,
      autoplay: {
        delay: 3500,
        disableOnInteraction: false
      },
      pagination: {
        el: '.hero-swiper .swiper-pagination',
        clickable: true
      }
    });
  }

  // =========================
  // TYPED SEARCH + MODAL
  // =========================
  const trigger = document.getElementById('openHeroSearchModal');
  const typedEl = document.getElementById('typedDestinationText');
  const modalInput = document.getElementById('heroModalDestination');
  const minRange = document.getElementById('minRange');
  const maxRange = document.getElementById('maxRange');
  const minText = document.getElementById('minRangeText');
  const maxText = document.getElementById('maxRangeText');
  const minHidden = document.getElementById('minPriceHidden');
  const maxHidden = document.getElementById('maxPriceHidden');

  const words = ['Dubai', 'Goa', 'Thailand', 'Bali', 'Kashmir', 'Manali'];
  let wordIndex = 0;
  let charIndex = 0;
  let deleting = false;

  function typeLoop() {
    if (!typedEl) return;

    const currentWord = words[wordIndex];

    if (!deleting) {
      charIndex++;
      typedEl.textContent = currentWord.slice(0, charIndex);

      if (charIndex === currentWord.length) {
        deleting = true;
        setTimeout(typeLoop, 1100);
        return;
      }
    } else {
      charIndex--;
      typedEl.textContent = currentWord.slice(0, charIndex);

      if (charIndex === 0) {
        deleting = false;
        wordIndex = (wordIndex + 1) % words.length;
      }
    }

    setTimeout(typeLoop, deleting ? 45 : 90);
  }

  typeLoop();

  if (trigger) {
    trigger.addEventListener('click', function () {
      const modalEl = document.getElementById('heroSearchModal');
      if (window.bootstrap && modalEl) {
        const modal = new bootstrap.Modal(modalEl);
        modal.show();

        setTimeout(function () {
          if (modalInput) {
            modalInput.focus();
            modalInput.value = words[wordIndex] || '';
            modalInput.select();
          }
        }, 250);
      }
    });
  }

  function syncPriceInputs(changed) {
    if (!minRange || !maxRange) return;

    let minVal = parseInt(minRange.value, 10);
    let maxVal = parseInt(maxRange.value, 10);

    if (minVal > maxVal) {
      if (changed === 'min') {
        maxVal = minVal;
        maxRange.value = maxVal;
      } else {
        minVal = maxVal;
        minRange.value = minVal;
      }
    }

    if (minText) minText.textContent = minVal;
    if (maxText) maxText.textContent = maxVal;
    if (minHidden) minHidden.value = minVal;
    if (maxHidden) maxHidden.value = maxVal;
  }

  if (minRange && maxRange) {
    minRange.addEventListener('input', function () { syncPriceInputs('min'); });
    maxRange.addEventListener('input', function () { syncPriceInputs('max'); });
    syncPriceInputs();
  }

  // =========================
  // LOAD HOME DATA (replace skeletons)
  // =========================
  loadHomeData();
});

async function loadHomeData() {
  try {
    const res = await fetch(window.TRAVELCMS_HOME_API, {
      headers: { 'Accept': 'application/json' }
    });
    const data = await res.json();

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
      1200:{ slidesPerView: 4,   spaceBetween: 18 }
    },
    navigation: { nextEl: '#popNext', prevEl: '#popPrev' }
  }, '__popSwiper');
}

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

    const stars = renderStars(t.rating || 5);

    return `
      <div class="swiper-slide">
        <div class="card-soft p-4 h-100">
          <div class="d-flex align-items-center gap-3 mb-2">
            ${photo}
            <div>
              <div class="fw-semibold">${escapeHtml(t.name || '')}</div>
              <div class="small text-warning">${stars}</div>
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
      1200:{ slidesPerView: 3