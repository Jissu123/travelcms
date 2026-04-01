@php
    $sectionItem = $item ?? $section ?? null;
    $content = old('content_json', $sectionItem->content_json ?? []);
@endphp

<style>
    .section-config-box {
        border: 1px solid #e9ecef;
        border-radius: 18px;
        padding: 18px;
        background: #fff;
    }
    .sample-helper-box{
        border:1px dashed #cfd6df;
        background:#f8fafc;
        border-radius:16px;
        padding:14px;
        margin-bottom:18px;
    }
    .sample-helper-box .btn{
        margin:4px 6px 4px 0;
    }
</style>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-4">
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label">Section Type</label>
                <select name="section_type" id="sectionTypeSelect" class="form-select" required>
                    @php $selectedType = old('section_type', $sectionItem->section_type ?? 'simple_text'); @endphp
                    <option value="simple_text" @selected($selectedType === 'simple_text')>Simple Text</option>
                    <option value="notice_box" @selected($selectedType === 'notice_box')>Notice Box</option>
                    <option value="checkout_notice" @selected($selectedType === 'checkout_notice')>Checkout Notice</option>
                    <option value="transfer_box" @selected($selectedType === 'transfer_box')>Transfer Box</option>
                    <option value="stay_card" @selected($selectedType === 'stay_card')>Stay Card</option>
                    <option value="flight_card" @selected($selectedType === 'flight_card')>Flight Card</option>
                    <option value="activity_slider" @selected($selectedType === 'activity_slider')>Activity Slider</option>
                    <option value="meals_box" @selected($selectedType === 'meals_box')>Meals Box</option>
                    <option value="recommendation_cards" @selected($selectedType === 'recommendation_cards')>Recommendation Cards</option>
                    <option value="divider_line" @selected($selectedType === 'divider_line')>Divider Line</option>
                    <option value="highlight_chips" @selected($selectedType === 'highlight_chips')>Highlight Chips</option>
                </select>
            </div>

            <div class="col-md-4">
                <label class="form-label">Title</label>
                <input type="text" class="form-control" name="title" value="{{ old('title', $sectionItem->title ?? '') }}">
            </div>

            <div class="col-md-4">
                <label class="form-label">Subtitle</label>
                <input type="text" class="form-control" name="subtitle" value="{{ old('subtitle', $sectionItem->subtitle ?? '') }}">
            </div>

            <div class="col-md-4">
                <label class="form-label">Icon Class</label>
                <input type="text" class="form-control" name="icon" value="{{ old('icon', $sectionItem->icon ?? '') }}" placeholder="bi bi-car-front / bi bi-airplane">
            </div>

            <div class="col-md-4">
                <label class="form-label">Layout Style</label>
                <select class="form-select" name="layout_style">
                    @php $layoutStyle = old('layout_style', $sectionItem->layout_style ?? 'default'); @endphp
                    <option value="default" @selected($layoutStyle === 'default')>Default</option>
                    <option value="bordered" @selected($layoutStyle === 'bordered')>Bordered</option>
                    <option value="dotted" @selected($layoutStyle === 'dotted')>Dotted</option>
                    <option value="card" @selected($layoutStyle === 'card')>Card</option>
                    <option value="timeline" @selected($layoutStyle === 'timeline')>Timeline</option>
                    <option value="compact" @selected($layoutStyle === 'compact')>Compact</option>
                </select>
            </div>

            <div class="col-md-2">
                <label class="form-label">Status</label>
                <select name="is_active" class="form-select">
                    <option value="1" @selected((string)old('is_active', $sectionItem->is_active ?? 1) === '1')>Active</option>
                    <option value="0" @selected((string)old('is_active', $sectionItem->is_active ?? 1) === '0')>Inactive</option>
                </select>
            </div>

            <div class="col-md-2">
                <label class="form-label">Sort Order</label>
                <input type="number" min="0" class="form-control" name="sort_order" value="{{ old('sort_order', $sectionItem->sort_order ?? 0) }}">
            </div>
        </div>

        <hr class="my-4">

        <div class="sample-helper-box">
            <div class="fw-semibold mb-2">Quick Sample Helpers</div>
            <div class="small text-muted mb-2">Click sample button, then selected section type ke fields auto-fill ho jayenge.</div>

            <button type="button" class="btn btn-sm btn-outline-primary" data-load-sample="arrival_transfer">Day 1 Arrival Transfer</button>
            <button type="button" class="btn btn-sm btn-outline-primary" data-load-sample="hotel_stay">Hotel Stay Card</button>
            <button type="button" class="btn btn-sm btn-outline-primary" data-load-sample="flight_transfer">Flight + Transfer</button>
            <button type="button" class="btn btn-sm btn-outline-primary" data-load-sample="activity_day">Activity Day</button>
            <button type="button" class="btn btn-sm btn-outline-primary" data-load-sample="meals">Meals Box</button>
            <button type="button" class="btn btn-sm btn-outline-primary" data-load-sample="recommended">Recommended Cards</button>
        </div>

        <div class="section-config-box">
            <div class="fw-semibold mb-3">Section Content</div>
            <div id="sectionDynamicFields"></div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const typeSelect = document.getElementById('sectionTypeSelect');
    const dynamicFields = document.getElementById('sectionDynamicFields');
    let contentData = @json($content);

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
                    <div class="col-md-4">
                        <label class="form-label">Transfer Type</label>
                        <input type="text" class="form-control" name="content_json[transfer_type]" value="${esc(v('transfer_type'))}" placeholder="Private Transfer / Shared Transfer">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Vehicle Type</label>
                        <input type="text" class="form-control" name="content_json[vehicle_type]" value="${esc(v('vehicle_type'))}" placeholder="Sedan / SUV / Coach">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Stop Text</label>
                        <input type="text" class="form-control" name="content_json[stop_text]" value="${esc(v('stop_text'))}" placeholder="+ View 1 Stop">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">From</label>
                        <input type="text" class="form-control" name="content_json[from_value]" value="${esc(v('from_value'))}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">To</label>
                        <input type="text" class="form-control" name="content_json[to_value]" value="${esc(v('to_value'))}">
                    </div>
                </div>
            `;
        }

        if (type === 'stay_card') {
            html = `
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Hotel Name</label>
                        <input type="text" class="form-control" name="content_json[hotel_name]" value="${esc(v('hotel_name'))}">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Stars</label>
                        <input type="number" min="1" max="5" class="form-control" name="content_json[stars]" value="${esc(v('stars'))}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Check In</label>
                        <input type="text" class="form-control" name="content_json[check_in]" value="${esc(v('check_in'))}" placeholder="2:00 PM">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Check Out</label>
                        <input type="text" class="form-control" name="content_json[check_out]" value="${esc(v('check_out'))}" placeholder="11:00 AM">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Nights</label>
                        <input type="number" min="0" class="form-control" name="content_json[nights]" value="${esc(v('nights'))}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Room Type</label>
                        <input type="text" class="form-control" name="content_json[room_type]" value="${esc(v('room_type'))}">
                    </div>
                    <div class="col-md-5">
                        <label class="form-label">Meal Plan</label>
                        <input type="text" class="form-control" name="content_json[meal_plan]" value="${esc(v('meal_plan'))}" placeholder="Breakfast Included">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Stay Image URLs / paths (one per line)</label>
                        <textarea class="form-control" rows="5" name="content_json[stay_images_text]">${esc(v('stay_images_text'))}</textarea>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Inclusion rows (one per line)</label>
                        <textarea class="form-control" rows="4" name="content_json[inclusions_text]">${esc(v('inclusions_text'))}</textarea>
                    </div>
                </div>
            `;
        }

        if (type === 'flight_card') {
            html = `
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Airline</label>
                        <input type="text" class="form-control" name="content_json[airline]" value="${esc(v('airline'))}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Flight Number</label>
                        <input type="text" class="form-control" name="content_json[flight_no]" value="${esc(v('flight_no'))}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Baggage</label>
                        <input type="text" class="form-control" name="content_json[baggage]" value="${esc(v('baggage'))}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">From Code</label>
                        <input type="text" class="form-control" name="content_json[from_code]" value="${esc(v('from_code'))}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">To Code</label>
                        <input type="text" class="form-control" name="content_json[to_code]" value="${esc(v('to_code'))}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Departure Time</label>
                        <input type="text" class="form-control" name="content_json[departure_time]" value="${esc(v('departure_time'))}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Arrival Time</label>
                        <input type="text" class="form-control" name="content_json[arrival_time]" value="${esc(v('arrival_time'))}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">From City</label>
                        <input type="text" class="form-control" name="content_json[from_city]" value="${esc(v('from_city'))}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">To City</label>
                        <input type="text" class="form-control" name="content_json[to_city]" value="${esc(v('to_city'))}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Duration</label>
                        <input type="text" class="form-control" name="content_json[duration]" value="${esc(v('duration'))}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Fare Type</label>
                        <input type="text" class="form-control" name="content_json[fare_type]" value="${esc(v('fare_type'))}">
                    </div>
                </div>
            `;
        }

        if (type === 'activity_slider') {
            html = `
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Heading</label>
                        <input type="text" class="form-control" name="content_json[heading]" value="${esc(v('heading'))}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Short Intro</label>
                        <input type="text" class="form-control" name="content_json[intro]" value="${esc(v('intro'))}">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Slider Images (one per line)</label>
                        <textarea class="form-control" rows="5" name="content_json[slider_images_text]">${esc(v('slider_images_text'))}</textarea>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Experience cards (one per line)</label>
                        <textarea class="form-control" rows="5" name="content_json[experience_cards_text]">${esc(v('experience_cards_text'))}</textarea>
                        <small class="text-muted">Format: Title|Image Path</small>
                    </div>
                </div>
            `;
        }

        if (type === 'meals_box') {
            html = `
                <div class="mb-3">
                    <label class="form-label">Heading</label>
                    <input type="text" class="form-control" name="content_json[heading]" value="${esc(v('heading', 'Day Meals'))}">
                </div>
                <div class="mb-3">
                    <label class="form-label">Meals (one per line)</label>
                    <textarea class="form-control" rows="5" name="content_json[meals_text]">${esc(v('meals_text'))}</textarea>
                </div>
            `;
        }

        if (type === 'recommendation_cards') {
            html = `
                <div class="mb-3">
                    <label class="form-label">Heading</label>
                    <input type="text" class="form-control" name="content_json[heading]" value="${esc(v('heading'))}">
                </div>
                <div class="mb-3">
                    <label class="form-label">Subheading</label>
                    <input type="text" class="form-control" name="content_json[subheading]" value="${esc(v('subheading'))}">
                </div>
                <div class="mb-3">
                    <label class="form-label">Cards (one per line)</label>
                    <textarea class="form-control" rows="5" name="content_json[cards_text]">${esc(v('cards_text'))}</textarea>
                    <small class="text-muted">Format: Title|Image Path</small>
                </div>
            `;
        }

        dynamicFields.innerHTML = html;
    }

    function applySample(sampleKey) {
        if (sampleKey === 'arrival_transfer') {
            typeSelect.value = 'transfer_box';
            contentData = {
                transfer_type: 'Private Transfer',
                vehicle_type: 'Sedan',
                stop_text: '',
                from_value: 'Keflavik International Airport',
                to_value: 'Hotel Reykjavik Grand in Reykjavik'
            };
        }

        if (sampleKey === 'hotel_stay') {
            typeSelect.value = 'stay_card';
            contentData = {
                hotel_name: 'Hotel Reykjavik Grand',
                stars: '4',
                check_in: '2:00 PM',
                check_out: '11:00 AM',
                nights: '3',
                room_type: 'Standard',
                meal_plan: 'Breakfast Included',
                stay_images_text: "packages/stay/hotel1.jpg\npackages/stay/hotel2.jpg\npackages/stay/hotel3.jpg\npackages/stay/hotel4.jpg",
                inclusions_text: "Breakfast Included\nLunch Not Included\nDinner Not Included"
            };
        }

        if (sampleKey === 'flight_transfer') {
            typeSelect.value = 'flight_card';
            contentData = {
                airline: 'Icelandair',
                flight_no: 'FI-234',
                baggage: 'Cabin: N/A | Checkin: N/A',
                from_code: 'RKV',
                to_code: 'AEY',
                departure_time: '15:30',
                arrival_time: '16:15',
                from_city: 'Reykjavik',
                to_city: 'Akureyri',
                duration: '45m',
                fare_type: 'Non Refundable'
            };
        }

        if (sampleKey === 'activity_day') {
            typeSelect.value = 'activity_slider';
            contentData = {
                heading: 'Golden Circle Tour On A Shared Basis',
                intro: 'You’ll be covering these amazing experiences',
                slider_images_text: "packages/activity/a1.jpg\npackages/activity/a2.jpg\npackages/activity/a3.jpg",
                experience_cards_text: "Thingvellir National Park|packages/activity/c1.jpg\nGullfoss Waterfall|packages/activity/c2.jpg\nGeysir|packages/activity/c3.jpg"
            };
        }

        if (sampleKey === 'meals') {
            typeSelect.value = 'meals_box';
            contentData = {
                heading: 'Day Meals',
                meals_text: 'Breakfast At Hotel Reykjavik Grand'
            };
        }

        if (sampleKey === 'recommended') {
            typeSelect.value = 'recommendation_cards';
            contentData = {
                heading: 'Enrich Your Day With Experiences',
                subheading: 'Fill your day with some of the highly recommended experiences.',
                cards_text: 'The Settlement Exhibition|packages/reco/r1.jpg\nPerlan Museum Of Icelandic Natural Wonders|packages/reco/r2.jpg'
            };
        }

        renderFields(typeSelect.value);
    }

    typeSelect.addEventListener('change', function () {
        renderFields(this.value);
    });

    document.querySelectorAll('[data-load-sample]').forEach(btn => {
        btn.addEventListener('click', function () {
            applySample(this.dataset.loadSample);
        });
    });

    renderFields(typeSelect.value);
});
</script>