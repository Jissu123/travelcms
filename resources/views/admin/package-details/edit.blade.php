@extends('admin.layouts.app')

@section('content')
@php
    use Illuminate\Support\Facades\Storage;

    $heroGallery = is_array($detail->hero_gallery ?? null) ? $detail->hero_gallery : [];
    $cityDaysText = collect($detail->city_days ?? [])->map(fn($r) => ($r['days'] ?? '').'|'.($r['city'] ?? ''))->implode("\n");
    $featureIconsText = collect($detail->feature_icons ?? [])->map(fn($r) => ($r['icon'] ?? '').'|'.($r['label'] ?? ''))->implode("\n");
    $routeCardsText = collect($detail->route_cards ?? [])->implode("\n");
    $stayCategoriesText = collect($detail->stay_categories ?? [])->implode("\n");
    $tripHighlightsText = collect($detail->trip_highlights ?? [])->implode("\n");
    $inclusionsText = collect($detail->inclusions ?? [])->implode("\n");
    $exclusionsText = collect($detail->exclusions ?? [])->implode("\n");
    $knowBeforeText = collect($detail->know_before_you_go ?? [])->implode("\n");
    $moreLinksText = collect($detail->more_links ?? [])->map(fn($r) => ($r['label'] ?? '').'|'.($r['url'] ?? '#'))->implode("\n");

    $iconSuggestions = [
        'bi bi-car-front','bi bi-building','bi bi-cup-hot','bi bi-signpost-2','bi bi-airplane',
        'bi bi-airplane-engines','bi bi-bus-front','bi bi-camera','bi bi-map','bi bi-geo-alt',
        'bi bi-stars','bi bi-shield-check','bi bi-headset','bi bi-house-door','bi bi-tag'
    ];
@endphp

<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <div class="fw-bold fs-4">Package Details</div>
        <div class="text-muted small">{{ $package->name ?? $package->title }} ({{ $package->slug }})</div>
    </div>
    <a href="{{ route('admin.packages.index') }}" class="btn btn-outline-secondary">Back</a>
</div>

@if(session('success'))
    <div class="alert alert-success rounded-4">{{ session('success') }}</div>
@endif

