@php
    use Illuminate\Support\Facades\Storage;
    use Illuminate\Support\Str;

    $currentImage = null;
    if (!empty($package->image_path)) {
        if (Str::startsWith($package->image_path, ['http://', 'https://', '//'])) {
            $currentImage = $package->image_path;
        } elseif (Str::startsWith($package->image_path, ['assets/', 'images/', 'img/'])) {
            $currentImage = asset($package->image_path);
        } else {
            $currentImage = Storage::url($package->image_path);
        }
    }

    $heroGallerySource = $package->hero_gallery ?? [];
    if (is_string($heroGallerySource)) {
        $decoded = json_decode($heroGallerySource, true);
        $heroGallerySource = is_array($decoded) ? $decoded : [];
    }
    $existingHeroGallery = old('existing_hero_gallery', is_array($heroGallerySource) ? $heroGallerySource : []);

    $oldDailyPlans = old('daily_plans');
    $dailyPlansSource = $package->daily_plans ?? [];
    if (is_string($dailyPlansSource)) {
        $decoded = json_decode($dailyPlansSource, true);
        $dailyPlansSource = is_array($decoded) ? $decoded : [];
    }

    $existingDailyPlans = is_array($oldDailyPlans)
        ? $oldDailyPlans
        : (is_array($dailyPlansSource) ? $dailyPlansSource : []);

    if (empty($existingDailyPlans)) {
        $fallbackDays = (int) old('total_days', $package->total_days ?? 1);
        $fallbackDays = max($fallbackDays, 1);

        for ($i = 1; $i <= $fallbackDays; $i++) {
            $existingDailyPlans[] = [
                'day' => $i,
                'title' => 'Day ' . $i,
                'city' => '',
                'meals' => '',
                'summary' => '',
                'leisure_note' => '',
                'description' => '',
                'recommendations' => '',
                'activities_notes' => '',
                'flights_notes' => '',
                'stay_notes' => '',
                'transfer_notes' => '',
            ];
        }
    }

    $cityBreakupSource = $package->city_day_breakup ?? [];
    if (is_string($cityBreakupSource)) {
        $decoded = json_decode($cityBreakupSource, true);
        $cityBreakupSource = is_array($decoded) ? $decoded : [];
    }

    $cityBreakupText = old('city_day_breakup_text');
    if ($cityBreakupText === null) {
        $cityBreakupText = collect($cityBreakupSource)->map(function ($row) {
            if (is_array($row)) {
                return trim(($row['days'] ?? '') . '|' . ($row['city'] ?? ''));
            }
            return '';
        })->filter()->implode("\n");
    }

    $featureIconsSource = $package->feature_icons ?? [];
    if (is_string($featureIconsSource)) {
        $decoded = json_decode($featureIconsSource, true);
        $featureIconsSource = is_array($decoded) ? $decoded : [];
    }

    $featureIconsText = old('feature_icons_text');
    if ($featureIconsText === null) {
        $featureIconsText = collect($featureIconsSource)->map(function ($row) {
            if (is_array($row)) {
                return trim(($row['icon'] ?? '') . '|' . ($row['label'] ?? ''));
            }
            return '';
        })->filter()->implode("\n");
    }

    $highlightsSource = $package->highlights ?? [];
    if (is_string($highlightsSource)) {
        $decoded = json_decode($highlightsSource, true);
        $highlightsSource = is_array($decoded) ? $decoded : preg_split('/\r\n|\r|\n/', $highlightsSource);
    }
    $highlightsText = old('highlights_text', is_array($highlightsSource) ? implode("\n", array_filter($highlightsSource)) : ($highlightsSource ?? ''));

    $inclusionsSource = $package->inclusions ?? [];
    if (is_string($inclusionsSource)) {
        $decoded = json_decode($inclusionsSource, true);
        $inclusionsSource = is_array($decoded) ? $decoded : preg_split('/\r\n|\r|\n/', $inclusionsSource);
    }
    $inclusionsText = old('inclusions', is_array($inclusionsSource) ? implode("\n", array_filter($inclusionsSource)) : ($inclusionsSource ?? ''));

    $exclusionsSource = $package->exclusions ?? [];
    if (is_string($exclusionsSource)) {
        $decoded = json_decode($exclusionsSource, true);
        $exclusionsSource = is_array($decoded) ? $decoded : preg_split('/\r\n|\r|\n/', $exclusionsSource);
    }
    $exclusionsText = old('exclusions', is_array($exclusionsSource) ? implode("\n", array_filter($exclusionsSource)) : ($exclusionsSource ?? ''));

    $durationDaysValue = old('duration_days', $package->duration_days ?? $package->total_days ?? 1);
    $durationNightsValue = old('duration_nights', $package->duration_nights ?? max(((int)($package->total_days ?? 1)) - 1, 0));
    $packageCategoryValue = old('package_category', $package->package_category ?? '');
