@extends('site.layouts.app')

@section('content')
@php
    use Illuminate\Support\Facades\Storage;
    use Illuminate\Support\Facades\Route;
    use Illuminate\Support\Str;

    $resolveImage = function ($path, $fallback = 'assets/img/example.png') {
        if (empty($path)) return asset($fallback);
        if (Str::startsWith($path, ['http://', 'https://', '//'])) return $path;
        if (Str::startsWith($path, ['assets/', 'images/', 'img/'])) return asset($path);
        return Storage::url($path);
    };

    $heroImg = $resolveImage($destination->hero_image ?? $destination->image_path ?? $destination->image ?? null);

    $rawBanners = $destination->banner_images ?? [];

    if (is_string($rawBanners)) {
        $decoded = json_decode($rawBanners, true);
        $rawBanners = is_array($decoded) ? $decoded : [];
    }

    $heroSlides = collect($rawBanners)
        ->filter()
        ->map(function ($img) use ($resolveImage) {
            return $resolveImage($img);
        })
        ->values();

    if ($heroSlides->isEmpty()) {
        $heroSlides = collect([
            $resolveImage($destination->image_path ?? $destination->image ?? null, 'assets/img/example.png')
        ]);
    }
@endphp

<div class="destination-show-page page-loading" id="destinationPage">

    <div class="page-skeleton">
        <div class="sk-block hero sk-anim"></div>

        <div class="container py-3">
            <div class="sk-line" style="width:280px"></div>
        </div>

        <section class="section-space">
            <div class="container">
                <div class="sk-line lg sk-anim" style="width:320px"></div>
                <div class="row g-4 mt-1">
                    @for($i = 0; $i < 3; $i++)
                        <div class="col-lg-4 col-md-6">
                            <div class="sk-card">
                                <div class="sk-card-img sk-anim"></div>
                                <div class="sk-card-body">
                                    <div class="sk-line lg sk-anim" style="width:70%"></div>
                                    <div class="sk-line sk-anim" style="width:35%"></div>
                                    <div class="sk-line sm sk-anim" style="width:100%"></div>
                                    <div class="sk-line sm sk-anim" style="width:85%"></div>
                                    <div class="sk-line sm sk-anim" style="width:90%"></div>
                                    <div class="sk-btn sk-anim mt-3"></div>
                                </div>
                            </div>
                        </div>
                    @endfor
                </div>
            </div>
        </section>

        <section class="pb-5">
            <div class="container">
                <div class="row g-4">
                    @for($i = 0; $i < 5; $i++)
                        <div class="col-md-6 col-lg">
                            <div class="why-card">
                                <div class="sk-circle sk-anim"></div>
                                <div class="sk-line sk-anim" style="width:80%;margin:0 auto 10px"></div>
                                <div class="sk-line sm sk-anim" style="width:55%;margin:0 auto"></div>
                            </div>
                        </div>
                    @endfor
                </div>
            </div>
        </section>
    </div>

    <div class="page-real">
        <section class="hero-banner-carousel-wrap">
            <div id="destinationHeroCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="3000">
                <div class="carousel-inner">
                    @foreach($heroSlides as $index => $slide)
                        <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                            <div class="hero-banner-slide" style="background-image:url('{{ $slide }}');"></div>
                        </div>
                    @endforeach
                </div>

                @if($heroSlides->count() > 1)
                    <button class="carousel-control-prev" type="button" data-bs-target="#destinationHeroCarousel" data-bs-slide="prev">
                        <span class="hero-nav-btn">
                            <i class="bi bi-chevron-left"></i>
                        </span>
                    </button>

                    <button class="carousel-control-next" type="button" data-bs-target="#destinationHeroCarousel" data-bs-slide="next">
                        <span class="hero-nav-btn">
                            <i class="bi bi-chevron-right"></i>
                        </span>
                    </button>
                @endif
            </div>
        </section>

        @if(session('success'))
            <div class="container mt-3">
                <div class="alert alert-success rounded-4">{{ session('success') }}</div>
            </div>
        @endif

        @if($errors->any())
            <div class="container mt-3">
                <div class="alert alert-danger rounded-4">
                    <ul class="mb-0 ps-3">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <div class="breadcrumb-bar">
            <div class="container">
                <ul class="custom-breadcrumb">
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li class="separator">/</li>
                    <li><a href="{{ route('destinations.index') }}">Destinations</a></li>
                    <li class="separator">/</li>
                    <li>{{ $destination->name }}</li>
                </ul>
            </div>
        </div>

        <section class="section-space">
            <div class="container">
                <h2 class="section-title fancy-heading">
                    <span class="text-citrusyellow">Top Selling</span> {{ $destination->name }} Packages
                </h2>

                <div class="row g-4">
                    @forelse($destination->packages as $p)
                        @php
                            $pkgTitle = $p->title ?? $p->name ?? $p->package_name ?? 'Package';
                            $pkgPrice = $p->detail_offer_price ?? $p->offer_price ?? $p->sale_price ?? $p->starting_price ?? $p->price ?? 0;
                            $pkgOldPrice = $p->detail_strike_price ?? $p->actual_price ?? $p->mrp_price ?? $p->strike_price ?? null;
                            $pkgImage = $resolveImage($p->image_path ?? $p->image ?? null);
                            $pkgDuration = $p->detail_duration_text ?? $p->duration_text ?? '03N/04D';
                            $pkgBadge = $p->badge_text ?? 'Special Deal';

                            $pkgUrl = '#';

                            if (!empty($p->slug) && !empty($destination->slug) && Route::has('packages.show')) {
                                $pkgUrl = route('packages.show', [
                                    'destinationSlug' => $destination->slug,
                                    'packageSlug'     => $p->slug,
                                ]);
                            } elseif (!empty($p->slug) && Route::has('packages.show.legacy')) {
                                $pkgUrl = route('packages.show.legacy', $p->slug);
                            } elseif (Route::has('packages.index')) {
                                $pkgUrl = route('packages.index', ['destination' => $destination->name]);
                            }

                            $pkgShortDesc = $p->short_desc ?? $p->short_description ?? 'A perfect holiday package.';
                        @endphp

                        <div class="col-lg-4 col-md-6">
                            <div class="package-card">
                                <div class="package-img-wrap">
                                    <span class="deal-badge">{{ $pkgBadge }}</span>
                                    <span class="duration-badge">{{ $pkgDuration }}</span>

                                    <a href="{{ $pkgUrl }}" class="package-img-link">
                                        <img src="{{ $pkgImage }}" alt="{{ $pkgTitle }}">
                                    </a>
                                </div>

                                <div class="package-body">
                                    <div class="title-price-row">
                                        <h3 class="package-title-card">
                                            <a href="{{ $pkgUrl }}" class="package-title-link">{{ $pkgTitle }}</a>
                                        </h3>

                                        <div class="price-box">
                                            <span class="price">₹{{ number_format((float) $pkgPrice) }}</span>
                                            <span class="gst-note">
                                                @if($pkgOldPrice)
                                                    <del class="text-muted">₹{{ number_format((float) $pkgOldPrice) }}</del>
                                                @else
                                                    gst excluded
                                                @endif
                                            </span>
                                        </div>
                                    </div>

                                    <p class="pkg-short-desc">{{ $pkgShortDesc }}</p>

                                    <div class="icon-row">
                                        <i class="bi bi-airplane-engines gray"></i>
                                        <i class="bi bi-building"></i>
                                        <i class="bi bi-car-front"></i>
                                        <i class="bi bi-camera"></i>
                                    </div>
                                </div>

                                <div class="package-footer">
                                    <button type="button"
                                            class="cta-btn open-quote-modal"
                                            data-bs-toggle="modal"
                                            data-bs-target="#quoteModal"
                                            data-package="{{ $pkgTitle }}">
                                        GET FREE QUOTE
                                    </button>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12">
                            <div class="alert alert-warning rounded-4">No packages available right now.</div>
                        </div>
                    @endforelse
                </div>
            </div>
        </section>

        <section class="pb-5">
            <div class="container">
                <div class="row g-4 align-items-center">
                    <div class="col-lg-3">
                        <h2 class="section-title fancy-heading">
                            Why choose<br>
                            <span class="text-citrusyellow">Holiday Package Deal?</span>
                        </h2>
                    </div>

                    <div class="col-lg-9">
                        <div class="row g-4">
                            <div class="col-md-6 col-lg-3 col-xl">
                                <div class="why-card">
                                    <div class="why-icon"><i class="bi bi-airplane"></i></div>
                                    <h6>ALL INCLUSIVE<br>RATES</h6>
                                </div>
                            </div>
                            <div class="col-md-6 col-lg-3 col-xl">
                                <div class="why-card">
                                    <div class="why-icon"><i class="bi bi-tag"></i></div>
                                    <h6>EXCITING<br>DEALS</h6>
                                </div>
                            </div>
                            <div class="col-md-6 col-lg-3 col-xl">
                                <div class="why-card">
                                    <div class="why-icon"><i class="bi bi-headset"></i></div>
                                    <h6>24/7<br>SUPPORT</h6>
                                </div>
                            </div>
                            <div class="col-md-6 col-lg-3 col-xl">
                                <div class="why-card">
                                    <div class="why-icon"><i class="bi bi-fork-knife"></i></div>
                                    <h6>AUTHENTIC<br>FOOD</h6>
                                </div>
                            </div>
                            <div class="col-md-6 col-lg-3 col-xl">
                                <div class="why-card">
                                    <div class="why-icon"><i class="bi bi-bed"></i></div>
                                    <h6>CLEAN HOTEL<br>ROOMS</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <div class="modal fade quote-modal" id="quoteModal" tabindex="-1" aria-labelledby="quoteModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content quote-modal-content">
                    <div class="quote-modal-header">
                        <h3 class="quote-modal-title" id="quoteModalLabel">Get Free Quote</h3>
                        <button type="button" class="quote-close-btn" data-bs-dismiss="modal" aria-label="Close">
                            <i class="bi bi-x-lg"></i>
                        </button>
                    </div>

                    <div class="quote-modal-body">
                        <form id="quoteForm" action="{{ route('site.enquiry.store') }}" method="POST">
                            @csrf
                            <input type="hidden" id="selectedPackage" name="package_name">
                            <input type="hidden" name="destination_id" value="{{ $destination->id }}">
                            <input type="hidden" name="destination_name" value="{{ $destination->name }}">
                            <input type="hidden" name="source_page" value="{{ url()->current() }}">
                            <input type="hidden" name="form_type" value="modal_form">

                            <div class="quote-field">
                                <span class="quote-icon"><i class="bi bi-person"></i></span>
                                <input type="text" class="form-control" name="name" placeholder="Name" required>
                            </div>

                            <div class="quote-field">
                                <span class="quote-icon"><i class="bi bi-envelope"></i></span>
                                <input type="email" class="form-control" name="email" placeholder="Email" required>
                            </div>

                            <div class="quote-phone-row">
                                <div class="quote-field quote-code-field">
                                    <span class="quote-icon"><i class="bi bi-telephone"></i></span>
                                    <select class="form-select" name="country_code">
                                        <option value="+91">+91</option>
                                        <option value="+1">+1</option>
                                        <option value="+44">+44</option>
                                    </select>
                                </div>

                                <div class="quote-field">
                                    <input type="text" class="form-control" name="phone" placeholder="Phone" required>
                                </div>
                            </div>

                            <div class="quote-field">
                                <textarea class="form-control" name="message" placeholder="Message" style="min-height:120px;padding-top:16px;"></textarea>
                            </div>

                            <button type="submit" class="quote-submit-btn">Submit</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection


@push('scripts')
<script>
window.addEventListener('load', function () {
    setTimeout(function () {
        const page = document.getElementById('destinationPage');
        if (page) page.classList.remove('page-loading');
    }, 500);
});

document.addEventListener('click', function(e){
    if (e.target.closest('.open-quote-modal')) {
        const btn = e.target.closest('.open-quote-modal');
        const packageName = btn.getAttribute('data-package') || '';
        const selectedPackage = document.getElementById('selectedPackage');
        if (selectedPackage) selectedPackage.value = packageName;
    }
});
</script>
@endpush