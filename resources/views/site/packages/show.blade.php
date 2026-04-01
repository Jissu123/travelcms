@extends('site.layouts.app')

@section('content')
@php
    use Illuminate\Support\Facades\Storage;
    use Illuminate\Support\Str;

    $resolveImage = function ($path, $fallback = 'assets/img/placeholder-package.svg') {
        if (empty($path)) return asset($fallback);
        if (Str::startsWith($path, ['http://', 'https://', '//'])) return $path;
        if (Str::startsWith($path, ['assets/', 'images/', 'img/'])) return asset($path);
        return Storage::url($path);
    };

    $galleryItems = collect($package->galleryImages ?? []);
    $days = collect($package->days ?? []);

    $groupedGallery = $galleryItems->groupBy(function ($item) {
        return strtolower($item->category ?: 'other');
    });

    $destinationImages = $groupedGallery->get('destination', collect());
    $stayImages = $groupedGallery->get('stay', collect());
    $activityImages = $groupedGallery->get('activity', collect());
    $sightseeingImages = $groupedGallery->get('sightseeing', collect());
    $otherImages = $groupedGallery->get('other', collect());
    $heroImages = $groupedGallery->get('hero', collect());

    $allImages = $galleryItems->values();

    $heroMedia = $galleryItems->filter(function ($item) {
        return in_array(strtolower($item->category ?? ''), ['hero', 'destination']);
    })->values();

    if ($heroMedia->isEmpty()) {
        $heroMedia = $galleryItems->values();
    }

    $mainCollageImage = $heroMedia->first()
        ?? $destinationImages->first()
        ?? $allImages->first();

    $topTiles = collect([
        ['label' => 'Destinations', 'item' => $destinationImages->first() ?? $heroImages->first()],
        ['label' => 'Stays', 'item' => $stayImages->first()],
        ['label' => 'Activity & Sightseeing', 'item' => $activityImages->first() ?? $sightseeingImages->first()],
        ['label' => 'View All Images', 'item' => $otherImages->first() ?? $allImages->skip(1)->first()],
    ]);

    $inclusions = collect($package->inclusions ?? [])->filter()->values();
    $exclusions = collect($package->exclusions ?? [])->filter()->values();

    $dayHeroPayload = $days->map(function ($day) use ($resolveImage) {
        $heroGallery = collect($day->hero_gallery ?? [])->map(function ($img) use ($resolveImage) {
            return $resolveImage($img);
        })->filter()->values()->all();

        $heroImage = $resolveImage($day->hero_image);

        if (empty($heroGallery)) {
            $heroGallery = [$heroImage];
        }

        return [
            'id' => $day->id,
            'day_no' => $day->day_no,
            'title' => $day->day_title ?: ('Day '.$day->day_no),
            'city' => $day->city_name ?: ($package->destination->name ?? ''),
            'hero_title' => $day->hero_title ?: ('Day '.$day->day_no),
            'hero_subtitle' => $day->hero_subtitle ?: '',
            'hero_image' => $heroImage,
            'hero_gallery' => $heroGallery,
        ];
    })->values();

    $startingHero = $dayHeroPayload->first();
@endphp

