@php
    $isEdit = !empty($section->id);
    $action = $isEdit
        ? route('admin.packages.workspace.sections.update', [$package->id, $day->id, $section->id])
        : route('admin.packages.workspace.sections.store', [$package->id, $day->id]);

    $content = old('content_json', $section->content_json ?? []);
@endphp

<style>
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
    .section-config-box{
        border:1px solid #e9ecef;
        border-radius:18px;
        padding:18px;
        background:#fff;
    }
</style>

<form class="js-workspace-form js-workspace-section-form"
      method="POST"
      action="{{ $action }}"
      data-refresh-url="{{ route('admin.packages.workspace.days.list', $package->id) }}"
      data-content='@json($content)'>
    @csrf

    <div class="row g-3">
        <div class="col-md-4">
            <label class="form-label">Section Type</label>
            <select name="section_type" class="form-select js-section-type" required>
                @php $selectedType = old('section_type', $section->section_type ?? 'simple_text'); @endphp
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
            <input type="text" class="form-control" name="title" value="{{ old('title', $section->title ?? '') }}">
        </div>

        <div class="col-md-4">
            <label class="form-label">Subtitle</label>
            <input type="text" class="form-control" name="subtitle" value="{{ old('subtitle', $section->subtitle ?? '') }}">
        </div>

        <div class="col-md-4">
            <label class="form-label">Icon</label>
            <input type="text" class="form-control" name="icon" value="{{ old('icon', $section->icon ?? '') }}" placeholder="bi bi-car-front / bi bi-camera / bi bi-building">
        </div>

        <div class="col-md-4">
            <label class="form-label">Layout Style</label>
            <select class="form-select" name="layout_style">
                @php $layoutStyle = old('layout_style', $section->layout_style ?? 'default'); @endphp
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
            <select class="form-select" name="is_active">
                <option value="1" @selected((string)old('is_active', $section->is_active ?? 1) === '1')>Active</option>
                <option value="0" @selected((string)old('is_active', $section->is_active ?? 1) === '0')>Inactive</option>
            </select>
        </div>

        <div class="col-md-2">
            <label class="form-label">Sort</label>
            <input type="number" min="0" class="form-control" name="sort_order" value="{{ old('sort_order', $section->sort_order ?? 0) }}">
        </div>
    </div>

    <hr class="my-4">

    <div class="sample-helper-box">
        <div class="fw-semibold mb-2">Quick Sample Helpers</div>
        <button type="button" class="btn btn-sm btn-outline-primary js-load-sample" data-load-sample="arrival_transfer">Day 1 Arrival Transfer</button>
        <button type="button" class="btn btn-sm btn-outline-primary js-load-sample" data-load-sample="hotel_stay">Hotel Stay Card</button>
        <button type="button" class="btn btn-sm btn-outline-primary js-load-sample" data-load-sample="flight_transfer">Flight Card</button>
        <button type="button" class="btn btn-sm btn-outline-primary js-load-sample" data-load-sample="activity_day">Activity Slider</button>
        <button type="button" class="btn btn-sm btn-outline-primary js-load-sample" data-load-sample="meals">Meals Box</button>
        <button type="button" class="btn btn-sm btn-outline-primary js-load-sample" data-load-sample="recommended">Recommended Cards</button>
    </div>

    <div class="section-config-box">
        <div class="fw-semibold mb-3">Section Content</div>
        <div class="js-section-dynamic-fields"></div>
    </div>

    <div class="d-flex gap-2 mt-4">
        <button class="btn btn-primary">{{ $isEdit ? 'Update Section' : 'Save Section' }}</button>
        <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
    </div>
</form>

