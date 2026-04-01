<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h4 class="mb-1">Day Builder</h4>
        <div class="text-muted small">Inline day and section management</div>
    </div>

    <button type="button"
            class="btn btn-primary js-open-workspace-modal"
            data-url="{{ route('admin.packages.workspace.days.create', $package->id) }}">
        <i class="bi bi-plus-lg me-1"></i> Add Day
    </button>
</div>

<div class="row g-3">
    @forelse($package->days as $day)
        <div class="col-12">
            <div class="pkg-mini-day">
                <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-3">
                    <div>
                        <span class="pkg-badge-soft mb-2">
                            <i class="bi bi-calendar-event"></i> Day {{ $day->day_no }}
                        </span>
                        <div class="fw-bold">{{ $day->day_title ?: ('Day '.$day->day_no) }}</div>
                        <div class="small text-muted">{{ $day->city_name ?: '-' }}</div>
                    </div>

                    <div class="d-flex gap-2 flex-wrap">
                        <button type="button"
                                class="btn btn-sm btn-outline-primary js-open-workspace-modal"
                                data-url="{{ route('admin.packages.workspace.days.edit', [$package->id, $day->id]) }}">
                            Edit Day
                        </button>

                        <button type="button"
                                class="btn btn-sm btn-outline-info js-open-workspace-modal"
                                data-url="{{ route('admin.packages.workspace.sections.create', [$package->id, $day->id]) }}">
                            Add Section
                        </button>

                        <button type="button"
                                class="btn btn-sm btn-outline-danger js-workspace-delete"
                                data-url="{{ route('admin.packages.workspace.days.destroy', [$package->id, $day->id]) }}"
                                data-refresh-url="{{ route('admin.packages.workspace.days.list', $package->id) }}"
                                data-confirm="Delete this day?">
                            Delete
                        </button>
                    </div>
                </div>

                @if($day->sections->count())
                    <div class="row g-2">
                        @foreach($day->sections as $section)
                            <div class="col-md-6 col-xl-4">
                                <div class="border rounded-4 p-3 h-100">
                                    <div class="d-flex justify-content-between align-items-start gap-2">
                                        <div>
                                            <div class="fw-semibold text-capitalize">
                                                {{ str_replace('_', ' ', $section->section_type) }}
                                            </div>
                                            <div class="small text-muted">
                                                {{ $section->title ?: 'No title' }}
                                            </div>
                                            <div class="small text-muted">Sort {{ $section->sort_order }}</div>
                                        </div>

                                        <div class="d-flex flex-column gap-1">
                                            <button type="button"
                                                    class="btn btn-sm btn-light border js-open-workspace-modal"
                                                    data-url="{{ route('admin.packages.workspace.sections.edit', [$package->id, $day->id, $section->id]) }}">
                                                Edit
                                            </button>

                                            <button type="button"
                                                    class="btn btn-sm btn-outline-danger js-workspace-delete"
                                                    data-url="{{ route('admin.packages.workspace.sections.destroy', [$package->id, $day->id, $section->id]) }}"
                                                    data-refresh-url="{{ route('admin.packages.workspace.days.list', $package->id) }}"
                                                    data-confirm="Delete this section?">
                                                Delete
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="alert alert-light border rounded-4 mb-0">No sections added for this day yet.</div>
                @endif
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="alert alert-warning rounded-4 mb-0">No days added yet.</div>
        </div>
    @endforelse
</div>