<style>
    .pkg-v2-page{background:#f6f7fb}
    .pkg-shell{padding:28px 0 56px}
    .pkg-breadcrumb{font-size:13px;padding:10px;}
    .pkg-breadcrumb a{text-decoration:none;color:#576172}
    .pkg-breadcrumb a:hover{color:#0d6efd}

    .pkg-collage{
        display:grid;
        grid-template-columns:1.35fr .55fr .55fr;
        grid-template-rows:260px 260px;
        gap:16px;
        margin-bottom:26px;
    }
    .pkg-collage-main{
        grid-row:1 / span 2;
        position:relative;
        border-radius:24px;
        overflow:hidden;
    }
    .pkg-collage-tile{
        position:relative;
        border-radius:24px;
        overflow:hidden;
        background:#fff;
        min-height:180px;
    }
    .pkg-collage-main .carousel,
    .pkg-collage-main .carousel-inner,
    .pkg-collage-main .carousel-item{
        height:100%;
    }
    .pkg-collage-main video,
    .pkg-collage-main img,
    .pkg-collage img{
        width:100%;
        height:100%;
        object-fit:cover;
        display:block;
    }
    .pkg-collage-overlay{
        position:absolute;
        inset:0;
        background:linear-gradient(to top, rgba(0,0,0,.55), rgba(0,0,0,.08));
        display:flex;
        align-items:flex-end;
        padding:18px;
        color:#fff;
        font-weight:500;
        font-size:18px;
    }
    .pkg-collage-view-btn{
        position:absolute;
        right:18px;
        bottom:18px;
        background:#fff;
        color:#222;
        border-radius:14px;
        padding:14px 18px;
        font-weight:700;
        text-decoration:none;
        display:inline-flex;
        align-items:center;
        gap:10px;
    }

    .pkg-main-grid{display:grid;grid-template-columns:minmax(0,1fr) 340px;gap:28px}
    .pkg-card{
        background:#fff;
        border:1px solid rgba(15,23,42,.06);
        border-radius:28px;
        box-shadow:0 10px 28px rgba(15,23,42,.05);
    }

    .pkg-summary-card{padding:28px}
    .pkg-chip-row{display:flex;flex-wrap:wrap;gap:10px;margin-bottom:14px}
    .pkg-chip{
        display:inline-flex;align-items:center;gap:8px;
        padding:8px 14px;border-radius:999px;
        background:#f3f7ff;border:1px solid #dce8ff;color:#2761ff;
        font-size:13px;font-weight:700;
    }
    .pkg-title{line-height:1.08;font-weight:500;margin:0 0 12px}
    .pkg-short{font-size:16px;color:#5f6b7a}

   .pkg-price-card {
        padding: 28px;
        top: 90px;
        z-index: 10;
        }
    .pkg-sticky-wrap{
        position:sticky;
        top:90px;
        display:flex;
        flex-direction:column;
        gap:16px;
    }

    @media(max-width:991px){
        .pkg-main-grid{
            grid-template-columns:1fr;
        }
        .pkg-sticky-wrap{
            position:static;
        }
    }
    .pkg-price-label{font-size:14px;font-weight:700;color:#6d727a;text-transform:uppercase}
    .pkg-price-main{font-size:32px;font-weight:600;line-height:1.05;margin-top:8px}
    .pkg-price-old{font-size:18px;color:#777;text-decoration:line-through}
    .pkg-save{color:#1d9c55;font-size:20px;font-weight:700;margin-top:8px}
    .pkg-rating{font-size:15px;color:#666;margin-top:10px}
    .pkg-rating i{color:#f4b400}
    .pkg-price-actions{display:grid;gap:12px;margin-top:20px}
    .pkg-claim-btn,.pkg-book-btn,.pkg-enquiry-btn{
        border-radius:14px;padding:14px 18px;font-weight:700;border:0;text-align:center;text-decoration:none;
    }
    .pkg-claim-btn{background:#fff3e9;color:#ef7d00;border:1px solid #ffd1a6}
    .pkg-book-btn{background:#0d6efd;color:#fff}
    .pkg-book-btn.disabled{pointer-events:none;opacity:.55}
    .pkg-enquiry-btn{background:#f3f4f6;color:#222}

    .pkg-tab-shell{padding:14px}
    .pkg-tabs{
        display:contents;
        gap:12px;
        overflow-x:auto;
        overflow-y:hidden;
        white-space:nowrap;
        scroll-behavior:smooth;
        padding-bottom:4px;
    }

    /* Hide scrollbar (optional premium look) */
    .pkg-tabs::-webkit-scrollbar{
        display:none;
    }
    .pkg-tabs{
        -ms-overflow-style:none;
        scrollbar-width:none;
    }
    @media(max-width:767px){

            .pkg-tabs{
                scroll-snap-type:x mandatory;
                margin: 0 0 10px;
            }

            .pkg-tab-btn{
                scroll-snap-align:start;
            }

        }
    /* Buttons fix */
    .pkg-tab-btn{
        flex:0 0 auto;
        border:0;
        border-radius:12px;
        background:#f5f5f5;
        color:#6d727a;
        padding:12px 18px;
        font-weight:500;
        white-space:nowrap;
        transition:.3s;
    }

    .pkg-tab-btn.active{
        background:#f57c00;
        color:#fff;
    }
    @media(max-width:767px){

    .pkg-tab-btn.active{
        scroll-snap-type:x mandatory;
        margin: 0 0 10px;
    }
    }
    .pkg-day-hero{
        position:relative;
        overflow:hidden;
        border-radius:24px;
        margin-bottom:22px;
    }
    .pkg-day-hero img{
        width:100%;height:360px;object-fit:cover;display:block;
    }
    .pkg-day-hero-overlay{
        position:absolute;inset:0;
        background:linear-gradient(to top, rgba(0,0,0,.62), rgba(0,0,0,.10));
        display:flex;align-items:flex-end;justify-content:space-between;
        padding:22px;
        color:#fff;
    }
    .pkg-day-hero-left .small{font-size:14px;font-weight:700;opacity:.95}
    .pkg-day-hero-left .big{font-size:28px;font-weight:800;line-height:1.05}
    .pkg-day-thumbs{display:flex;align-items:center;gap:8px;flex-wrap:wrap;justify-content:flex-end}
    .pkg-day-thumbs img{
        width:54px;height:54px;border-radius:50%;object-fit:cover;border:3px solid rgba(255,255,255,.85);
    }
    .pkg-day-counter{
        background:rgba(255,255,255,.92);color:#ef7d00;border:2px solid #ef7d00;
        width:54px;height:54px;border-radius:50%;display:flex;align-items:center;justify-content:center;
        font-weight:800;
    }
    .pkg-day-nav{
        position:absolute;top:50%;transform:translateY(-50%);
        width:52px;height:52px;border-radius:50%;border:0;background:rgba(0,0,0,.42);color:#fff;
        display:flex;align-items:center;justify-content:center;font-size:28px;
    }
    .pkg-day-nav.prev{left:18px}
    .pkg-day-nav.next{right:18px}

    .pkg-accordion{display:grid;gap:16px}
    .pkg-accordion-item{
        background:#fff;border:1px solid rgba(15,23,42,.08);border-radius:18px;overflow:hidden;
    }
    .pkg-accordion-head{
        width:100%;border:0;background:#fff;padding:18px 22px;
        display:flex;align-items:center;justify-content:space-between;gap:18px;
    }
    .pkg-day-badge{
        background:#f57c00;color:#fff;border-radius:10px;padding:8px 14px;font-weight:600;font-size:14px;
    }
    .pkg-accordion-title{font-size:18px;font-weight:400;color:#18202b}
    .pkg-accordion-left{display:flex;align-items:center;gap:14px}
    .pkg-accordion-icon{font-size:22px;color:#40454d}
    .pkg-accordion-body{padding:0 22px 22px}

    .pkg-section-stack{display:grid;gap:16px}
    .pkg-section-card,.pkg-section-box{
        border:1px solid #e8e8e8;border-radius:14px;background:#fff;padding:16px;
    }
    .pkg-alert-box{background:#fff8ed;border-color:#ffd79d}
    .pkg-section-heading{
        display:flex;align-items:center;gap:8px;
        font-weight:500;color:#2e333a;margin-bottom:8px;
    }
    .pkg-section-text,.pkg-card-subtitle{color:#5c6674}
    .pkg-subline{font-size:13px;color:#7a7f86;margin-bottom:6px}

    .pkg-transfer-timeline{
        position:relative;
        padding-left:26px;
        display:grid;
        gap:14px;
    }
    .pkg-transfer-timeline:before{
        content:"";
        position:absolute;
        left:11px;
        top:8px;
        bottom:8px;
        border-left:1px dashed #b9b9b9;
    }
    .pkg-transfer-node{
        position:relative;
    }
    .pkg-transfer-node:before{
        content:"";
        position:absolute;
        left:-22px;
        top:22px;
        width:14px;
        height:14px;
        border:2px solid #ff7a00;
        border-radius:50%;
        background:#fff;
    }
    .pkg-transfer-box{
        border:1px solid #e7e7e7;
        border-radius:12px;
        padding:14px 16px;
        display:flex;
        align-items:center;
        gap:10px;
        background:#fff;
    }
    .pkg-transfer-label{
        display:inline-block;
        font-size:12px;
        font-weight:700;
        color:#d98a14;
        margin:0 0 6px 8px;
    }
    .pkg-transfer-stop-toggle{
        text-align:center;
        font-size:14px;
        color:#222;
        text-decoration:underline;
    }

    .pkg-stay-meta{
        display:grid;grid-template-columns:1fr auto 1fr;align-items:center;gap:12px;
        margin:12px 0 14px;color:#616a76;
    }
    .pkg-stay-meta label{display:block;font-size:11px;font-weight:700;color:#858b94;text-transform:uppercase}
    .pkg-stay-divider{
        border-bottom:1px dashed #b7bcc5;padding:0 8px 8px;font-weight:800;color:#666;
    }
    .pkg-stay-note{
        color:#157bb0;
        font-weight:600;
    }
    .pkg-stay-card-grid{
        display:grid;
        grid-template-columns:repeat(2,1fr);
        gap:16px;
        margin-bottom:16px;
    }
    .pkg-stay-option-card{
        background:#fff;
    }
    .pkg-stay-option-img{
        position:relative;
        overflow:hidden;
        border-radius:16px;
    }
    .pkg-stay-option-img img{
        width:100%;
        height:210px;
        object-fit:cover;
        display:block;
    }
    .pkg-stay-gallery-badge{
        position:absolute;
        top:10px;
        right:10px;
        background:rgba(0,0,0,.72);
        color:#fff;
        padding:8px 12px;
        border-radius:999px;
        font-size:13px;
        font-weight:700;
    }
    .pkg-stay-rating-badge{
        position:absolute;
        left:10px;
        bottom:10px;
        background:rgba(0,0,0,.72);
        color:#fff;
        padding:6px 10px;
        border-radius:999px;
        font-size:13px;
        font-weight:700;
    }
    .pkg-stay-option-title{
        font-size:16px;
        font-weight:400;
        color:#222;
        margin-top:10px;
    }
    .pkg-inclusion-strip{
        display:grid;
        grid-template-columns:repeat(3,1fr);
        gap:10px;background:#f5fbff;border-radius:12px;padding:14px;
    }
    .pkg-inclusion-item{font-size:13px;color:#4f5a68}

    .pkg-flight-box{
        display:grid;grid-template-columns:1fr auto 1fr;align-items:center;gap:14px;margin-top:10px;
    }
    .pkg-flight-time{font-size:24px;font-weight:500;color:#1e2530}
    .pkg-flight-code{font-size:16px;font-weight:500}
    .pkg-flight-city{font-size:13px;color:#6b7280}
    .pkg-flight-mid{text-align:center}
    .pkg-flight-duration{font-size:13px;color:#6b7280;margin-bottom:6px}
    .pkg-flight-line{font-size:20px;color:#7c8189}
    .pkg-flight-bottom{
        display:flex;justify-content:space-between;gap:14px;margin-top:14px;font-size:13px;color:#6b7280;
    }

    .pkg-mini-carousel{margin-top:10px}
    .pkg-mini-carousel img{
        width:100%;height:330px;object-fit:cover;border-radius:14px;
    }
    .pkg-exp-grid,.pkg-reco-grid{
        display:grid;grid-template-columns:repeat(3,1fr);gap:12px;margin-top:14px;
    }
    .pkg-exp-card,.pkg-reco-card{
        background:#fff;border-radius:12px;overflow:hidden;border:1px solid #ececec;
    }
    .pkg-exp-card img,.pkg-reco-card img{
        width:100%;height:240px;object-fit:cover;display:block;
    }
    .pkg-exp-title,.pkg-reco-title{
        padding:10px;font-size:13px;font-weight:700;color:#222;
    }

    .pkg-reco-box{background:#fff8ed;border-color:#ffd79d}
    .pkg-reco-top{
        display:flex;justify-content:space-between;align-items:flex-start;gap:14px;margin-bottom:10px;
    }
    .pkg-reco-mini{font-size:11px;font-weight:800;color:#cc7a11;letter-spacing:.08em}
    .pkg-reco-heading{font-size:22px;font-weight:800;color:#ef7d00;line-height:1.15}
    .pkg-reco-icon{font-size:24px;color:#ef7d00}

    .pkg-list-clean{margin:0;padding-left:18px}
    .pkg-list-clean li + li{margin-top:6px}
    .pkg-divider-line{
        position:relative;text-align:center;margin:12px 0 4px;
    }
    .pkg-divider-line:before{
        content:"";position:absolute;left:0;right:0;top:50%;border-top:1px dashed #d5d9de;
    }
    .pkg-divider-line span{
        position:relative;background:#fff;padding:0 12px;color:#9aa1ab;font-size:12px;font-weight:700;
    }

    .pkg-meals-inline{
        display:flex;
        flex-wrap:wrap;
        gap:12px;
        align-items:center;
        font-size:15px;
    }
    .pkg-meals-inline em{
        font-style:normal;
        color:#999;
        background:#f3f4f6;
        width:24px;
        height:24px;
        border-radius:50%;
        display:inline-flex;
        align-items:center;
        justify-content:center;
        font-size:12px;
    }

    .pkg-side-list-card{padding:22px}
    .pkg-side-list-card h5{font-weight:800;margin-bottom:14px}
    .pkg-side-list-card ul{margin:0;padding-left:18px}
    .pkg-side-list-card li + li{margin-top:8px}

    @media (max-width: 1199px){
        .pkg-main-grid{grid-template-columns:1fr}
        .pkg-price-card{position:static}
    }
    @media (max-width: 991px){
        .pkg-collage{
            grid-template-columns:1fr 1fr;
            grid-template-rows:260px 180px 180px;
        }
        .pkg-collage-main{grid-column:1 / span 2;grid-row:1}
        .pkg-title{font-size:34px}
        .pkg-day-hero img{height:280px}
        .pkg-exp-grid,.pkg-reco-grid{grid-template-columns:repeat(2,1fr)}
        .pkg-inclusion-strip{grid-template-columns:1fr}
    }
    @media (max-width: 767px){
        .pkg-stay-card-grid{
            grid-template-columns:1fr;
        }
    }
    @media (max-width: 575px){
        .pkg-shell{padding:18px 0 42px}
        .pkg-collage{grid-template-columns:1fr;grid-template-rows:260px repeat(4,180px)}
        .pkg-collage-main{grid-column:auto;grid-row:auto}
        .pkg-summary-card,.pkg-price-card,.pkg-side-list-card{padding:20px}
        .pkg-title{font-size:28px}
        .pkg-price-main{font-size:42px}
        .pkg-day-hero img{height:220px}
        .pkg-day-hero-overlay{padding:14px}
        .pkg-day-hero-left .big{font-size:22px}
        .pkg-accordion-head{padding:14px}
        .pkg-accordion-title{font-size:16px}
        .pkg-accordion-left{gap:10px}
        .pkg-exp-grid,.pkg-reco-grid{grid-template-columns:1fr 1fr}
        .pkg-flight-box{grid-template-columns:1fr;gap:8px}
        .pkg-flight-mid{text-align:left}
        .pkg-flight-bottom{flex-direction:column}
        .pkg-day-thumbs img,.pkg-day-counter{width:42px;height:42px}
        .pkg-day-nav{width:42px;height:42px;font-size:22px}
    }
</style>

<div class="pkg-v2-page">
    <div class="container">
        <div class="pkg-breadcrumb ">
            <a href="{{ route('home') }}">Home</a>
            <span class="mx-1">/</span>
            <a href="{{ route('destinations.show', $destination->slug) }}">{{ $destination->name }}</a>
            <span class="mx-1">/</span>
            <span class="text-dark fw-semibold">{{ $package->title }}</span>
        </div>

        <div class="pkg-collage">
            <div class="pkg-collage-main">
                <div id="pkgHeroCarousel" class="carousel slide carousel-fade h-100" data-bs-ride="carousel" data-bs-interval="3500">
                    <div class="carousel-inner h-100">
                        @forelse($heroMedia as $media)
                            @php
                                $mediaSrc = $resolveImage($media->image_path);
                                $posterSrc = !empty($media->poster_path) ? $resolveImage($media->poster_path) : $mediaSrc;
                                $mediaType = $media->media_type ?? (preg_match('/\.(mp4|mov|webm)$/i', $media->image_path) ? 'video' : 'image');
                            @endphp

                            <div class="carousel-item h-100 @if($loop->first) active @endif">
                                @if($mediaType === 'video')
                                    <video class="w-100 h-100 object-fit-cover" autoplay muted loop playsinline poster="{{ $posterSrc }}">
                                        <source src="{{ $mediaSrc }}">
                                    </video>
                                @else
                                    <img src="{{ $mediaSrc }}" alt="{{ $media->title }}" class="w-100 h-100 object-fit-cover">
                                @endif
                            </div>
                        @empty
                            <div class="carousel-item active h-100">
                                <img src="{{ asset('assets/img/placeholder-package.svg') }}" class="w-100 h-100 object-fit-cover" alt="">
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            @foreach($topTiles as $tile)
                @php
                    $tileItem = $tile['item'];
                    $tileSrc = $tileItem ? $resolveImage(!empty($tileItem->poster_path) ? $tileItem->poster_path : $tileItem->image_path) : asset('assets/img/placeholder-package.svg');
                @endphp

                <div class="pkg-collage-tile">
                    <img src="{{ $tileSrc }}" alt="{{ $tile['label'] }}">
                    <div class="pkg-collage-overlay">{{ $tile['label'] }}</div>

                    @if($tile['label'] === 'View All Images')
                        <a href="{{ route('packages.gallery', ['destinationSlug' => $destination->slug, 'packageSlug' => $package->slug]) }}"
                           class="pkg-collage-view-btn">
                            <i class="bi bi-images"></i> View All Images
                        </a>
                    @endif
                </div>
            @endforeach
        </div>

        <div class="pkg-main-grid">
            <div>
                <div class="pkg-card pkg-summary-card mb-4">
                    <h1 class="pkg-title">{{ $package->title }}</h1>
                    <div class="pkg-chip-row">
                        @if($package->badge_text)
                            <span class="pkg-chip hot">
                                🔥 {{ $package->badge_text }}
                            </span>
                        @endif

                        @if($package->duration_text)
                            <span class="pkg-chip normal">
                                📅 {{ $package->duration_text }}
                            </span>
                        @endif

                        @if(!empty($package->rating) && !empty($package->review_count))
                            <span class="pkg-chip rating">
                                ⭐ {{ number_format($package->rating,1) }} • {{ $package->review_count }} reviews
                            </span>
                        @endif
                    </div>

                    
                    @if($package->short_description)
                        <div class="pkg-short">{{ strip_tags($package->short_description) }}</div>
                    @endif
                </div>

                <div class="pkg-card pkg-tab-shell mb-4">
                    <div class="pkg-tabs">
                        <button class="pkg-tab-btn active" data-tab="itinerary">Itinerary</button>
                        <button class="pkg-tab-btn" data-tab="summary">Summarised View</button>
                        <button class="pkg-tab-btn" data-tab="activities">Activities</button>
                        <button class="pkg-tab-btn" data-tab="flights">Flights</button>
                        <button class="pkg-tab-btn" data-tab="stay">Stay</button>
                        <button class="pkg-tab-btn" data-tab="transfers">Transfers</button>
                    </div>
                </div>

                <div class="pkg-tab-pane" data-pane="itinerary">
                    <!-- @if($startingHero)
                        <div class="pkg-day-hero pkg-card" id="dayHeroViewer">
                            <img id="dayHeroImage" src="{{ $startingHero['hero_image'] }}" alt="{{ $startingHero['hero_title'] }}">

                            <button type="button" class="pkg-day-nav prev" id="dayHeroPrev">‹</button>
                            <button type="button" class="pkg-day-nav next" id="dayHeroNext">›</button>

                            <div class="pkg-day-hero-overlay">
                                <div class="pkg-day-hero-left">
                                    <div class="small" id="dayHeroTopText">{{ $startingHero['day_no'] }} Days in</div>
                                    <div class="big" id="dayHeroTitle">{{ $startingHero['city'] }}</div>
                                </div>

                                <div class="pkg-day-thumbs" id="dayHeroThumbs">
                                    @foreach(collect($startingHero['hero_gallery'])->take(3) as $thumb)
                                        <img src="{{ $thumb }}" alt="thumb">
                                    @endforeach

                                    @if(count($startingHero['hero_gallery']) > 3)
                                        <div class="pkg-day-counter">+{{ count($startingHero['hero_gallery']) - 3 }}</div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endif -->

                    <div class="pkg-accordion">
                        @forelse($days as $day)
                            <div class="pkg-accordion-item">
                                <button class="pkg-accordion-head pkg-day-head"
                                        type="button"
                                        data-day-head
                                        data-day-id="{{ $day->id }}"
                                        data-day-index="{{ $loop->index }}">
                                    <div class="pkg-accordion-left">
                                        <span class="pkg-day-badge">{{ $day->day_badge_text ?: ('DAY '.$day->day_no) }}</span>
                                        <div class="pkg-accordion-title">{{ $day->day_title ?: ('Day '.$day->day_no) }}</div>
                                    </div>
                                    <i class="bi bi-chevron-down pkg-accordion-icon"></i>
                                </button>

                                <div class="pkg-accordion-body" style="@if(!$loop->first) display:none; @endif">
                                    <div class="pkg-section-stack">
                                        @foreach($day->sections as $section)
                                            @include('site.packages.partials.day-section', ['section' => $section])
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="pkg-card p-4 text-muted">Itinerary will appear here after admin day builder data is added.</div>
                        @endforelse
                    </div>
                </div>

                <div class="pkg-tab-pane d-none" data-pane="summary">
                    <div class="pkg-accordion">
                        @foreach($days as $day)
                            @php
                                $activityCount = $day->sections->where('section_type', 'activity_slider')->count();
                                $flightCount = $day->sections->where('section_type', 'flight_card')->count();
                                $stayCount = $day->sections->where('section_type', 'stay_card')->count();
                                $transferCount = $day->sections->where('section_type', 'transfer_box')->count();
                            @endphp

                            <div class="pkg-card p-4">
                                <div class="d-flex justify-content-between align-items-start gap-3 flex-wrap">
                                    <div>
                                        <span class="pkg-day-badge">{{ $day->day_badge_text ?: ('DAY '.$day->day_no) }}</span>
                                        <h5 class="mt-3 mb-1">{{ $day->day_title ?: ('Day '.$day->day_no) }}</h5>
                                        <div class="text-muted small">{{ $day->city_name }}</div>
                                    </div>

                                    <div class="text-muted small text-end">
                                        <div>Activities: {{ $activityCount }}</div>
                                        <div>Flights: {{ $flightCount }}</div>
                                        <div>Stay: {{ $stayCount }}</div>
                                        <div>Transfers: {{ $transferCount }}</div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="pkg-tab-pane d-none" data-pane="activities">
                    <div class="pkg-accordion">
                        @php $activitySections = $days->flatMap(fn($day) => $day->sections->where('section_type', 'activity_slider')->map(fn($s) => ['day' => $day, 'section' => $s])); @endphp

                        @forelse($activitySections as $row)
                            <div class="pkg-card p-4">
                                <div class="pkg-day-badge mb-3">{{ $row['day']->day_badge_text ?: ('DAY '.$row['day']->day_no) }}</div>
                                @include('site.packages.partials.day-section', ['section' => $row['section']])
                            </div>
                        @empty
                            <div class="pkg-card p-4 text-muted">Activities will appear here.</div>
                        @endforelse
                    </div>
                </div>

                <div class="pkg-tab-pane d-none" data-pane="flights">
                    <div class="pkg-accordion">
                        @php $flightSections = $days->flatMap(fn($day) => $day->sections->where('section_type', 'flight_card')->map(fn($s) => ['day' => $day, 'section' => $s])); @endphp

                        @forelse($flightSections as $row)
                            <div class="pkg-card p-4">
                                <div class="pkg-day-badge mb-3">{{ $row['day']->day_badge_text ?: ('DAY '.$row['day']->day_no) }}</div>
                                @include('site.packages.partials.day-section', ['section' => $row['section']])
                            </div>
                        @empty
                            <div class="pkg-card p-4 text-muted">Flights will appear here.</div>
                        @endforelse
                    </div>
                </div>

                <div class="pkg-tab-pane d-none" data-pane="stay">
                    <div class="pkg-accordion">
                        @php $staySections = $days->flatMap(fn($day) => $day->sections->where('section_type', 'stay_card')->map(fn($s) => ['day' => $day, 'section' => $s])); @endphp

                        @forelse($staySections as $row)
                            <div class="pkg-card p-4">
                                <div class="pkg-day-badge mb-3">{{ $row['day']->day_badge_text ?: ('DAY '.$row['day']->day_no) }}</div>
                                @include('site.packages.partials.day-section', ['section' => $row['section']])
                            </div>
                        @empty
                            <div class="pkg-card p-4 text-muted">Stay details will appear here.</div>
                        @endforelse
                    </div>
                </div>

                <div class="pkg-tab-pane d-none" data-pane="transfers">
                    <div class="pkg-accordion">
                        @php $transferSections = $days->flatMap(fn($day) => $day->sections->where('section_type', 'transfer_box')->map(fn($s) => ['day' => $day, 'section' => $s])); @endphp

                        @forelse($transferSections as $row)
                            <div class="pkg-card p-4">
                                <div class="pkg-day-badge mb-3">{{ $row['day']->day_badge_text ?: ('DAY '.$row['day']->day_no) }}</div>
                                @include('site.packages.partials.day-section', ['section' => $row['section']])
                            </div>
                        @empty
                            <div class="pkg-card p-4 text-muted">Transfer details will appear here.</div>
                        @endforelse
                    </div>
                </div>

                @if($inclusions->count() || $exclusions->count())
                    <div class="row g-4 mt-2">
                        @if($inclusions->count())
                            <div class="col-lg-6">
                                <div class="pkg-card pkg-side-list-card h-100">
                                    <h5>Inclusions</h5>
                                    <ul>
                                        @foreach($inclusions as $inc)
                                            <li>{{ $inc }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        @endif

                        @if($exclusions->count())
                            <div class="col-lg-6">
                                <div class="pkg-card pkg-side-list-card h-100">
                                    <h5>Exclusions</h5>
                                    <ul>
                                        @foreach($exclusions as $exc)
                                            <li>{{ $exc }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        @endif
                    </div>
                @endif
            </div>

            <div class="pkg-sticky-wrap">

                <!-- PRICE -->
                <div class="pkg-card pkg-price-card">

                    <div class="pkg-price-label">Starting From</div>

                    <div class="pkg-price-main" id="priceBox">
                        ₹{{ number_format((float)$package->actual_price,0) }}
                    </div>

                    @if($package->actual_price)
                        <div class="pkg-price-old">
                            ₹{{ number_format((float)$package->actual_price,0) }}
                        </div>
                    @endif

                    @if($package->save_amount)
                        <div class="pkg-save">
                            Save ₹{{ number_format((float)$package->save_amount,0) }}
                        </div>
                    @endif

                    @if($package->rating)
                        <div class="pkg-rating">
                            ⭐ {{ number_format($package->rating,1) }} • {{ $package->review_count }} reviews
                        </div>
                    @endif

                    <div class="pkg-price-actions">
                        <button class="pkg-claim-btn" id="claimOfferBtn">
                            Claim Offer Price
                        </button>

                        <a href="{{ route('packages.payment', ['destinationSlug'=>$destination->slug,'packageSlug'=>$package->slug]) }}"
                        class="pkg-book-btn disabled"
                        id="bookNowBtn">
                            Book Now
                        </a>

                        <a href="#packageEnquiryForm" class="pkg-enquiry-btn">
                            Send Enquiry
                        </a>
                    </div>
                </div>

                <!-- ENQUIRY -->
                <div class="pkg-card p-4" id="packageEnquiryForm">

                    <!-- Banner -->
                    <div class="pkg-enquiry-banner mb-3">
                        <h6>Need Help Planning?</h6>
                        <small>Our travel expert will contact you</small>
                    </div>

                    <form method="POST" action="{{ route('packages.enquiry.store', ['destinationSlug'=>$destination->slug,'packageSlug'=>$package->slug]) }}">
                        @csrf

                        <input class="form-control mb-2" name="full_name" placeholder="Full Name" required>
                        <input class="form-control mb-2" name="phone" placeholder="Phone" required>
                        <input type="date" class="form-control mb-2" name="travel_date">
                        <button class="btn btn-primary w-100">Submit</button>
                    </form>

                </div>

            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    /* =========================
       TABS SWITCHING
    ========================== */
    const tabButtons = document.querySelectorAll('.pkg-tab-btn');
    const panes = document.querySelectorAll('.pkg-tab-pane');

    tabButtons.forEach(button => {
        button.addEventListener('click', function () {
            const tab = this.dataset.tab;

            tabButtons.forEach(btn => btn.classList.remove('active'));
            panes.forEach(pane => pane.classList.add('d-none'));

            this.classList.add('active');

            const targetPane = document.querySelector(`.pkg-tab-pane[data-pane="${tab}"]`);
            if (targetPane) targetPane.classList.remove('d-none');
        });
    });


    /* =========================
       ACCORDION (DAY WISE)
    ========================== */
    document.querySelectorAll('[data-day-head]').forEach(button => {
        button.addEventListener('click', function () {

            const body = this.nextElementSibling;
            const icon = this.querySelector('.pkg-accordion-icon');

            if (!body) return;

            const isOpen = body.style.display === 'block';

            body.style.display = isOpen ? 'none' : 'block';

            if (icon) {
                icon.classList.toggle('bi-chevron-down', isOpen);
                icon.classList.toggle('bi-chevron-up', !isOpen);
            }

            updateDayHero(parseInt(this.dataset.dayIndex || 0));
        });
    });


    /* =========================
       DAY HERO SLIDER
    ========================== */
    const dayHeroData = @json($dayHeroPayload ?? []);

    let activeDayIndex = 0;
    let activeHeroImageIndex = 0;
    let heroAuto = null;

    const dayHeroImage = document.getElementById('dayHeroImage');
    const dayHeroTopText = document.getElementById('dayHeroTopText');
    const dayHeroTitle = document.getElementById('dayHeroTitle');
    const dayHeroThumbs = document.getElementById('dayHeroThumbs');

    function renderHeroThumbs(images) {
        if (!dayHeroThumbs) return;

        let html = '';

        images.slice(0, 3).forEach(src => {
            html += `<img src="${src}" alt="">`;
        });

        if (images.length > 3) {
            html += `<div class="pkg-day-counter">+${images.length - 3}</div>`;
        }

        dayHeroThumbs.innerHTML = html;
    }

    function updateDayHero(index) {
        if (!dayHeroData.length || !dayHeroImage) return;

        activeDayIndex = index;
        activeHeroImageIndex = 0;

        const item = dayHeroData[index];
        if (!item) return;

        const firstImage = item.hero_gallery?.[0] || item.hero_image;

        dayHeroImage.src = firstImage;

        if (dayHeroTopText) {
            dayHeroTopText.textContent = `Day ${item.day_no} in`;
        }

        if (dayHeroTitle) {
            dayHeroTitle.textContent = item.city || item.hero_title || '';
        }

        renderHeroThumbs(item.hero_gallery || []);
        startHeroAutoSlide();
    }

    function nextHeroImage(step = 1) {
        if (!dayHeroData.length || !dayHeroImage) return;

        const item = dayHeroData[activeDayIndex];
        if (!item?.hero_gallery?.length) return;

        activeHeroImageIndex =
            (activeHeroImageIndex + step + item.hero_gallery.length) % item.hero_gallery.length;

        dayHeroImage.src = item.hero_gallery[activeHeroImageIndex];
    }

    function startHeroAutoSlide() {
        stopHeroAutoSlide();

        const item = dayHeroData[activeDayIndex];
        if (!item?.hero_gallery || item.hero_gallery.length <= 1) return;

        heroAuto = setInterval(() => {
            nextHeroImage(1);
        }, 3000);
    }

    function stopHeroAutoSlide() {
        if (heroAuto) clearInterval(heroAuto);
    }

    document.getElementById('dayHeroPrev')?.addEventListener('click', () => nextHeroImage(-1));
    document.getElementById('dayHeroNext')?.addEventListener('click', () => nextHeroImage(1));

    if (dayHeroData.length) {
        updateDayHero(0);
    }


    /* =========================
       CLAIM OFFER LOGIC (UPDATED)
    ========================== */
    const claimOfferBtn = document.getElementById('claimOfferBtn');
    const bookNowBtn = document.getElementById('bookNowBtn');
    const priceBox = document.getElementById('priceBox');

    const offerPrice = {{ (float)($package->offer_price ?? 0) }};

    claimOfferBtn?.addEventListener('click', function () {

        if (priceBox) {
            priceBox.textContent = '₹' + offerPrice.toLocaleString();
        }

        this.textContent = 'Offer Applied';
        this.disabled = true;
        this.classList.add('active');

        bookNowBtn?.classList.remove('disabled');
    });


    /* =========================
       SMOOTH SCROLL (ENQUIRY)
    ========================== */
    document.querySelectorAll('a[href="#packageEnquiryForm"]').forEach(link => {
        link.addEventListener('click', function (e) {
            e.preventDefault();

            document.querySelector('#packageEnquiryForm')?.scrollIntoView({
                behavior: 'smooth'
            });
        });
    });

});
</script>
@endsection