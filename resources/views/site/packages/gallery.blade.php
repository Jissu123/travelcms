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

    $galleryItems = $package->galleryImages ?? collect();

    $categoryMap = [
        'all' => 'All Images',
        'destination' => 'Destinations',
        'activity' => 'Activities',
        'sightseeing' => 'Sightseeing',
        'stay' => 'Stays',
        'other' => 'Others',
    ];

    $groupedByCategory = collect($categoryMap)->map(function ($label, $key) use ($galleryItems) {
        if ($key === 'all') {
            return $galleryItems;
        }
        return $galleryItems->where('category', $key)->values();
    });

    $flatViewerImages = $galleryItems->values()->map(function ($item) use ($resolveImage) {
        return [
            'id' => $item->id,
            'src' => $resolveImage($item->image_path),
            'title' => $item->title ?: '',
            'city' => $item->city_name ?: '',
            'category' => strtolower($item->category ?: 'other'),
        ];
    })->values();
@endphp

<style>
    .pkg-gallery-page{background:#f5f6fa;min-height:100vh}
    .pkg-gallery-wrap{padding:28px 0 60px}
    .pkg-gallery-topbar{
        display:flex;justify-content:space-between;align-items:center;gap:16px;margin-bottom:24px;
    }
    .pkg-gallery-back{
        font-size:18px;font-weight:600;color:#fff;text-decoration:none;display:inline-flex;align-items:center;gap:10px;
    }
    .pkg-gallery-tabs{
        display:flex;gap:28px;overflow:auto;border-bottom:1px solid #ddd;padding-bottom:14px;margin-bottom:24px;
    }
    .pkg-gallery-tab{
        background:none;border:0;padding:0 0 10px;font-size:18px;font-weight:500;color:#444;white-space:nowrap;
        border-bottom:3px solid transparent;
    }
    .pkg-gallery-tab.active{color:#ef7d00;border-color:#ef7d00}
    .pkg-gallery-grid{
        display:grid;grid-template-columns:repeat(2,1fr);gap:24px;
    }
    .pkg-gallery-card {
        position: relative;
        border-radius: 16px;
        overflow: hidden;
        background: #fff;
        padding: 0;
        transition: all 0.4s ease;
        box-shadow: 0 6px 20px rgba(0,0,0,0.08);
        cursor: pointer;
    }

    /* Image */
    .pkg-gallery-card img {
        width: 100%;
        height: 260px;
        object-fit: cover;
        transition: transform 0.6s ease;
    }

    /* Overlay gradient */
    .pkg-gallery-card::before {
        content: "";
        position: absolute;
        inset: 0;
        background: linear-gradient(to top, rgba(0,0,0,0.6), transparent 60%);
        opacity: 0.8;
        transition: 0.3s;
    }

    /* Bottom text */
    .pkg-gallery-card .card-info {
        position: absolute;
        bottom: 15px;
        left: 15px;
        right: 15px;
        color: #fff;
        z-index: 2;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .pkg-gallery-card .card-title {
        font-size: 18px;
        font-weight: 600;
    }

    /* 🔥 Zig-Zag Hover Animation */
    .pkg-gallery-card:hover {
        transform: rotateZ(-1deg) translateY(-10px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.2);
    }

    /* Zig effect using keyframes */
    .pkg-gallery-card:hover img {
        animation: zigzag 0.6s ease forwards;
    }

    @keyframes zigzag {
        0% { transform: scale(1) translateX(0); }
        25% { transform: scale(1.05) translateX(-5px); }
        50% { transform: scale(1.08) translateX(5px); }
        75% { transform: scale(1.06) translateX(-3px); }
        100% { transform: scale(1.1) translateX(0); }
    }

    /* Shine effect */
    .pkg-gallery-card::after {
        content: "";
        position: absolute;
        top: 0;
        left: 100%;
        width: 60%;
        height: 100%;
        background: linear-gradient(120deg, transparent, rgba(255,255,255,0.4), transparent);
        transition: 0.6s;
    }

    .pkg-gallery-card:hover::after {
        left: 120%;
    }
    .pkg-gallery-card-overlay{
        position:absolute;left:0;right:0;bottom:0;padding:18px;
        background:linear-gradient(to top, rgba(0,0,0,.65), rgba(0,0,0,.10));
        color:#fff;display:flex;justify-content:space-between;align-items:flex-end;gap:16px;
    }
    .pkg-gallery-card-title{font-size:18px;font-weight:500}
    .pkg-gallery-card-count{font-size:17px;font-weight:500}

    .pkg-viewer{
        position:fixed;inset:0;background:rgba(0,0,0,.95);z-index:9999;display:none;
    }
    .pkg-viewer.show{display:block}
    .pkg-viewer-close{
        position:absolute;top:18px;right:24px;background:none;border:0;color:#fff;font-size:42px;line-height:1;
    }
    .pkg-viewer-topcat{
        position:absolute;top:18px;left:50%;transform:translateX(-50%);
        color:#fff;border:2px solid rgba(255,255,255,.75);border-radius:16px;padding:10px 22px;font-weight:800;
    }
    .pkg-viewer-stage{
        width:min(980px,90vw);margin:100px auto 18px;
    }
    .pkg-viewer-stage img{
        width:100%;height:560px;object-fit:contain;border-radius:18px;background:#111;
    }
    .pkg-viewer-meta{
        color:#fff;text-align:center;margin-top:14px;font-size:16px;font-weight:700;
    }
    .pkg-viewer-strip{
        width:min(980px,90vw);margin:0 auto;display:flex;align-items:center;gap:12px;
    }
    .pkg-viewer-thumbs{
        display:flex;gap:10px;overflow:auto;flex:1;
    }
    .pkg-viewer-thumbs img{
        width:76px;height:52px;object-fit:cover;border:2px solid transparent;border-radius:6px;cursor:pointer;
    }
    .pkg-viewer-thumbs img.active{border-color:#fff}
    .pkg-viewer-arrow{
        position:absolute;top:50%;transform:translateY(-50%);
        width:70px;height:70px;border-radius:50%;border:0;background:#fff;color:#111;font-size:44px;
        display:flex;align-items:center;justify-content:center;
    }
    .pkg-viewer-arrow.prev{left:52px}
    .pkg-viewer-arrow.next{right:52px}
    .pkg-thumb-nav{
        background:none;border:0;color:#fff;font-size:34px;
    }

    @media (max-width: 767px){
        .pkg-gallery-grid{grid-template-columns:1fr}
        .pkg-gallery-card img{height:240px}
        .pkg-viewer-stage{margin-top:88px}
        .pkg-viewer-stage img{height:300px}
        .pkg-viewer-arrow{width:52px;height:52px;font-size:30px}
        .pkg-viewer-arrow.prev{left:12px}
        .pkg-viewer-arrow.next{right:12px}
        .pkg-gallery-tab{font-size:16px}
    }
</style>

<div class="pkg-gallery-page">
    <div class="container pkg-gallery-wrap">
        <div class="pkg-gallery-topbar">
            <a href="{{ route('packages.show', ['destinationSlug' => $destination->slug, 'packageSlug' => $package->slug]) }}" class="pkg-gallery-back btn btn-danger">
                ← Back
            </a>
        </div>

        <div class="pkg-gallery-tabs">
            @foreach($categoryMap as $key => $label)
                <button class="pkg-gallery-tab @if($loop->first) active @endif"
                        data-gallery-tab="{{ $key }}">
                    {{ $label }} ({{ $groupedByCategory[$key]->count() }})
                </button>
            @endforeach
        </div>

        @foreach($categoryMap as $key => $label)
            <div class="pkg-gallery-pane @if($loop->first) @else d-none @endif" data-gallery-pane="{{ $key }}">
                <div class="pkg-gallery-grid">
                    @forelse($groupedByCategory[$key] as $item)
                        @php $imgSrc = $resolveImage($item->image_path); @endphp
                        <div class="pkg-gallery-card"
                             data-open-viewer
                             data-image-id="{{ $item->id }}"
                             data-category="{{ strtolower($item->category ?: 'other') }}">
                            <img src="{{ $imgSrc }}" alt="{{ $item->title }}">
                            <div class="pkg-gallery-card-overlay">
                                <div class="pkg-gallery-card-title">
                                    @if($item->city_name)
                                        <i class="bi bi-geo-alt"></i> {{ $item->city_name }}
                                    @else
                                        {{ $item->title ?: ucfirst($item->category) }}
                                    @endif
                                </div>
                                <div class="pkg-gallery-card-count">{{ $groupedByCategory[$key]->count() }} Images →</div>
                            </div>
                        </div>
                    @empty
                        <div class="text-muted">No images available.</div>
                    @endforelse
                </div>
            </div>
        @endforeach
    </div>
</div>

<div class="pkg-viewer" id="pkgViewer">
    <button class="pkg-viewer-close" id="viewerClose">×</button>
    <div class="pkg-viewer-topcat" id="viewerCategoryLabel">All Images</div>

    <button class="pkg-viewer-arrow prev" id="viewerPrev">‹</button>
    <button class="pkg-viewer-arrow next" id="viewerNext">›</button>

    <div class="pkg-viewer-stage">
        <img id="viewerMainImage" src="" alt="viewer">
        <div class="pkg-viewer-meta" id="viewerMeta"></div>
    </div>

    <div class="pkg-viewer-strip">
        <button class="pkg-thumb-nav" id="thumbPrev">‹</button>
        <div class="pkg-viewer-thumbs" id="viewerThumbs"></div>
        <button class="pkg-thumb-nav" id="thumbNext">›</button>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const categoryLabels = @json($categoryMap);
    const images = @json($flatViewerImages);

    const tabs = document.querySelectorAll('[data-gallery-tab]');
    const panes = document.querySelectorAll('[data-gallery-pane]');

    tabs.forEach(tab => {
        tab.addEventListener('click', function () {
            const key = this.dataset.galleryTab;
            tabs.forEach(t => t.classList.remove('active'));
            panes.forEach(p => p.classList.add('d-none'));
            this.classList.add('active');
            document.querySelector('[data-gallery-pane="' + key + '"]')?.classList.remove('d-none');
        });
    });

    const viewer = document.getElementById('pkgViewer');
    const viewerMainImage = document.getElementById('viewerMainImage');
    const viewerMeta = document.getElementById('viewerMeta');
    const viewerCategoryLabel = document.getElementById('viewerCategoryLabel');
    const viewerThumbs = document.getElementById('viewerThumbs');

    let activeList = [...images];
    let activeIndex = 0;
    let autoSlide = null;

    function renderViewer(index) {
        if (!activeList.length) return;

        activeIndex = (index + activeList.length) % activeList.length;
        const item = activeList[activeIndex];

        viewerMainImage.src = item.src;
        viewerCategoryLabel.textContent = categoryLabels[item.category] || 'Images';
        viewerMeta.innerHTML = '<i class="bi bi-geo-alt"></i> ' + (item.city || item.title || 'Image') + ' &nbsp; | &nbsp; ' + (activeIndex + 1) + '/' + activeList.length;

        viewerThumbs.innerHTML = activeList.map((img, i) => {
            return '<img src="' + img.src + '" data-thumb-index="' + i + '" class="' + (i === activeIndex ? 'active' : '') + '">';
        }).join('');
    }

    function openViewerByImageId(imageId, category) {
        if (category && category !== 'all') {
            activeList = images.filter(img => img.category === category);
        } else {
            activeList = [...images];
        }

        let foundIndex = activeList.findIndex(img => String(img.id) === String(imageId));
        if (foundIndex < 0) foundIndex = 0;

        renderViewer(foundIndex);
        viewer.classList.add('show');
        startAutoSlide();
    }

    function closeViewer() {
        viewer.classList.remove('show');
        stopAutoSlide();
    }

    function nextImage(step = 1) {
        renderViewer(activeIndex + step);
    }

    function startAutoSlide() {
        stopAutoSlide();
        if (activeList.length <= 1) return;
        autoSlide = setInterval(() => nextImage(1), 3000);
    }

    function stopAutoSlide() {
        if (autoSlide) clearInterval(autoSlide);
    }

    document.querySelectorAll('[data-open-viewer]').forEach(card => {
        card.addEventListener('click', function () {
            openViewerByImageId(this.dataset.imageId, this.dataset.category);
        });
    });

    document.getElementById('viewerClose')?.addEventListener('click', closeViewer);
    document.getElementById('viewerPrev')?.addEventListener('click', () => nextImage(-1));
    document.getElementById('viewerNext')?.addEventListener('click', () => nextImage(1));

    viewerThumbs?.addEventListener('click', function (e) {
        const thumb = e.target.closest('[data-thumb-index]');
        if (!thumb) return;
        renderViewer(parseInt(thumb.dataset.thumbIndex || '0', 10));
        startAutoSlide();
    });

    document.getElementById('thumbPrev')?.addEventListener('click', function () {
        viewerThumbs.scrollLeft -= 180;
    });

    document.getElementById('thumbNext')?.addEventListener('click', function () {
        viewerThumbs.scrollLeft += 180;
    });

    viewer?.addEventListener('click', function (e) {
        if (e.target === viewer) closeViewer();
    });

    document.addEventListener('keydown', function (e) {
        if (!viewer.classList.contains('show')) return;
        if (e.key === 'Escape') closeViewer();
        if (e.key === 'ArrowLeft') nextImage(-1);
        if (e.key === 'ArrowRight') nextImage(1);
    });
});
</script>
@endsection