<script>
(function () {
    const modalRoot = document.currentScript.closest('.modal-body') || document;
    const typeSelect = modalRoot.querySelector('#sectionTypeSelect');
    const dynamicFields = modalRoot.querySelector('#sectionDynamicFields');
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
            html = `<div class="mb-3"><label class="form-label">Text</label><textarea class="form-control" rows="5" name="content_json[text]">${esc(v('text'))}</textarea></div>`;
        }

        if (type === 'divider_line') {
            html = `<div class="mb-3"><label class="form-label">Divider Label</label><input type="text" class="form-control" name="content_json[text]" value="${esc(v('text'))}"></div>`;
        }

        if (type === 'highlight_chips') {
            html = `<div class="mb-3"><label class="form-label">Chips (one per line)</label><textarea class="form-control" rows="5" name="content_json[chips_text]">${esc(v('chips_text'))}</textarea></div>`;
        }

        if (type === 'transfer_box') {
            html = `
                <div class="row g-3">
                    <div class="col-md-4"><label class="form-label">Transfer Type</label><input type="text" class="form-control" name="content_json[transfer_type]" value="${esc(v('transfer_type'))}" placeholder="Private Transfer"></div>
                    <div class="col-md-4"><label class="form-label">Vehicle Type</label><input type="text" class="form-control" name="content_json[vehicle_type]" value="${esc(v('vehicle_type'))}" placeholder="Sedan, SUV or similar"></div>
                    <div class="col-md-4"><label class="form-label">Stop Toggle Label</label><input type="text" class="form-control" name="content_json[stop_toggle_label]" value="${esc(v('stop_toggle_label'))}" placeholder="View 1 Stop"></div>

                    <div class="col-md-6"><label class="form-label">From Title</label><input type="text" class="form-control" name="content_json[from_title]" value="${esc(v('from_title', 'From'))}"></div>
                    <div class="col-md-6"><label class="form-label">From Value</label><input type="text" class="form-control" name="content_json[from_value]" value="${esc(v('from_value'))}"></div>

                    <div class="col-md-6"><label class="form-label">To Title</label><input type="text" class="form-control" name="content_json[to_title]" value="${esc(v('to_title', 'To'))}"></div>
                    <div class="col-md-6"><label class="form-label">To Value</label><input type="text" class="form-control" name="content_json[to_value]" value="${esc(v('to_value'))}"></div>

                    <div class="col-md-6"><label class="form-label">From Icon Class</label><input type="text" class="form-control" name="content_json[from_icon]" value="${esc(v('from_icon', 'bi bi-house-door'))}"></div>
                    <div class="col-md-6"><label class="form-label">To Icon Class</label><input type="text" class="form-control" name="content_json[to_icon]" value="${esc(v('to_icon', 'bi bi-airplane'))}"></div>

                    <div class="col-12"><label class="form-label">Stops (one per line)</label><textarea class="form-control" rows="4" name="content_json[stops_text]">${esc(v('stops_text'))}</textarea><small class="text-muted">Format: Stop Title|bi bi-geo-alt</small></div>
                </div>
            `;
        }

        if (type === 'stay_card') {
            html = `
                <div class="row g-3">
                    <div class="col-md-4"><label class="form-label">Section Heading</label><input type="text" class="form-control" name="content_json[hotel_name]" value="${esc(v('hotel_name', 'Check-In At Standard Hotel'))}"></div>
                    <div class="col-md-2"><label class="form-label">Nights</label><input type="number" min="0" class="form-control" name="content_json[nights]" value="${esc(v('nights', '1'))}"></div>
                    <div class="col-md-3"><label class="form-label">Check In</label><input type="text" class="form-control" name="content_json[check_in]" value="${esc(v('check_in', '2:00 PM'))}"></div>
                    <div class="col-md-3"><label class="form-label">Check Out</label><input type="text" class="form-control" name="content_json[check_out]" value="${esc(v('check_out', '11:00 AM'))}"></div>

                    <div class="col-md-12"><label class="form-label">Stay Subtitle</label><input type="text" class="form-control" name="content_json[stay_subtitle]" value="${esc(v('stay_subtitle', 'Stays will be allocated based on availability or similar category'))}"></div>

                    <div class="col-12"><label class="form-label">Hotel Cards (one per line)</label><textarea class="form-control" rows="5" name="content_json[hotel_cards_text]">${esc(v('hotel_cards_text'))}</textarea><small class="text-muted">Format: Hotel Name|Image Path|4/5|Gallery</small></div>

                    <div class="col-12"><label class="form-label">Inclusion Rows (one per line)</label><textarea class="form-control" rows="4" name="content_json[inclusions_text]">${esc(v('inclusions_text'))}</textarea><small class="text-muted">Example: Breakfast|Included</small></div>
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
                    <div class="col-md-6"><label class="form-label">Heading</label><input type="text" class="form-control" name="content_json[heading]" value="${esc(v('heading'))}"></div>
                    <div class="col-md-6"><label class="form-label">Short Intro</label><input type="text" class="form-control" name="content_json[intro]" value="${esc(v('intro'))}"></div>
                    <div class="col-12"><label class="form-label">Slider Images (one per line)</label><textarea class="form-control" rows="5" name="content_json[slider_images_text]">${esc(v('slider_images_text'))}</textarea></div>
                    <div class="col-12"><label class="form-label">Experience cards (one per line)</label><textarea class="form-control" rows="5" name="content_json[experience_cards_text]">${esc(v('experience_cards_text'))}</textarea><small class="text-muted">Format: Title|Image Path</small></div>
                </div>
            `;
        }

        if (type === 'meals_box') {
            html = `
                <div class="mb-3"><label class="form-label">Heading</label><input type="text" class="form-control" name="content_json[heading]" value="${esc(v('heading', 'Day Meals'))}"></div>
                <div class="mb-3"><label class="form-label">Meals Row</label><textarea class="form-control" rows="4" name="content_json[meals_text]">${esc(v('meals_text'))}</textarea><small class="text-muted">One per line. Example: Breakfast At Standard Hotel</small></div>
            `;
        }

        if (type === 'recommendation_cards') {
            html = `
                <div class="mb-3"><label class="form-label">Heading</label><input type="text" class="form-control" name="content_json[heading]" value="${esc(v('heading'))}"></div>
                <div class="mb-3"><label class="form-label">Subheading</label><input type="text" class="form-control" name="content_json[subheading]" value="${esc(v('subheading'))}"></div>
                <div class="mb-3"><label class="form-label">Cards (one per line)</label><textarea class="form-control" rows="5" name="content_json[cards_text]">${esc(v('cards_text'))}</textarea><small class="text-muted">Format: Title|Image Path</small></div>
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
                from_value: 'Airport',
                to_value: 'Hotel'
            };
        }

        if (sampleKey === 'hotel_stay') {
            typeSelect.value = 'stay_card';
            contentData = {
                hotel_name: 'Hotel Name',
                stars: '4',
                check_in: '2:00 PM',
                check_out: '11:00 AM',
                nights: '3',
                room_type: 'Standard',
                meal_plan: 'Breakfast Included',
                stay_images_text: "packages/stay/hotel1.jpg\npackages/stay/hotel2.jpg",
                inclusions_text: "Breakfast Included\nLunch Not Included\nDinner Not Included"
            };
        }

        if (sampleKey === 'flight_transfer') {
            typeSelect.value = 'flight_card';
            contentData = {
                airline: 'Airline Name',
                flight_no: 'AI-101',
                baggage: 'Cabin: 7KG',
                from_code: 'DEL',
                to_code: 'IXC',
                departure_time: '15:30',
                arrival_time: '16:15',
                from_city: 'Delhi',
                to_city: 'Chandigarh',
                duration: '45m',
                fare_type: 'Non Refundable'
            };
        }

        if (sampleKey === 'activity_day') {
            typeSelect.value = 'activity_slider';
            contentData = {
                heading: 'Activity Heading',
                intro: 'You’ll be covering these experiences',
                slider_images_text: "packages/activity/a1.jpg\npackages/activity/a2.jpg",
                experience_cards_text: "Activity One|packages/activity/c1.jpg\nActivity Two|packages/activity/c2.jpg"
            };
        }

        if (sampleKey === 'meals') {
            typeSelect.value = 'meals_box';
            contentData = {
                heading: 'Day Meals',
                meals_text: 'Breakfast At Hotel'
            };
        }

        if (sampleKey === 'recommended') {
            typeSelect.value = 'recommendation_cards';
            contentData = {
                heading: 'Enrich Your Day With Experiences',
                subheading: 'Highly recommended add-ons',
                cards_text: 'Card One|packages/reco/r1.jpg\nCard Two|packages/reco/r2.jpg'
            };
        }

        renderFields(typeSelect.value);
    }

    typeSelect.addEventListener('change', function () {
        renderFields(this.value);
    });

    modalRoot.querySelectorAll('[data-load-sample]').forEach(btn => {
        btn.addEventListener('click', function () {
            applySample(this.dataset.loadSample);
        });
    });

    renderFields(typeSelect.value);
})();
</script>