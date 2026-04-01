@php
    use Illuminate\Support\Str;
    use Illuminate\Support\Facades\Storage;

    $resolveSectionImage = function ($path) {
        if (empty($path)) return asset('assets/img/placeholder-package.svg');
        if (Str::startsWith($path, ['http://', 'https://', '//'])) return $path;
        if (Str::startsWith($path, ['assets/', 'images/', 'img/'])) return asset($path);
        return Storage::url($path);
    };

    $content = is_array($section->content_json ?? null) ? $section->content_json : [];

    $parseLinePairs = function ($text) {
        return collect(preg_split('/\r\n|\r|\n/', (string)$text))
            ->map(function ($line) {
                $line = trim($line);
                if ($line === '') return null;
                [$title, $image] = array_pad(explode('|', $line, 2), 2, '');
                return [
                    'title' => trim($title),
                    'image' => trim($image),
                ];
            })
            ->filter()
            ->values();
    };
@endphp

@switch($section->section_type)

    @case('simple_text')
    @case('notice_box')
    @case('checkout_notice')
        <div class="pkg-section-box {{ $section->section_type === 'checkout_notice' ? 'pkg-alert-box' : '' }}">
            @if($section->title)
                <div class="pkg-section-heading">
                    @if($section->icon)<i class="{{ $section->icon }}"></i>@endif
                    <span>{{ $section->title }}</span>
                </div>
            @endif
            <div class="pkg-section-text">{!! nl2br(e($content['text'] ?? '')) !!}</div>
        </div>
        @break

    @case('divider_line')
        <div class="pkg-divider-line">
            @if(!empty($content['text']))
                <span>{{ $content['text'] }}</span>
            @endif
        </div>
        @break

    @case('highlight_chips')
        @php
            $chips = collect(preg_split('/\r\n|\r|\n/', (string)($content['chips_text'] ?? '')))
                ->map(fn($line) => trim($line))
                ->filter()
                ->values();
        @endphp
        @if($chips->count())
            <div class="pkg-chip-row">
                @foreach($chips as $chip)
                    <span class="pkg-chip">{{ $chip }}</span>
                @endforeach
            </div>
        @endif
        @break

    @case('transfer_box')
        @php
            $stops = collect(preg_split('/\r\n|\r|\n/', (string)($content['stops_text'] ?? '')))
                ->map(function ($line) {
                    $line = trim($line);
                    if ($line === '') return null;
                    [$title, $icon] = array_pad(explode('|', $line, 2), 2, '');
                    return ['title' => trim($title), 'icon' => trim($icon ?: 'bi bi-geo-alt')];
                })
                ->filter()
                ->values();
        @endphp

        <div class="pkg-section-card">
            <div class="pkg-section-heading">
                <i class="{{ $section->icon ?: 'bi bi-car-front' }}"></i>
                <span>{{ $content['transfer_type'] ?? ($section->title ?: 'Private Transfer') }}</span>
            </div>

            <div class="pkg-card-subtitle mb-3">{{ $content['vehicle_type'] ?? 'Transfer in Sedan, SUV or similar' }}</div>

            <div class="pkg-transfer-timeline">
                <div class="pkg-transfer-node">
                    <div class="pkg-transfer-label">{{ $content['from_title'] ?? 'From' }}</div>
                    <div class="pkg-transfer-box">
                        <i class="{{ $content['from_icon'] ?? 'bi bi-house-door' }}"></i>
                        <span>{{ $content['from_value'] ?? '' }}</span>
                    </div>
                </div>

                @if($stops->count())
                    <div class="pkg-transfer-stop-toggle">
                        {{ $content['stop_toggle_label'] ?? ('View '.$stops->count().' Stop') }}
                    </div>

                    @foreach($stops as $stop)
                        <div class="pkg-transfer-node pkg-transfer-node-stop">
                            <div class="pkg-transfer-box">
                                <i class="{{ $stop['icon'] }}"></i>
                                <span>{{ $stop['title'] }}</span>
                            </div>
                        </div>
                    @endforeach
                @endif

                <div class="pkg-transfer-node">
                    <div class="pkg-transfer-label">{{ $content['to_title'] ?? 'To' }}</div>
                    <div class="pkg-transfer-box">
                        <i class="{{ $content['to_icon'] ?? 'bi bi-airplane' }}"></i>
                        <span>{{ $content['to_value'] ?? '' }}</span>
                    </div>
                </div>
            </div>
        </div>
        @break

    @case('stay_card')
        @php
            $hotelCards = collect(preg_split('/\r\n|\r|\n/', (string)($content['hotel_cards_text'] ?? '')))
                ->map(function ($line) {
                    $line = trim($line);
                    if ($line === '') return null;
                    [$title, $image, $rating, $galleryLabel] = array_pad(explode('|', $line, 4), 4, '');
                    return [
                        'title' => trim($title),
                        'image' => trim($image),
                        'rating' => trim($rating),
                        'gallery_label' => trim($galleryLabel ?: 'Gallery'),
                    ];
                })
                ->filter()
                ->values();

            $stayInclusions = collect(preg_split('/\r\n|\r|\n/', (string)($content['inclusions_text'] ?? '')))
                ->map(function ($line) {
                    $line = trim($line);
                    if ($line === '') return null;
                    [$label, $status] = array_pad(explode('|', $line, 2), 2, '');
                    return ['label' => trim($label), 'status' => trim($status ?: 'Included')];
                })
                ->filter()
                ->values();
        @endphp

        <div class="pkg-section-card">
            <div class="pkg-section-heading">
                <i class="{{ $section->icon ?: 'bi bi-building' }}"></i>
                <span>{{ $content['hotel_name'] ?? 'Check-In At Standard Hotel' }}</span>
            </div>

            <div class="pkg-stay-meta">
                <div>
                    <label>Check In</label>
                    <div>{{ $content['check_in'] ?? '-' }}</div>
                </div>
                <div class="pkg-stay-divider">{{ $content['nights'] ?? 0 }}N</div>
                <div class="text-end">
                    <label>Check Out</label>
                    <div>{{ $content['check_out'] ?? '-' }}</div>
                </div>
            </div>

            @if(!empty($content['stay_subtitle']))
                <div class="pkg-stay-note mb-3">{{ $content['stay_subtitle'] }}</div>
            @endif

            @if($hotelCards->count())
                <div class="pkg-stay-card-grid">
                    @foreach($hotelCards as $card)
                        <div class="pkg-stay-option-card">
                            <div class="pkg-stay-option-img">
                                <img src="{{ $resolveSectionImage($card['image']) }}" alt="{{ $card['title'] }}">
                                <span class="pkg-stay-gallery-badge"><i class="bi bi-images"></i> {{ $card['gallery_label'] }}</span>
                                @if($card['rating'])
                                    <span class="pkg-stay-rating-badge"><i class="bi bi-star-fill"></i> {{ $card['rating'] }}</span>
                                @endif
                            </div>
                            <div class="pkg-stay-option-title">{{ $card['title'] }}</div>
                        </div>
                    @endforeach
                </div>
            @endif

            @if($stayInclusions->count())
                <div class="pkg-inclusion-strip">
                    @foreach($stayInclusions as $inc)
                        <div class="pkg-inclusion-item">
                            <div class="fw-semibold">{{ $inc['label'] }}</div>
                            <div class="text-success small">{{ $inc['status'] }}</div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
        @break

    @case('flight_card')
        <div class="pkg-section-card">
            <div class="pkg-section-heading">
                <i class="{{ $section->icon ?: 'bi bi-airplane' }}"></i>
                <span>{{ $section->title ?: 'Flight' }}</span>
            </div>

            @if(!empty($content['airline']) || !empty($content['flight_no']))
                <div class="pkg-card-subtitle">
                    {{ $content['airline'] ?? '' }}
                    @if(!empty($content['flight_no'])) • {{ $content['flight_no'] }} @endif
                </div>
            @endif

            <div class="pkg-flight-box">
                <div class="pkg-flight-col">
                    <div class="pkg-flight-time">{{ $content['departure_time'] ?? '--:--' }}</div>
                    <div class="pkg-flight-code">{{ $content['from_code'] ?? '---' }}</div>
                    <div class="pkg-flight-city">{{ $content['from_city'] ?? '' }}</div>
                </div>

                <div class="pkg-flight-mid">
                    <div class="pkg-flight-duration">{{ $content['duration'] ?? '' }}</div>
                    <div class="pkg-flight-line">✈</div>
                </div>

                <div class="pkg-flight-col text-end">
                    <div class="pkg-flight-time">{{ $content['arrival_time'] ?? '--:--' }}</div>
                    <div class="pkg-flight-code">{{ $content['to_code'] ?? '---' }}</div>
                    <div class="pkg-flight-city">{{ $content['to_city'] ?? '' }}</div>
                </div>
            </div>

            <div class="pkg-flight-bottom">
                <span>{{ $content['baggage'] ?? 'Cabin: N/A' }}</span>
                <span>{{ $content['fare_type'] ?? 'Non Refundable' }}</span>
            </div>
        </div>
        @break

    @case('activity_slider')
        @php
            $sliderImages = collect(preg_split('/\r\n|\r|\n/', (string)($content['slider_images_text'] ?? '')))
                ->map(fn($line) => trim($line))
                ->filter()
                ->values();

            $expCards = $parseLinePairs($content['experience_cards_text'] ?? '');
            $sliderId = 'activitySlider_'.$section->id;
        @endphp

        <div class="pkg-section-card">
            <div class="pkg-section-heading">
                <i class="{{ $section->icon ?: 'bi bi-camera' }}"></i>
                <span>{{ $content['heading'] ?? ($section->title ?: 'Activity') }}</span>
            </div>

            @if(!empty($content['intro']))
                <div class="pkg-card-subtitle">{{ $content['intro'] }}</div>
            @endif

            @if($sliderImages->count())
                <div id="{{ $sliderId }}" class="carousel slide pkg-mini-carousel" data-bs-ride="carousel" data-bs-interval="3500">
                    <div class="carousel-inner">
                        @foreach($sliderImages as $img)
                            <div class="carousel-item @if($loop->first) active @endif">
                                <img src="{{ $resolveSectionImage($img) }}" class="d-block w-100" alt="Activity image">
                            </div>
                        @endforeach
                    </div>

                    @if($sliderImages->count() > 1)
                        <button class="carousel-control-prev" type="button" data-bs-target="#{{ $sliderId }}" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon"></span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#{{ $sliderId }}" data-bs-slide="next">
                            <span class="carousel-control-next-icon"></span>
                        </button>
                    @endif
                </div>
            @endif

            @if($expCards->count())
                <div class="pkg-exp-grid">
                    @foreach($expCards as $card)
                        <div class="pkg-exp-card">
                            @if(!empty($card['image']))
                                <img src="{{ $resolveSectionImage($card['image']) }}" alt="{{ $card['title'] }}">
                            @endif
                            <div class="pkg-exp-title">{{ $card['title'] }}</div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
        @break

    @case('meals_box')
        @php
            $meals = collect(preg_split('/\r\n|\r|\n/', (string)($content['meals_text'] ?? '')))
                ->map(fn($line) => trim($line))
                ->filter()
                ->values();
        @endphp
        <div class="pkg-section-card">
            <div class="pkg-section-heading">
                <i class="{{ $section->icon ?: 'bi bi-cup-hot' }}"></i>
                <span>{{ $content['heading'] ?? ($section->title ?: 'Day Meals') }}</span>
            </div>

            @if($meals->count())
                <div class="pkg-meals-inline">
                    @foreach($meals as $meal)
                        <span>{{ $meal }}</span>
                        @if(!$loop->last)<em>or</em>@endif
                    @endforeach
                </div>
            @endif
        </div>
        @break

    @case('recommendation_cards')
        @php
            $cards = $parseLinePairs($content['cards_text'] ?? '');
        @endphp
        <div class="pkg-section-card pkg-reco-box">
            <div class="pkg-reco-top">
                <div>
                    <div class="pkg-reco-mini">RECOMMENDED</div>
                    <div class="pkg-reco-heading">{{ $content['heading'] ?? $section->title ?? 'Enrich Your Day With Experiences' }}</div>
                    @if(!empty($content['subheading']))
                        <div class="pkg-card-subtitle">{{ $content['subheading'] }}</div>
                    @endif
                </div>
                <div class="pkg-reco-icon">
                    <i class="{{ $section->icon ?: 'bi bi-stars' }}"></i>
                </div>
            </div>

            @if($cards->count())
                <div class="pkg-reco-grid">
                    @foreach($cards as $card)
                        <div class="pkg-reco-card">
                            @if(!empty($card['image']))
                                <img src="{{ $resolveSectionImage($card['image']) }}" alt="{{ $card['title'] }}">
                            @endif
                            <div class="pkg-reco-title">{{ $card['title'] }}</div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
        @break

@endswitch