@extends('admin.layouts.app')

@section('content')
@php
    use Illuminate\Support\Facades\Storage;
    use Illuminate\Support\Str;

    $frontendUrl = null;
    $galleryUrl = null;
    $paymentUrl = null;

    if ($item->destination && $item->slug) {
        $frontendUrl = route('packages.show', [
            'destinationSlug' => $item->destination->slug,
            'packageSlug' => $item->slug
        ]);

        $galleryUrl = route('packages.gallery', [
            'destinationSlug' => $item->destination->slug,
            'packageSlug' => $item->slug
        ]);

        $paymentUrl = route('packages.payment', [
            'destinationSlug' => $item->destination->slug,
            'packageSlug' => $item->slug,
            'price_type' => 'offer'
        ]);
    }

    $offerPrice = (float) ($item->offer_price ?? 0);
    $actualPrice = (float) ($item->actual_price ?? 0);
    $saveAmount = (float) ($item->save_amount ?? 0);
@endphp

<style>
    .pkg-admin-workspace .nav-pills .nav-link{
        border-radius: 14px;
        padding: 10px 16px;
        font-weight: 700;
        color: #475467;
        background: #f5f7fa;
    }
    .pkg-admin-workspace .nav-pills .nav-link.active{
        background: #0d6efd;
        color: #fff;
    }
    .pkg-admin-card{
        border: 0;
        border-radius: 22px;
        box-shadow: 0 10px 28px rgba(15,23,42,.06);
        background: #fff;
    }
    .pkg-stat-card{
        border: 1px solid #e9edf3;
        border-radius: 18px;
        padding: 18px;
        background: #fff;
        height: 100%;
    }
    .pkg-stat-label{
        font-size: 12px;
        color: #667085;
        text-transform: uppercase;
        font-weight: 700;
        letter-spacing: .04em;
    }
    .pkg-stat-value{
        font-size: 28px;
        font-weight: 800;
        color: #111827;
        line-height: 1.1;
        margin-top: 6px;
    }
    .pkg-mini-thumb{
        width: 100%;
        height: 115px;
        object-fit: cover;
        border-radius: 14px;
        display: block;
    }
    .pkg-mini-day{
        border: 1px solid #e9edf3;
        border-radius: 18px;
        background: #fff;
        padding: 18px;
        height: 100%;
    }
    .pkg-badge-soft{
        display: inline-flex;
        align-items: center;
        gap: 6px;
        border-radius: 999px;
        padding: 7px 12px;
        background: #eef6ff;
        border: 1px solid #d9e8ff;
        color: #0d6efd;
        font-size: 12px;
        font-weight: 700;
    }
    .pkg-preview-link{
        word-break: break-all;
        font-size: 13px;
    }
</style>