@endphp

<link rel="stylesheet" href="https://cdn.ckeditor.com/ckeditor5/47.6.1/ckeditor5.css">

<style>
.package-admin-section{border:0;border-radius:1.25rem;box-shadow:0 10px 28px rgba(15,23,42,.06)}
.package-admin-section + .package-admin-section{margin-top:1.25rem}
.package-admin-title{font-size:1.05rem;font-weight:700;margin-bottom:1rem}
.package-chip{display:inline-flex;align-items:center;gap:.5rem;padding:.45rem .85rem;border-radius:999px;background:#eef6ff;border:1px solid #cfe0ff;color:#0d6efd;font-weight:600;font-size:.85rem}
.repeater-card,.day-card{border:1px solid #e7ebf3;border-radius:1rem;background:#fff;box-shadow:0 4px 16px rgba(15,23,42,.04)}
.repeater-card{padding:1rem}
.day-card{padding:1rem}
.day-card + .day-card{margin-top:1rem}
.day-toolbar{display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:.75rem;margin-bottom:1rem}
.day-gallery-thumb,.hero-gallery-thumb{width:100%;height:110px;object-fit:cover;border-radius:.85rem}
.package-form-side{position:sticky;top:90px}
.mobile-scroll-tabs{display:flex;gap:.5rem;overflow:auto;padding-bottom:.25rem}
.mobile-scroll-tabs::-webkit-scrollbar{height:6px}
@media (max-width: 991px){.package-form-side{position:static}}
</style>

<div class="row g-4">
    <div class="col-xl-8">
        <div class="card package-admin-section">
            <div class="card-body">
                <div class="package-admin-title">Basic Details</div>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Destination</label>
                        <select name="destination_id" class="form-select" required>
                            <option value="">Select Destination</option>
                            @foreach($destinations as $destination)
                                <option value="{{ $destination->id }}" data-slug="{{ $destination->slug }}" @selected(old('destination_id', $package->destination_id) == $destination->id)>
                                    {{ $destination->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Package Title</label>
                        <input class="form-control" id="package_title" name="title" value="{{ old('title', $package->title) }}" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Slug</label>
                        <input class="form-control" id="package_slug" name="slug" value="{{ old('slug', $package->slug) }}" placeholder="splendid-shimla">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Duration Badge</label>
                        <input class="form-control" id="duration_text" name="duration_text" value="{{ old('duration_text', $package->duration_text) }}" placeholder="7D/6N">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Total Days</label>
                        <input type="number" min="1" class="form-control" id="total_days" name="total_days" value="{{ old('total_days', $package->total_days ?? 1) }}">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Duration Days</label>
                        <input type="number" min="0" class="form-control" name="duration_days" value="{{ old('duration_days', $package->duration_days) }}">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Duration Nights</label>
                        <input type="number" min="0" class="form-control" name="duration_nights" value="{{ old('duration_nights', $package->duration_nights) }}">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Badge Text</label>
                        <input class="form-control" name="badge_text" value="{{ old('badge_text', $package->badge_text) }}" placeholder="Hot Deal">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Featured</label>
                        <select class="form-select" name="featured">
                            <option value="0" @selected((string)old('featured', $package->featured ?? 0)==='0')>No</option>
                            <option value="1" @selected((string)old('featured', $package->featured ?? 0)==='1')>Yes</option>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Status</label>
                        <select class="form-select" name="is_active">
                            <option value="1" @selected((string)old('is_active', $package->is_active ?? 1)==='1')>Active</option>
                            <option value="0" @selected((string)old('is_active', $package->is_active ?? 1)==='0')>Inactive</option>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Current Price</label>
                        <input type="number" step="0.01" class="form-control" name="offer_price" value="{{ old('offer_price', $package->offer_price) }}">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Old Price</label>
                        <input type="number" step="0.01" class="form-control" name="actual_price" value="{{ old('actual_price', $package->actual_price) }}">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Save Amount</label>
                        <input type="number" step="0.01" class="form-control" name="save_amount" value="{{ old('save_amount', $package->save_amount) }}">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Rating</label>
                        <input type="number" step="0.1" min="0" max="5" class="form-control" name="rating" value="{{ old('rating', $package->rating) }}">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Review Count</label>
                        <input type="number" min="0" class="form-control" name="review_count" value="{{ old('review_count', $package->review_count) }}">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Sort Order</label>
                        <input type="number" min="0" class="form-control" name="sort_order" value="{{ old('sort_order', $package->sort_order ?? 0) }}">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Package Category</label>
                        <input class="form-control" name="package_category" value="{{ old('package_category', $package->package_category) }}" placeholder="Family / Honeymoon / Adventure">
                    </div>

                    <div class="col-12">
                        <label class="form-label">Short Description</label>
                        <textarea class="form-control js-rich-editor" name="short_description" rows="4">{{ old('short_description', $package->short_description) }}</textarea>
                    </div>

                    <div class="col-12">
                        <label class="form-label">Detailed Description</label>
                        <textarea class="form-control js-rich-editor" name="description" rows="5">{{ old('description', $package->description) }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        <div class="card package-admin-section">
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body">
                    <h5 class="mb-2">Hero Media & Premium Summary</h5>
                    <div class="alert alert-info rounded-4 mb-0">
                        Hero images / videos, collage media, destination / stay / activity / sightseeing media ab
                        <strong>Gallery tab</strong> se manage hoga.
                    </div>
                </div>
            </div>
        </div>
<!-- 
        <div class="card package-admin-section">
            <div class="card-body">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <div>
                        <div class="package-admin-title mb-0">Day Wise Planner</div>
                        <div class="text-muted small">Itinerary, summary, activities, flights, stay, transfers. Total days can auto-build day cards.</div>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-outline-primary" id="generateDaysBtn"><i class="bi bi-magic me-1"></i> Generate / Refresh Days</button>
                        <button type="button" class="btn btn-outline-dark" id="addDayBtn"><i class="bi bi-plus-lg me-1"></i> Add Extra Day</button>
                    </div>
                </div>

                <div id="daysWrapper"></div>
            </div>
        </div> -->

        <div class="card package-admin-section">
            <div class="card-body">
                <div class="package-admin-title">SEO</div>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Meta Title</label>
                        <input class="form-control" name="meta_title" value="{{ old('meta_title', $package->meta_title) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Canonical URL</label>
                        <input class="form-control" name="canonical_url" value="{{ old('canonical_url', $package->canonical_url) }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Meta Description</label>
                        <textarea class="form-control" rows="3" name="meta_description">{{ old('meta_description', $package->meta_description) }}</textarea>
                    </div>
                    <div class="col-md-8">
                        <label class="form-label">Meta Keywords</label>
                        <textarea class="form-control" rows="2" name="meta_keywords">{{ old('meta_keywords', $package->meta_keywords) }}</textarea>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">OG Image</label>
                        <input type="file" class="form-control" name="og_image_file" accept=".jpg,.jpeg,.png,.webp">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-4">
        <div class="card package-admin-section package-form-side">
            <div class="card-body">
                <div class="package-admin-title">Live Preview Helpers</div>
                <div class="mb-3">
                    <div class="small text-muted mb-2">Final Frontend URL</div>
                    <div class="border rounded-4 p-3 bg-light small" id="liveFrontUrl">/destinations/{destination-slug}/{package-slug}</div>
                </div>
                <div class="mb-3">
                    <div class="small text-muted mb-2">Breadcrumb Preview</div>
                    <div class="border rounded-4 p-3 bg-light small" id="breadcrumbPreview">Home / Destination / Package</div>
                </div>
                <div class="mobile-scroll-tabs">
                    <span class="package-chip"><i class="bi bi-map"></i> Itinerary</span>
                    <span class="package-chip"><i class="bi bi-list-stars"></i> Summary</span>
                    <span class="package-chip"><i class="bi bi-camera"></i> Activities</span>
                    <span class="package-chip"><i class="bi bi-airplane"></i> Flights</span>
                    <span class="package-chip"><i class="bi bi-building"></i> Stay</span>
                    <span class="package-chip"><i class="bi bi-car-front"></i> Transfers</span>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.ckeditor.com/ckeditor5/47.6.1/ckeditor5.umd.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const titleInput = document.getElementById('package_title');
    const slugInput = document.getElementById('package_slug');
    const durationInput = document.getElementById('duration_text');
    const totalDaysInput = document.getElementById('total_days');
    const daysWrapper = document.getElementById('daysWrapper');
    const generateBtn = document.getElementById('generateDaysBtn');
    const addDayBtn = document.getElementById('addDayBtn');
    const destinationSelect = document.querySelector('select[name="destination_id"]');
    const liveFrontUrl = document.getElementById('liveFrontUrl');
    const breadcrumbPreview = document.getElementById('breadcrumbPreview');
    const editors = new Map();

    let existingDailyPlans = @json($existingDailyPlans);

    const ckConfig = {
        toolbar: ['undo','redo','|','heading','|','bold','italic','link','bulletedList','numberedList','blockQuote','|','insertTable','|','outdent','indent'],
        licenseKey: window.travelCkLicenseKey || ''
    };

    function initEditors(scope = document) {
        if (!window.CKEDITOR || !window.CKEDITOR.ClassicEditor) return;
        const { ClassicEditor } = window.CKEDITOR;
        scope.querySelectorAll('.js-rich-editor').forEach((el) => {
            if (editors.has(el)) return;
            ClassicEditor.create(el, ckConfig).then(editor => {
                editors.set(el, editor);
                editor.model.document.on('change:data', () => { el.value = editor.getData(); });
            }).catch(() => {});
        });
    }

    function slugify(text) {
        return (text || '').toString().toLowerCase().trim().replace(/[^a-z0-9\s-]/g, '').replace(/\s+/g, '-').replace(/-+/g, '-');
    }

    function detectDays() {
        const value = (durationInput.value || '').toUpperCase().trim();
        let match = value.match(/(\d+)\s*D/);
        if (match && match[1]) return parseInt(match[1], 10);
        return parseInt(totalDaysInput.value || '1', 10) || 1;
    }

    function updatePreview() {
        if (!slugInput.dataset.manuallyEdited || slugInput.dataset.manuallyEdited === '0') {
            slugInput.value = slugify(titleInput.value);
        }
        const destinationSlug = destinationSelect?.selectedOptions?.[0]?.dataset?.slug || 'destination-slug';
        const destinationName = destinationSelect?.selectedOptions?.[0]?.textContent?.trim() || 'Destination';
        const packageSlug = slugInput.value || 'package-slug';
        const packageName = titleInput.value || 'Package';
        liveFrontUrl.textContent = `/destinations/${destinationSlug}/${packageSlug}`;
        breadcrumbPreview.textContent = `Home / ${destinationName} / ${packageName}`;
    }

    function escapeHtml(value) {
        const div = document.createElement('div');
        div.textContent = value || '';
        return div.innerHTML;
    }

    function cardHtml(index, plan = {}) {
        const day = plan.day || (index + 1);
        return `
        <div class="day-card mb-3" data-day-card="${index}">
            <div class="day-toolbar">
                <span class="package-chip"><i class="bi bi-calendar-event"></i> Day ${day}</span>
                <button type="button" class="btn btn-sm btn-outline-danger remove-day-btn"><i class="bi bi-trash3 me-1"></i> Remove</button>
            </div>
            <input type="hidden" name="daily_plans[${index}][day]" value="${day}">
            <div class="row g-3">
                <div class="col-md-4"><label class="form-label">Day Title</label><input class="form-control" name="daily_plans[${index}][title]" value="${escapeHtml(plan.title || 'Day ' + day)}"></div>
                <div class="col-md-4"><label class="form-label">City / Location</label><input class="form-control" name="daily_plans[${index}][city]" value="${escapeHtml(plan.city || '')}"></div>
                <div class="col-md-4"><label class="form-label">Meals</label><input class="form-control" name="daily_plans[${index}][meals]" value="${escapeHtml(plan.meals || '')}"></div>
                <div class="col-md-6"><label class="form-label">Short Summary</label><textarea class="form-control js-rich-editor" rows="3" name="daily_plans[${index}][summary]">${escapeHtml(plan.summary || '')}</textarea></div>
                <div class="col-md-6"><label class="form-label">Leisure Note</label><textarea class="form-control js-rich-editor" rows="3" name="daily_plans[${index}][leisure_note]">${escapeHtml(plan.leisure_note || '')}</textarea></div>
                <div class="col-12"><label class="form-label">Detailed Itinerary</label><textarea class="form-control js-rich-editor" rows="5" name="daily_plans[${index}][description]">${escapeHtml(plan.description || '')}</textarea></div>
                <div class="col-12"><label class="form-label">Recommended Experiences</label><textarea class="form-control js-rich-editor" rows="3" name="daily_plans[${index}][recommendations]">${escapeHtml(plan.recommendations || '')}</textarea></div>
                <div class="col-12"><label class="form-label">Day Gallery</label><input type="file" class="form-control" name="day_images[${index}][]" multiple accept=".jpg,.jpeg,.png,.webp"></div>
                <div class="col-md-6"><label class="form-label">Activities (simple notes)</label><textarea class="form-control js-rich-editor" rows="4" name="daily_plans[${index}][activities_notes]">${escapeHtml(plan.activities_notes || '')}</textarea></div>
                <div class="col-md-6"><label class="form-label">Flights (simple notes)</label><textarea class="form-control js-rich-editor" rows="4" name="daily_plans[${index}][flights_notes]">${escapeHtml(plan.flights_notes || '')}</textarea></div>
                <div class="col-md-6"><label class="form-label">Stay (simple notes)</label><textarea class="form-control js-rich-editor" rows="4" name="daily_plans[${index}][stay_notes]">${escapeHtml(plan.stay_notes || '')}</textarea></div>
                <div class="col-md-6"><label class="form-label">Transfers (simple notes)</label><textarea class="form-control js-rich-editor" rows="4" name="daily_plans[${index}][transfer_notes]">${escapeHtml(plan.transfer_notes || '')}</textarea></div>
            </div>
        </div>`;
    }

    function renderDays(forceCount = null, append = false) {
        const count = forceCount || detectDays();
        totalDaysInput.value = count;
        if (!append) {
            let html = '';
            for (let i = 0; i < count; i++) html += cardHtml(i, existingDailyPlans[i] || {});
            daysWrapper.innerHTML = html;
        } else {
            const idx = daysWrapper.querySelectorAll('[data-day-card]').length;
            daysWrapper.insertAdjacentHTML('beforeend', cardHtml(idx, { day: idx + 1 }));
        }
        initEditors(daysWrapper);
    }

    titleInput?.addEventListener('input', updatePreview);
    destinationSelect?.addEventListener('change', updatePreview);
    slugInput?.addEventListener('input', function(){ this.dataset.manuallyEdited = this.value ? '1' : '0'; updatePreview(); });
    durationInput?.addEventListener('change', () => renderDays());
    totalDaysInput?.addEventListener('change', () => renderDays(parseInt(totalDaysInput.value || '1', 10)));
    generateBtn?.addEventListener('click', () => renderDays());
    addDayBtn?.addEventListener('click', () => renderDays(null, true));
    daysWrapper.addEventListener('click', function(e){ const btn = e.target.closest('.remove-day-btn'); if(btn){ btn.closest('[data-day-card]').remove(); totalDaysInput.value = Math.max(daysWrapper.querySelectorAll('[data-day-card]').length, 1); } });

    updatePreview();
    renderDays(existingDailyPlans.length || detectDays());
    initEditors(document);
});
</script>