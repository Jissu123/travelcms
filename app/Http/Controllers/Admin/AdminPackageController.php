<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Destination;
use App\Models\Package;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AdminPackageController extends Controller
{
    public function index(Request $request)
    {
        $items = Package::with('destination')
            ->when($request->filled('q'), function ($query) use ($request) {
                $q = trim($request->q);

                $query->where(function ($inner) use ($q) {
                    $inner->where('title', 'like', "%{$q}%")
                        ->orWhere('slug', 'like', "%{$q}%")
                        ->orWhereHas('destination', function ($d) use ($q) {
                            $d->where('name', 'like', "%{$q}%");
                        });
                });
            })
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        return view('admin.packages.index', compact('items'));
    }

    public function create()
    {
        $item = new Package([
            'is_active' => 1,
            'featured' => 0,
            'sort_order' => 0,
            'total_days' => 1,
            'daily_plans' => [],
            'hero_gallery' => [],
            'city_day_breakup' => [],
            'feature_icons' => [],
        ]);

        $destinations = Destination::orderBy('name')->get();

        return view('admin.packages.create', compact('item', 'destinations'));
    }

    public function store(Request $request)
    {
        $data = $this->validateRequest($request);
        $payload = $this->preparePayload($request, $data);

        Package::create($payload);

        return redirect()
            ->route('admin.packages.index')
            ->with('success', 'Package created successfully.');
    }

    public function edit(Package $package)
    {
        $item = $package->load([
            'destination',
            'galleryImages' => function ($q) {
                $q->where('is_active', 1)->orderBy('sort_order')->orderBy('id');
            },
            'days' => function ($q) {
                $q->where('is_active', 1)->orderBy('day_no')->orderBy('sort_order')->orderBy('id');
            },
            'days.sections' => function ($q) {
                $q->where('is_active', 1)->orderBy('sort_order')->orderBy('id');
            },
        ]);

        if (empty($item->duration_days) && !empty($item->total_days)) {
            $item->duration_days = (int) $item->total_days;
        }

        if ($item->duration_nights === null && !empty($item->total_days)) {
            $item->duration_nights = max(((int) $item->total_days) - 1, 0);
        }

        $destinations = Destination::orderBy('name')->get();

        $galleryCounts = [
            'all' => $item->galleryImages->count(),
            'destination' => $item->galleryImages->where('category', 'destination')->count(),
            'stay' => $item->galleryImages->where('category', 'stay')->count(),
            'activity' => $item->galleryImages->where('category', 'activity')->count(),
            'sightseeing' => $item->galleryImages->where('category', 'sightseeing')->count(),
            'other' => $item->galleryImages->where('category', 'other')->count(),
        ];

        $dayCount = $item->days->count();
        $sectionCount = $item->days->sum(fn ($day) => $day->sections->count());

        $gatewayUrl = env('PACKAGE_PAYMENT_GATEWAY_URL');

        return view('admin.packages.edit', compact(
            'item',
            'destinations',
            'galleryCounts',
            'dayCount',
            'sectionCount',
            'gatewayUrl'
        ));
    }

    public function update(Request $request, Package $package)
    {
        $data = $this->validateRequest($request, $package->id);
        $payload = $this->preparePayload($request, $data, $package);

        $package->update($payload);

        return redirect()
            ->route('admin.packages.index')
            ->with('success', 'Package updated successfully.');
    }

    public function destroy(Package $package)
    {
        if (!empty($package->image_path) && Storage::disk('public')->exists($package->image_path)) {
            Storage::disk('public')->delete($package->image_path);
        }

        if (!empty($package->hero_gallery) && is_array($package->hero_gallery)) {
            foreach ($package->hero_gallery as $img) {
                if ($img && Storage::disk('public')->exists($img)) {
                    Storage::disk('public')->delete($img);
                }
            }
        }

        $package->delete();

        return redirect()
            ->route('admin.packages.index')
            ->with('success', 'Package deleted successfully.');
    }

    protected function validateRequest(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'destination_id' => ['required', 'exists:destinations,id'],
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', Rule::unique('packages', 'slug')->ignore($ignoreId)],
            'package_category' => ['nullable', 'string', 'max:120'],
            'badge_text' => ['nullable', 'string', 'max:120'],
            'duration_text' => ['nullable', 'string', 'max:50'],
            'duration_days' => ['nullable', 'integer', 'min:0', 'max:365'],
            'duration_nights' => ['nullable', 'integer', 'min:0', 'max:365'],
            'total_days' => ['required', 'integer', 'min:1', 'max:365'],
            'actual_price' => ['nullable', 'numeric', 'min:0'],
            'offer_price' => ['nullable', 'numeric', 'min:0'],
            'save_amount' => ['nullable', 'numeric', 'min:0'],
            'rating' => ['nullable', 'numeric', 'min:0', 'max:5'],
            'review_count' => ['nullable', 'integer', 'min:0'],
            'short_description' => ['nullable', 'string'],
            'description' => ['nullable', 'string'],
            'highlights_text' => ['nullable', 'string'],
            'inclusions' => ['nullable', 'string'],
            'exclusions' => ['nullable', 'string'],
            'featured' => ['required', 'boolean'],
            'is_active' => ['required', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'city_day_breakup_text' => ['nullable', 'string'],
            'feature_icons_text' => ['nullable', 'string'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string'],
            'meta_keywords' => ['nullable', 'string'],
            'canonical_url' => ['nullable', 'string', 'max:500'],
            'image_path' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'hero_gallery_files.*' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],

            'daily_plans' => ['nullable', 'array'],
            'daily_plans.*.day' => ['nullable', 'integer', 'min:1'],
            'daily_plans.*.title' => ['nullable', 'string'],
            'daily_plans.*.city' => ['nullable', 'string'],
            'daily_plans.*.meals' => ['nullable', 'string'],
            'daily_plans.*.summary' => ['nullable', 'string'],
            'daily_plans.*.leisure_note' => ['nullable', 'string'],
            'daily_plans.*.description' => ['nullable', 'string'],
            'daily_plans.*.recommendations' => ['nullable', 'string'],
            'daily_plans.*.activities_notes' => ['nullable', 'string'],
            'daily_plans.*.flights_notes' => ['nullable', 'string'],
            'daily_plans.*.stay_notes' => ['nullable', 'string'],
            'daily_plans.*.transfer_notes' => ['nullable', 'string'],
        ]);
    }

    protected function preparePayload(Request $request, array $data, ?Package $package = null): array
    {
        $payload = $data;

        $payload['slug'] = $request->filled('slug')
            ? Str::slug($request->slug)
            : Str::slug($request->title);

        $payload['city_day_breakup'] = collect(preg_split('/\r\n|\r|\n/', (string) $request->city_day_breakup_text))
            ->map(function ($line) {
                $line = trim($line);
                if ($line === '') {
                    return null;
                }

                [$days, $city] = array_pad(explode('|', $line, 2), 2, '');

                return [
                    'days' => trim($days),
                    'city' => trim($city),
                ];
            })
            ->filter()
            ->values()
            ->all();

        $payload['feature_icons'] = collect(preg_split('/\r\n|\r|\n/', (string) $request->feature_icons_text))
            ->map(function ($line) {
                $line = trim($line);
                if ($line === '') {
                    return null;
                }

                [$icon, $label] = array_pad(explode('|', $line, 2), 2, '');

                return [
                    'icon' => trim($icon),
                    'label' => trim($label),
                ];
            })
            ->filter()
            ->values()
            ->all();

        $payload['highlights'] = collect(preg_split('/\r\n|\r|\n/', (string) $request->highlights_text))
            ->map(fn ($line) => trim($line))
            ->filter()
            ->values()
            ->all();

        $payload['inclusions'] = collect(preg_split('/\r\n|\r|\n/', (string) $request->inclusions))
            ->map(fn ($line) => trim($line))
            ->filter()
            ->values()
            ->all();

        $payload['exclusions'] = collect(preg_split('/\r\n|\r|\n/', (string) $request->exclusions))
            ->map(fn ($line) => trim($line))
            ->filter()
            ->values()
            ->all();

        $payload['daily_plans'] = collect($request->input('daily_plans', []))
            ->map(function ($row, $index) {
                return [
                    'day' => (int) ($row['day'] ?? ($index + 1)),
                    'title' => trim((string) ($row['title'] ?? '')),
                    'city' => trim((string) ($row['city'] ?? '')),
                    'meals' => trim((string) ($row['meals'] ?? '')),
                    'summary' => trim((string) ($row['summary'] ?? '')),
                    'leisure_note' => trim((string) ($row['leisure_note'] ?? '')),
                    'description' => trim((string) ($row['description'] ?? '')),
                    'recommendations' => trim((string) ($row['recommendations'] ?? '')),
                    'activities_notes' => trim((string) ($row['activities_notes'] ?? '')),
                    'flights_notes' => trim((string) ($row['flights_notes'] ?? '')),
                    'stay_notes' => trim((string) ($row['stay_notes'] ?? '')),
                    'transfer_notes' => trim((string) ($row['transfer_notes'] ?? '')),
                ];
            })
            ->values()
            ->all();

        if ($request->hasFile('image_path')) {
            if ($package && !empty($package->image_path) && Storage::disk('public')->exists($package->image_path)) {
                Storage::disk('public')->delete($package->image_path);
            }

            $payload['image_path'] = $request->file('image_path')->store('packages/main', 'public');
        } elseif ($package) {
            $payload['image_path'] = $package->image_path;
        }

        $existingHeroGallery = $request->input('existing_hero_gallery', []);
        $removeHeroGallery = $request->input('remove_hero_gallery', []);

        $heroGallery = collect($existingHeroGallery)
            ->reject(fn ($img) => in_array($img, $removeHeroGallery))
            ->values()
            ->all();

        if (!empty($removeHeroGallery)) {
            foreach ($removeHeroGallery as $img) {
                if ($img && Storage::disk('public')->exists($img)) {
                    Storage::disk('public')->delete($img);
                }
            }
        }

        if ($request->hasFile('hero_gallery_files')) {
            foreach ($request->file('hero_gallery_files') as $file) {
                if ($file) {
                    $heroGallery[] = $file->store('packages/gallery', 'public');
                }
            }
        }

        $payload['hero_gallery'] = $heroGallery;

        return $payload;
    }
    public function workspaceGalleryList($id)
    {
        $package = Package::with('galleryImages')->findOrFail($id);

        $html = view('admin.packages.partials.workspace-gallery-list', compact('package'))->render();

        return response()->json([
            'success' => true,
            'html' => $html
        ]);
    }

    public function workspaceDaysList($id)
    {
        $package = Package::with(['days.sections'])->findOrFail($id);

        $html = view('admin.packages.partials.workspace-days-list', compact('package'))->render();

        return response()->json([
            'success' => true,
            'html' => $html
        ]);
    }
}