<div class="pkg-admin-workspace">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
        <div>
            <div class="fw-bold fs-3">Package Workspace</div>
            <div class="text-muted small">
                {{ $item->title }} @if($item->slug) • {{ $item->slug }} @endif
            </div>
        </div>

        <div class="d-flex gap-2 flex-wrap">
            <a class="btn btn-outline-dark" href="{{ route('admin.packages.index') }}">
                <i class="bi bi-arrow-left me-1"></i> Back
            </a>

            @if($frontendUrl)
                <a class="btn btn-outline-success" href="{{ $frontendUrl }}" target="_blank">
                    <i class="bi bi-box-arrow-up-right me-1"></i> View Frontend
                </a>
            @endif
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success rounded-4">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger rounded-4">
            <ul class="mb-0 ps-3">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row g-3 mb-4">
        <div class="col-md-6 col-xl-3">
            <div class="pkg-stat-card">
                <div class="pkg-stat-label">Gallery Images</div>
                <div class="pkg-stat-value">{{ $galleryCounts['all'] ?? 0 }}</div>
                <div class="small text-muted mt-2">
                    Destination: {{ $galleryCounts['destination'] ?? 0 }} |
                    Stay: {{ $galleryCounts['stay'] ?? 0 }} |
                    Activity: {{ $galleryCounts['activity'] ?? 0 }}
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="pkg-stat-card">
                <div class="pkg-stat-label">Days</div>
                <div class="pkg-stat-value">{{ $dayCount ?? 0 }}</div>
                <div class="small text-muted mt-2">
                    Total structured itinerary days
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="pkg-stat-card">
                <div class="pkg-stat-label">Sections</div>
                <div class="pkg-stat-value">{{ $sectionCount ?? 0 }}</div>
                <div class="small text-muted mt-2">
                    Transfer / Stay / Flight / Activity / Meals etc.
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="pkg-stat-card">
                <div class="pkg-stat-label">Status</div>
                <div class="pkg-stat-value">
                    @if($item->is_active) Active @else Inactive @endif
                </div>
                <div class="small text-muted mt-2">
                    @if($item->featured) Featured package @else Standard package @endif
                </div>
            </div>
        </div>
    </div>

    <ul class="nav nav-pills gap-2 mb-4" id="pkgWorkspaceTabs" role="tablist">
        <li class="nav-item"><button class="nav-link active" data-bs-toggle="pill" data-bs-target="#pkg-basic" type="button">Basic Details</button></li>
        <li class="nav-item"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#pkg-gallery" type="button">Gallery</button></li>
        <li class="nav-item"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#pkg-days" type="button">Days</button></li>
        <li class="nav-item"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#pkg-pricing" type="button">Pricing</button></li>
        <li class="nav-item"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#pkg-payment" type="button">Payment</button></li>
        <li class="nav-item"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#pkg-preview" type="button">Preview</button></li>
    </ul>

    <div class="tab-content">
        {{-- BASIC --}}
        <div class="tab-pane fade show active" id="pkg-basic">
            <form action="{{ route('admin.packages.update', $item->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="pkg-admin-card p-4">
                    @include('admin.packages._form', ['package' => $item, 'destinations' => $destinations])
                </div>

                <div class="d-flex gap-2 mt-4">
                    <button class="btn btn-primary btn-lg px-4">Update Package</button>
                    <a href="{{ route('admin.packages.index') }}" class="btn btn-light border btn-lg px-4">Cancel</a>
                </div>
            </form>
        </div>

        {{-- GALLERY --}}
        <div class="tab-pane fade" id="pkg-gallery">
            <div class="pkg-admin-card p-4">
                <div id="workspaceGalleryContainer"
                    data-url="{{ route('admin.packages.workspace.gallery.list', $item->id) }}">
                    <div class="text-muted">Loading gallery...</div>
                </div>
            </div>
        </div>

        {{-- DAYS --}}
        <div class="tab-pane fade" id="pkg-days">
            <div class="pkg-admin-card p-4">
                <div id="workspaceDaysContainer"
                    data-url="{{ route('admin.packages.workspace.days.list', $item->id) }}">
                    <div class="text-muted">Loading days...</div>
                </div>
            </div>
        </div>

        {{-- PRICING --}}
        <div class="tab-pane fade" id="pkg-pricing">
            <div class="pkg-admin-card p-4">
                <div class="d-flex justify-content-between align-items-center gap-2 mb-4">
                    <div>
                        <h4 class="mb-1">Pricing Overview</h4>
                        <div class="text-muted small">Offer, save amount, rating and frontend CTA logic</div>
                    </div>

                    <button class="btn btn-outline-primary" type="button" onclick="document.querySelector('[data-bs-target=\'#pkg-basic\']')?.click()">
                        Edit in Basic Details
                    </button>
                </div>

                <div class="row g-3">
                    <div class="col-md-6 col-xl-3">
                        <div class="pkg-stat-card">
                            <div class="pkg-stat-label">Offer Price</div>
                            <div class="pkg-stat-value">₹{{ number_format($offerPrice, 0) }}</div>
                        </div>
                    </div>

                    <div class="col-md-6 col-xl-3">
                        <div class="pkg-stat-card">
                            <div class="pkg-stat-label">Actual Price</div>
                            <div class="pkg-stat-value">₹{{ number_format($actualPrice, 0) }}</div>
                        </div>
                    </div>

                    <div class="col-md-6 col-xl-3">
                        <div class="pkg-stat-card">
                            <div class="pkg-stat-label">Save Amount</div>
                            <div class="pkg-stat-value">₹{{ number_format($saveAmount, 0) }}</div>
                        </div>
                    </div>

                    <div class="col-md-6 col-xl-3">
                        <div class="pkg-stat-card">
                            <div class="pkg-stat-label">Rating</div>
                            <div class="pkg-stat-value">{{ number_format((float)($item->rating ?? 0), 1) }}</div>
                            <div class="small text-muted mt-2">{{ (int)($item->review_count ?? 0) }} reviews</div>
                        </div>
                    </div>
                </div>

                <div class="pkg-stat-card mt-4">
                    <div class="fw-semibold mb-2">Frontend Button Logic</div>
                    <div class="text-muted small">
                        1. User package page par <strong>Claim Offer Price</strong> click karega <br>
                        2. <strong>Book Now</strong> active hoga <br>
                        3. Book Now → Payment page <br>
                        4. Payment page → gateway redirect
                    </div>
                </div>
            </div>
        </div>

        {{-- PAYMENT --}}
        <div class="tab-pane fade" id="pkg-payment">
            <div class="pkg-admin-card p-4">
                <div class="d-flex justify-content-between align-items-center gap-2 mb-4">
                    <div>
                        <h4 class="mb-1">Payment Setup</h4>
                        <div class="text-muted small">Gateway status and payment page links</div>
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="pkg-stat-card h-100">
                            <div class="pkg-stat-label">Gateway Status</div>
                            <div class="pkg-stat-value">
                                @if(!empty($gatewayUrl))
                                    Ready
                                @else
                                    Missing
                                @endif
                            </div>

                            <div class="small text-muted mt-3">
                                `.env` me set karo:
                                <br><code>PACKAGE_PAYMENT_GATEWAY_URL=https://your-gateway-url.com/pay</code>
                            </div>

                            @if(!empty($gatewayUrl))
                                <div class="small text-success mt-2">Configured URL found</div>
                            @else
                                <div class="small text-danger mt-2">Gateway URL not configured</div>
                            @endif
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="pkg-stat-card h-100">
                            <div class="pkg-stat-label">Payment Page</div>
                            @if($paymentUrl)
                                <div class="small pkg-preview-link mt-2">{{ $paymentUrl }}</div>

                                <div class="d-flex gap-2 mt-3">
                                    <a href="{{ $paymentUrl }}" class="btn btn-outline-primary btn-sm" target="_blank">Open Payment Page</a>
                                    <button type="button" class="btn btn-outline-dark btn-sm copy-link-btn" data-copy="{{ $paymentUrl }}">Copy Link</button>
                                </div>
                            @else
                                <div class="small text-muted mt-2">Save destination + slug first.</div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- PREVIEW --}}
        <div class="tab-pane fade" id="pkg-preview">
            <div class="pkg-admin-card p-4">
                <div class="d-flex justify-content-between align-items-center gap-2 mb-4">
                    <div>
                        <h4 class="mb-1">Preview & Live Links</h4>
                        <div class="text-muted small">Frontend detail, gallery and payment URLs</div>
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-12">
                        <div class="pkg-stat-card">
                            <div class="pkg-stat-label">Package Detail Page</div>
                            @if($frontendUrl)
                                <div class="small pkg-preview-link mt-2">{{ $frontendUrl }}</div>
                                <div class="d-flex gap-2 mt-3">
                                    <a href="{{ $frontendUrl }}" target="_blank" class="btn btn-outline-success btn-sm">Open Detail Page</a>
                                    <button type="button" class="btn btn-outline-dark btn-sm copy-link-btn" data-copy="{{ $frontendUrl }}">Copy Link</button>
                                </div>
                            @else
                                <div class="small text-muted mt-2">Destination slug / package slug missing.</div>
                            @endif
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="pkg-stat-card">
                            <div class="pkg-stat-label">Gallery Page</div>
                            @if($galleryUrl)
                                <div class="small pkg-preview-link mt-2">{{ $galleryUrl }}</div>
                                <div class="d-flex gap-2 mt-3">
                                    <a href="{{ $galleryUrl }}" target="_blank" class="btn btn-outline-primary btn-sm">Open Gallery</a>
                                    <button type="button" class="btn btn-outline-dark btn-sm copy-link-btn" data-copy="{{ $galleryUrl }}">Copy Link</button>
                                </div>
                            @else
                                <div class="small text-muted mt-2">Unavailable</div>
                            @endif
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="pkg-stat-card">
                            <div class="pkg-stat-label">Payment Page</div>
                            @if($paymentUrl)
                                <div class="small pkg-preview-link mt-2">{{ $paymentUrl }}</div>
                                <div class="d-flex gap-2 mt-3">
                                    <a href="{{ $paymentUrl }}" target="_blank" class="btn btn-outline-primary btn-sm">Open Payment</a>
                                    <button type="button" class="btn btn-outline-dark btn-sm copy-link-btn" data-copy="{{ $paymentUrl }}">Copy Link</button>
                                </div>
                            @else
                                <div class="small text-muted mt-2">Unavailable</div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="workspaceCrudModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header">
                <h5 class="modal-title" id="workspaceCrudModalTitle">Manage</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="workspaceCrudModalBody">
                <div class="text-muted">Loading...</div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const crudModalEl = document.getElementById('workspaceCrudModal');
    const crudModal = new bootstrap.Modal(crudModalEl);
    const crudBody = document.getElementById('workspaceCrudModalBody');
    const crudTitle = document.getElementById('workspaceCrudModalTitle');
    const galleryContainer = document.getElementById('workspaceGalleryContainer');
    const daysContainer = document.getElementById('workspaceDaysContainer');

    async function loadHtmlInto(container) {
        if (!container) return;
        const url = container.dataset.url;
        if (!url) return;

        container.innerHTML = '<div class="text-muted">Loading...</div>';

        const res = await fetch(url, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        });

        const data = await res.json(); // ✅ IMPORTANT

        if (data.success) {
            container.innerHTML = data.html; // ✅ सही HTML
        } else {
            container.innerHTML = '<div class="text-danger">Failed to load</div>';
        }
    }

    function initWorkspaceSectionForms(scope = document) {
        scope.querySelectorAll('.js-workspace-section-form').forEach(form => {
            if (form.dataset.initialized === '1') return;
            form.dataset.initialized = '1';

            const typeSelect = form.querySelector('.js-section-type');
            const dynamicFields = form.querySelector('.js-section-dynamic-fields');
            let contentData = {};

            try {
                contentData = JSON.parse(form.dataset.content || '{}');
            } catch (e) {
                contentData = {};
            }

            function v(key, fallback = '') {
                return (contentData && typeof contentData[key] !== 'undefined' && contentData[key] !== null) ? contentData[key] : fallback;
            }

            function esc(value) {
                return String(value || '')
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;');
            }

            function renderFields(type) {
                let html = '';

                if (type === 'simple_text' || type === 'notice_box' || type === 'checkout_notice') {
                    html = `
                        <div class="mb-3">
                            <label class="form-label">Text</label>
                            <textarea class="form-control" rows="5" name="content_json[text]">${esc(v('text'))}</textarea>
                        </div>
                    `;
                }

                if (type === 'divider_line') {
                    html = `
                        <div class="mb-3">
                            <label class="form-label">Divider Label</label>
                            <input type="text" class="form-control" name="content_json[text]" value="${esc(v('text'))}">
                        </div>
                    `;
                }

                if (type === 'highlight_chips') {
                    html = `
                        <div class="mb-3">
                            <label class="form-label">Chips (one per line)</label>
                            <textarea class="form-control" rows="5" name="content_json[chips_text]">${esc(v('chips_text'))}</textarea>
                        </div>
                    `;
                }

                if (type === 'transfer_box') {
                    html = `
                        <div class="row g-3">
                            <div class="col-md-4"><label class="form-label">Transfer Type</label><input type="text" class="form-control" name="content_json[transfer_type]" value="${esc(v('transfer_type'))}" placeholder="Private Transfer"></div>
                            <div class="col-md-4"><label class="form-label">Vehicle Type</label><input type="text" class="form-control" name="content_json[vehicle_type]" value="${esc(v('vehicle_type'))}" placeholder="Sedan, SUV or similar"></div>
                            <div class="col-md-4"><label class="form-label">Stop Toggle Label</label><input type="text" class="form-control" name="content_json[stop_toggle_label]" value="${esc(v('stop_toggle_label'))}" placeholder="View 1 Stop"></div>

                            <div class="col-md-6"><label class="form-label">From Title</label><input type="text" class="form-control" name="content_json[from_title]" value="${esc(v('from_title', 'From'))}"></div>
                            <div class="col-md-6"><label class="form-label">From Value</label><input type="text" class="form-control" name="content_json[from_value]" value="${esc(v('from_value'))}" placeholder="Standard Hotel In Srinagar"></div>

                            <div class="col-md-6"><label class="form-label">To Title</label><input type="text" class="form-control" name="content_json[to_title]" value="${esc(v('to_title', 'To'))}"></div>
                            <div class="col-md-6"><label class="form-label">To Value</label><input type="text" class="form-control" name="content_json[to_value]" value="${esc(v('to_value'))}" placeholder="Gulmarg Union Cab Stand"></div>

                            <div class="col-md-6"><label class="form-label">From Icon Class</label><input type="text" class="form-control" name="content_json[from_icon]" value="${esc(v('from_icon', 'bi bi-house-door'))}"></div>
                            <div class="col-md-6"><label class="form-label">To Icon Class</label><input type="text" class="form-control" name="content_json[to_icon]" value="${esc(v('to_icon', 'bi bi-airplane'))}"></div>

                            <div class="col-12"><label class="form-label">Stops (one per line)</label><textarea class="form-control" rows="4" name="content_json[stops_text]">${esc(v('stops_text'))}</textarea><small class="text-muted">Format: Stop Title|bi bi-geo-alt</small></div>
                        </div>
                    `;
                }

                if (type === 'stay_card') {
                    html = `
                        <div class="row g-3">
                            <div class="col-md-5"><label class="form-label">Section Heading</label><input type="text" class="form-control" name="content_json[hotel_name]" value="${esc(v('hotel_name', 'Check-In At Standard Hotel'))}"></div>
                            <div class="col-md-2"><label class="form-label">Nights</label><input type="number" min="0" class="form-control" name="content_json[nights]" value="${esc(v('nights', '1'))}"></div>
                            <div class="col-md-2"><label class="form-label">Check In</label><input type="text" class="form-control" name="content_json[check_in]" value="${esc(v('check_in', '2:00 PM'))}"></div>
                            <div class="col-md-3"><label class="form-label">Check Out</label><input type="text" class="form-control" name="content_json[check_out]" value="${esc(v('check_out', '11:00 AM'))}"></div>

                            <div class="col-12"><label class="form-label">Stay Subtitle</label><input type="text" class="form-control" name="content_json[stay_subtitle]" value="${esc(v('stay_subtitle', 'Stays will be allocated based on availability or similar category'))}"></div>

                            <div class="col-12"><label class="form-label">Hotel Cards (one per line)</label><textarea class="form-control" rows="5" name="content_json[hotel_cards_text]">${esc(v('hotel_cards_text'))}</textarea><small class="text-muted">Format: Hotel Name|Image Path|4/5|Gallery</small></div>

                            <div class="col-12"><label class="form-label">Inclusions (one per line)</label><textarea class="form-control" rows="4" name="content_json[inclusions_text]">${esc(v('inclusions_text'))}</textarea><small class="text-muted">Format: Breakfast|Included</small></div>
                        </div>
                    `;
                }

                if (type === 'flight_card') {
                    html = `
                        <div class="row g-3">
                            <div class="col-md-4"><label class="form-label">Airline</label><input type="text" class="form-control" name="content_json[airline]" value="${esc(v('airline'))}"></div>
                            <div class="col-md-4"><label class="form-label">Flight Number</label><input type="text" class="form-control" name="content_json[flight_no]" value="${esc(v('flight_no'))}"></div>
                            <div class="col-md-4"><label class="form-label">Baggage</label><input type="text" class="form-control" name="content_json[baggage]" value="${esc(v('baggage'))}"></div>
                            <div class="col-md-3"><label class="form-label">From Code</label><input type="text" class="form-control" name="content_json[from_code]" value="${esc(v('from_code'))}"></div>
                            <div class="col-md-3"><label class="form-label">To Code</label><input type="text" class="form-control" name="content_json[to_code]" value="${esc(v('to_code'))}"></div>
                            <div class="col-md-3"><label class="form-label">Departure Time</label><input type="text" class="form-control" name="content_json[departure_time]" value="${esc(v('departure_time'))}"></div>
                            <div class="col-md-3"><label class="form-label">Arrival Time</label><input type="text" class="form-control" name="content_json[arrival_time]" value="${esc(v('arrival_time'))}"></div>
                            <div class="col-md-4"><label class="form-label">From City</label><input type="text" class="form-control" name="content_json[from_city]" value="${esc(v('from_city'))}"></div>
                            <div class="col-md-4"><label class="form-label">To City</label><input type="text" class="form-control" name="content_json[to_city]" value="${esc(v('to_city'))}"></div>
                            <div class="col-md-4"><label class="form-label">Duration</label><input type="text" class="form-control" name="content_json[duration]" value="${esc(v('duration'))}"></div>
                            <div class="col-md-4"><label class="form-label">Fare Type</label><input type="text" class="form-control" name="content_json[fare_type]" value="${esc(v('fare_type'))}"></div>
                        </div>
                    `;
                }

                if (type === 'activity_slider') {
                    html = `
                        <div class="row g-3">
                            <div class="col-md-6"><label class="form-label">Activity Title</label><input type="text" class="form-control" name="content_json[heading]" value="${esc(v('heading', 'Pahalgam Sightseeing Tour On A Private Basis'))}"></div>
                            <div class="col-md-6"><label class="form-label">Short Intro</label><input type="text" class="form-control" name="content_json[intro]" value="${esc(v('intro', 'You’ll be covering these amazing experiences'))}"></div>
                            <div class="col-12"><label class="form-label">Slider Images (one per line)</label><textarea class="form-control" rows="5" name="content_json[slider_images_text]">${esc(v('slider_images_text'))}</textarea></div>
                            <div class="col-12"><label class="form-label">Experience Cards (one per line)</label><textarea class="form-control" rows="5" name="content_json[experience_cards_text]">${esc(v('experience_cards_text'))}</textarea><small class="text-muted">Format: Aru Valley|packages/activity/aru.jpg</small></div>
                        </div>
                    `;
                }

                if (type === 'meals_box') {
                    html = `
                        <div class="mb-3"><label class="form-label">Heading</label><input type="text" class="form-control" name="content_json[heading]" value="${esc(v('heading', 'Day Meals'))}"></div>
                        <div class="mb-3"><label class="form-label">Meals Row (one per line)</label><textarea class="form-control" rows="4" name="content_json[meals_text]">${esc(v('meals_text'))}</textarea><small class="text-muted">Example: Breakfast At Standard Hotel</small></div>
                    `;
                }

                if (type === 'recommendation_cards') {
                    html = `
                        <div class="mb-3"><label class="form-label">Heading</label><input type="text" class="form-control" name="content_json[heading]" value="${esc(v('heading'))}"></div>
                        <div class="mb-3"><label class="form-label">Subheading</label><input type="text" class="form-control" name="content_json[subheading]" value="${esc(v('subheading'))}"></div>
                        <div class="mb-3"><label class="form-label">Cards (one per line)</label><textarea class="form-control" rows="5" name="content_json[cards_text]">${esc(v('cards_text'))}</textarea><small class="text-muted">Format: Card Title|image path</small></div>
                    `;
                }

                dynamicFields.innerHTML = html;
            }

            function applySample(sampleKey) {
                if (sampleKey === 'arrival_transfer') {
                    typeSelect.value = 'transfer_box';
                    contentData = {
                        transfer_type: 'Private Transfer',
                        vehicle_type: 'Transfer in Sedan, SUV or similar',
                        stop_toggle_label: 'View 1 Stop',
                        from_title: 'From',
                        from_value: 'Standard Hotel In Srinagar',
                        to_title: 'To',
                        to_value: 'Gulmarg Union Cab Stand',
                        from_icon: 'bi bi-house-door',
                        to_icon: 'bi bi-airplane',
                        stops_text: 'Gulmarg Union Cab Stand|bi bi-geo-alt'
                    };
                }

                if (sampleKey === 'hotel_stay') {
                    typeSelect.value = 'stay_card';
                    contentData = {
                        hotel_name: 'Check-In At Standard Hotel',
                        nights: '1',
                        check_in: '2:00 PM',
                        check_out: '11:00 AM',
                        stay_subtitle: 'Stays will be allocated based on availability or similar category',
                        hotel_cards_text: 'Alain The Luxury Villa By Himalayan Hill Resorts|packages/stay/hotel1.jpg|4/5|Gallery\nHotel Vilasta by Heritage, Srinagar|packages/stay/hotel2.jpg|4/5|Gallery',
                        inclusions_text: 'Breakfast|Included\nLunch or Dinner|Included'
                    };
                }

                if (sampleKey === 'flight_transfer') {
                    typeSelect.value = 'flight_card';
                    contentData = {
                        airline: 'Air India',
                        flight_no: 'AI-101',
                        baggage: 'Cabin: 7KG',
                        from_code: 'DEL',
                        to_code: 'SXR',
                        departure_time: '09:30',
                        arrival_time: '11:15',
                        from_city: 'Delhi',
                        to_city: 'Srinagar',
                        duration: '1h 45m',
                        fare_type: 'Non Refundable'
                    };
                }

                if (sampleKey === 'activity_day') {
                    typeSelect.value = 'activity_slider';
                    contentData = {
                        heading: 'Pahalgam Sightseeing Tour On A Private Basis',
                        intro: 'You’ll be covering these amazing experiences',
                        slider_images_text: 'packages/activity/p1.jpg\npackages/activity/p2.jpg\npackages/activity/p3.jpg',
                        experience_cards_text: '1. Aru Valley|packages/activity/aru.jpg\n2. Betaab Valley|packages/activity/betaab.jpg\n3. Chandanwari|packages/activity/chandanwari.jpg'
                    };
                }

                if (sampleKey === 'meals') {
                    typeSelect.value = 'meals_box';
                    contentData = {
                        heading: 'Day Meals',
                        meals_text: 'Breakfast At Standard Hotel\nLunch\nDinner At Standard Hotel'
                    };
                }

                if (sampleKey === 'recommended') {
                    typeSelect.value = 'recommendation_cards';
                    contentData = {
                        heading: 'Enrich Your Day With Experiences',
                        subheading: 'Fill up your day with highly recommended experiences.',
                        cards_text: 'Card One|packages/reco/r1.jpg\nCard Two|packages/reco/r2.jpg'
                    };
                }

                renderFields(typeSelect.value);
            }

            typeSelect.addEventListener('change', function () {
                renderFields(this.value);
            });

            form.querySelectorAll('.js-load-sample').forEach(btn => {
                btn.addEventListener('click', function () {
                    applySample(this.dataset.loadSample);
                });
            });

            renderFields(typeSelect.value);
        });
    }

    async function openWorkspaceModal(url) {
        crudBody.innerHTML = '<div class="text-muted">Loading form...</div>';
        crudTitle.textContent = 'Manage';
        crudModal.show();

        const res = await fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
        const data = await res.json();

        crudTitle.textContent = data.title || 'Manage';
        crudBody.innerHTML = data.html || '<div class="text-danger">Unable to load form.</div>';
        initWorkspaceSectionForms(crudBody);
    }

    async function submitWorkspaceForm(form) {
        const formData = new FormData(form);
        const action = form.getAttribute('action');

        const res = await fetch(action, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        });

        const data = await res.json();

        if (!res.ok || !data.success) {
            alert(data.message || 'Validation failed');
            return;
        }

        const refreshUrl = form.dataset.refreshUrl || '';

        if (refreshUrl === galleryContainer?.dataset.url) {
            galleryContainer.innerHTML = data.html || '';
        }

        if (refreshUrl === daysContainer?.dataset.url) {
            daysContainer.innerHTML = data.html || '';
        }

        crudModal.hide();
    }

    async function deleteWorkspaceItem(url, refreshUrl, confirmText) {
        if (!confirm(confirmText || 'Are you sure?')) return;

        const res = await fetch(url, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        });

        const data = await res.json();

        if (!res.ok || !data.success) {
            alert(data.message || 'Delete failed');
            return;
        }

        if (refreshUrl === galleryContainer?.dataset.url) {
            galleryContainer.innerHTML = data.html || '';
        }

        if (refreshUrl === daysContainer?.dataset.url) {
            daysContainer.innerHTML = data.html || '';
        }
    }

    document.addEventListener('click', function (e) {
        const openBtn = e.target.closest('.js-open-workspace-modal');
        if (openBtn) {
            e.preventDefault();
            openWorkspaceModal(openBtn.dataset.url);
            return;
        }

        const deleteBtn = e.target.closest('.js-workspace-delete');
        if (deleteBtn) {
            e.preventDefault();
            deleteWorkspaceItem(
                deleteBtn.dataset.url,
                deleteBtn.dataset.refreshUrl,
                deleteBtn.dataset.confirm
            );
        }
    });

    document.addEventListener('submit', function (e) {
        const form = e.target.closest('.js-workspace-form');
        if (form) {
            e.preventDefault();
            submitWorkspaceForm(form);
        }
    });

    loadHtmlInto(galleryContainer);
    loadHtmlInto(daysContainer);
});
</script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.copy-link-btn').forEach(btn => {
        btn.addEventListener('click', async function () {
            const text = this.dataset.copy || '';
            if (!text) return;

            try {
                await navigator.clipboard.writeText(text);
                this.textContent = 'Copied!';
                setTimeout(() => {
                    this.textContent = 'Copy Link';
                }, 1200);
            } catch (e) {
                alert('Unable to copy link');
            }
        });
    });

    // keep active tab in URL hash
    const hash = window.location.hash;
    if (hash) {
        const trigger = document.querySelector('[data-bs-target="' + hash + '"]');
        if (trigger) {
            new bootstrap.Tab(trigger).show();
        }
    }

    document.querySelectorAll('#pkgWorkspaceTabs [data-bs-toggle="pill"]').forEach(btn => {
        btn.addEventListener('shown.bs.tab', function () {
            const target = this.getAttribute('data-bs-target');
            if (target) {
                history.replaceState(null, null, target);
            }
        });
    });
});
</script>

@endsection