<form method="POST" action="{{ route('admin.packages.details.update', $package->id) }}" enctype="multipart/form-data">
    @csrf

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body">
                    <h5 class="mb-3">Header & Sidebar</h5>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Page Title</label>
                            <input class="form-control" name="page_title" value="{{ old('page_title', $detail->page_title ?? $package->name) }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Duration Badge</label>
                            <input class="form-control" name="duration_badge" value="{{ old('duration_badge', $detail->duration_badge) }}" placeholder="7D/6N">
                        </div>
                        <div class="col-md-3">
                            <div class="form-check mt-4 pt-2">
                                <input class="form-check-input" type="checkbox" name="is_active" value="1" @checked(old('is_active', $detail->is_active ?? true))>
                                <label class="form-check-label">Active</label>
                            </div>
                        </div>
                    </div>

                    <div class="row g-3 mt-0">
                        <div class="col-md-3">
                            <label class="form-label">Sidebar Price</label>
                            <input type="number" step="0.01" class="form-control" name="sidebar_price" value="{{ old('sidebar_price', $detail->sidebar_price) }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Old Price</label>
                            <input type="number" step="0.01" class="form-control" name="sidebar_old_price" value="{{ old('sidebar_old_price', $detail->sidebar_old_price) }}">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Rating</label>
                            <input type="number" step="0.1" class="form-control" name="sidebar_rating" value="{{ old('sidebar_rating', $detail->sidebar_rating) }}">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Reviews</label>
                            <input type="number" class="form-control" name="sidebar_reviews" value="{{ old('sidebar_reviews', $detail->sidebar_reviews) }}">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Phone</label>
                            <input class="form-control" name="sidebar_phone" value="{{ old('sidebar_phone', $detail->sidebar_phone) }}">
                        </div>
                    </div>

                    <div class="row g-3 mt-0">
                        <div class="col-md-6">
                            <label class="form-label">Sidebar Button Text</label>
                            <input class="form-control" name="sidebar_button_text" value="{{ old('sidebar_button_text', $detail->sidebar_button_text) }}" placeholder="Send Enquiry">
                        </div>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body">
                    <h5 class="mb-3">Top Summary</h5>

                    <div class="mb-3">
                        <label class="form-label">City Days</label>
                        <textarea class="form-control" rows="4" name="city_days_text" placeholder="3|Reykjavik&#10;4|Akureyri">{{ old('city_days_text', $cityDaysText) }}</textarea>
                        <small class="text-muted">Format: days|city</small>
                    </div>

                    <div>
                        <label class="form-label">Feature Icons</label>
                        <textarea class="form-control" rows="5" name="feature_icons_text" placeholder="bi bi-car-front|Transfer Included&#10;bi bi-building|Stay Included">{{ old('feature_icons_text', $featureIconsText) }}</textarea>
                        <small class="text-muted">Format: bootstrap-icon-class|label</small>
                    </div>

                    <datalist id="iconList">
                        @foreach($iconSuggestions as $icon)
                            <option value="{{ $icon }}"></option>
                        @endforeach
                    </datalist>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body">
                    <h5 class="mb-3">Hero Gallery</h5>
                    <input type="file" class="form-control" name="hero_gallery_files[]" multiple accept=".jpg,.jpeg,.png,.webp,.mp4,.mov,.webm">

                    @if(!empty($heroGallery))
                        <div class="row g-2 mt-3">
                            @foreach($heroGallery as $media)
                                @php
                                    $ext = strtolower(pathinfo($media, PATHINFO_EXTENSION));
                                    $isVideo = in_array($ext, ['mp4','mov','webm']);
                                @endphp
                                <div class="col-md-4">
                                    <div class="border rounded-3 p-2">
                                        @if($isVideo)
                                            <video class="w-100 rounded-2 mb-2" style="height:130px;object-fit:cover" muted>
                                                <source src="{{ Storage::url($media) }}">
                                            </video>
                                        @else
                                            <img src="{{ Storage::url($media) }}" class="w-100 rounded-2 mb-2" style="height:130px;object-fit:cover" alt="">
                                        @endif
                                        <input type="hidden" name="existing_hero_gallery[]" value="{{ $media }}">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="remove_hero_gallery[]" value="{{ $media }}" id="rm_{{ $loop->index }}">
                                            <label class="form-check-label small" for="rm_{{ $loop->index }}">Remove</label>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body">
                    <h5 class="mb-3">Route / Categories / Highlights</h5>

                    <div class="mb-3">
                        <label class="form-label">Destination Routes</label>
                        <textarea class="form-control" rows="4" name="route_cards_text" placeholder="Reykjavík -> Akureyri&#10;Reykjavík -> Akureyri -> Reykjavík">{{ old('route_cards_text', $routeCardsText) }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Stay Categories</label>
                        <textarea class="form-control" rows="3" name="stay_categories_text" placeholder="Deluxe&#10;Premium">{{ old('stay_categories_text', $stayCategoriesText) }}</textarea>
                    </div>

                    <div>
                        <label class="form-label">Trip Highlights</label>
                        <textarea class="form-control" rows="6" name="trip_highlights_text" placeholder="One point per line">{{ old('trip_highlights_text', $tripHighlightsText) }}</textarea>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body">
                    <h5 class="mb-3">Tab Content HTML</h5>
                    <div class="alert alert-info rounded-4 small mb-3">
                        Yahan aap exact HTML sections paste kar sakte ho for screenshot-style design. Tabs working rahenge.
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Itinerary Tab HTML</label>
                        <textarea class="form-control" rows="8" name="tab_itinerary_html">{{ old('tab_itinerary_html', $detail->tab_itinerary_html) }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Summarised View Tab HTML</label>
                        <textarea class="form-control" rows="8" name="tab_summary_html">{{ old('tab_summary_html', $detail->tab_summary_html) }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Activities Tab HTML</label>
                        <textarea class="form-control" rows="8" name="tab_activities_html">{{ old('tab_activities_html', $detail->tab_activities_html) }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Flights Tab HTML</label>
                        <textarea class="form-control" rows="8" name="tab_flights_html">{{ old('tab_flights_html', $detail->tab_flights_html) }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Stay Tab HTML</label>
                        <textarea class="form-control" rows="8" name="tab_stay_html">{{ old('tab_stay_html', $detail->tab_stay_html) }}</textarea>
                    </div>

                    <div>
                        <label class="form-label">Transfers Tab HTML</label>
                        <textarea class="form-control" rows="8" name="tab_transfers_html">{{ old('tab_transfers_html', $detail->tab_transfers_html) }}</textarea>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body">
                    <h5 class="mb-3">Inclusions / Exclusions / Know Before You Go</h5>

                    <div class="mb-3">
                        <label class="form-label">Inclusions</label>
                        <textarea class="form-control" rows="6" name="inclusions_text">{{ old('inclusions_text', $inclusionsText) }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Exclusions</label>
                        <textarea class="form-control" rows="6" name="exclusions_text">{{ old('exclusions_text', $exclusionsText) }}</textarea>
                    </div>

                    <div>
                        <label class="form-label">Know Before You Go</label>
                        <textarea class="form-control" rows="6" name="know_before_you_go_text">{{ old('know_before_you_go_text', $knowBeforeText) }}</textarea>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body">
                    <h5 class="mb-3">Links & Policies</h5>

                    <div class="mb-3">
                        <label class="form-label">More Links</label>
                        <textarea class="form-control" rows="4" name="more_links_text" placeholder="Iceland Tour Packages|#&#10;Things to do in Iceland|#">{{ old('more_links_text', $moreLinksText) }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Confirmation Policy</label>
                        <textarea class="form-control" rows="5" name="confirmation_policy">{{ old('confirmation_policy', $detail->confirmation_policy) }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Refund Policy</label>
                        <textarea class="form-control" rows="5" name="refund_policy">{{ old('refund_policy', $detail->refund_policy) }}</textarea>
                    </div>

                    <div>
                        <label class="form-label">Cancellation Policy</label>
                        <textarea class="form-control" rows="6" name="cancellation_policy">{{ old('cancellation_policy', $detail->cancellation_policy) }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body">
                    <h5 class="mb-3">Promo Banner</h5>

                    <div class="mb-3">
                        <label class="form-label">Promo Title</label>
                        <input class="form-control" name="promo_title" value="{{ old('promo_title', $detail->promo_title) }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Promo Subtitle</label>
                        <textarea class="form-control" rows="3" name="promo_subtitle">{{ old('promo_subtitle', $detail->promo_subtitle) }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Promo Button Text</label>
                        <input class="form-control" name="promo_button_text" value="{{ old('promo_button_text', $detail->promo_button_text) }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Promo Button Link</label>
                        <input class="form-control" name="promo_button_link" value="{{ old('promo_button_link', $detail->promo_button_link) }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Left Image</label>
                        <input type="file" class="form-control" name="promo_image_left_file" accept=".jpg,.jpeg,.png,.webp">
                        @if($detail->promo_image_left)
                            <img src="{{ Storage::url($detail->promo_image_left) }}" class="w-100 rounded-3 mt-2" style="height:120px;object-fit:cover" alt="">
                        @endif
                    </div>

                    <div>
                        <label class="form-label">Right Image</label>
                        <input type="file" class="form-control" name="promo_image_right_file" accept=".jpg,.jpeg,.png,.webp">
                        @if($detail->promo_image_right)
                            <img src="{{ Storage::url($detail->promo_image_right) }}" class="w-100 rounded-3 mt-2" style="height:120px;object-fit:cover" alt="">
                        @endif
                    </div>
                </div>
            </div>

            <div class="d-grid">
                <button class="btn btn-primary btn-lg">Save Package Details</button>
            </div>
        </div>
    </div>
</form>
@endsection