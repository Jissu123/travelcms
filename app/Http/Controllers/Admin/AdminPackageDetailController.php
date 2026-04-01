<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Package;
use App\Models\PackageDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminPackageDetailController extends Controller
{
    public function edit(Package $package)
    {
        $detail = $package->detail ?: new PackageDetail([
            'package_id' => $package->id,
            'sidebar_button_text' => 'Send Enquiry',
        ]);

        return view('admin.package-details.edit', compact('package', 'detail'));
    }

    public function update(Request $request, Package $package)
    {
        $detail = $package->detail ?: new PackageDetail();
        $detail->package_id = $package->id;

        $request->validate([
            'page_title' => ['nullable', 'string', 'max:255'],
            'duration_badge' => ['nullable', 'string', 'max:50'],
            'sidebar_price' => ['nullable', 'numeric'],
            'sidebar_old_price' => ['nullable', 'numeric'],
            'sidebar_rating' => ['nullable', 'numeric'],
            'sidebar_reviews' => ['nullable', 'integer'],
            'sidebar_button_text' => ['nullable', 'string', 'max:255'],
            'sidebar_phone' => ['nullable', 'string', 'max:50'],
            'hero_gallery_files.*' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,mp4,mov,webm'],
            'promo_image_left_file' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp'],
            'promo_image_right_file' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp'],
        ]);

        $detail->is_active = $request->boolean('is_active');
        $detail->page_title = $request->page_title;
        $detail->duration_badge = $request->duration_badge;

        $detail->city_days = $this->parseCityDays($request->city_days_text);
        $detail->feature_icons = $this->parseIcons($request->feature_icons_text);

        $detail->sidebar_price = $request->sidebar_price;
        $detail->sidebar_old_price = $request->sidebar_old_price;
        $detail->sidebar_rating = $request->sidebar_rating;
        $detail->sidebar_reviews = $request->sidebar_reviews;
        $detail->sidebar_button_text = $request->sidebar_button_text;
        $detail->sidebar_phone = $request->sidebar_phone;

        $detail->route_cards = $this->parseLines($request->route_cards_text);
        $detail->stay_categories = $this->parseLines($request->stay_categories_text);
        $detail->trip_highlights = $this->parseLines($request->trip_highlights_text);

        $detail->tab_itinerary_html = $request->tab_itinerary_html;
        $detail->tab_summary_html = $request->tab_summary_html;
        $detail->tab_activities_html = $request->tab_activities_html;
        $detail->tab_flights_html = $request->tab_flights_html;
        $detail->tab_stay_html = $request->tab_stay_html;
        $detail->tab_transfers_html = $request->tab_transfers_html;

        $detail->inclusions = $this->parseLines($request->inclusions_text);
        $detail->exclusions = $this->parseLines($request->exclusions_text);
        $detail->know_before_you_go = $this->parseLines($request->know_before_you_go_text);

        $detail->more_links = $this->parseLinks($request->more_links_text);

        $detail->confirmation_policy = $request->confirmation_policy;
        $detail->refund_policy = $request->refund_policy;
        $detail->cancellation_policy = $request->cancellation_policy;

        $detail->promo_title = $request->promo_title;
        $detail->promo_subtitle = $request->promo_subtitle;
        $detail->promo_button_text = $request->promo_button_text;
        $detail->promo_button_link = $request->promo_button_link;

        $existingGallery = $request->existing_hero_gallery ?? [];
        $removeGallery = $request->remove_hero_gallery ?? [];

        $gallery = array_values(array_filter($existingGallery));

        foreach ($removeGallery as $path) {
            Storage::disk('public')->delete($path);
            $gallery = array_values(array_filter($gallery, fn ($g) => $g !== $path));
        }

        if ($request->hasFile('hero_gallery_files')) {
            foreach ($request->file('hero_gallery_files') as $file) {
                if ($file) {
                    $gallery[] = $file->store('package-details/hero', 'public');
                }
            }
        }

        $detail->hero_gallery = $gallery;

        if ($request->hasFile('promo_image_left_file')) {
            if ($detail->promo_image_left) {
                Storage::disk('public')->delete($detail->promo_image_left);
            }
            $detail->promo_image_left = $request->file('promo_image_left_file')->store('package-details/promo', 'public');
        }

        if ($request->hasFile('promo_image_right_file')) {
            if ($detail->promo_image_right) {
                Storage::disk('public')->delete($detail->promo_image_right);
            }
            $detail->promo_image_right = $request->file('promo_image_right_file')->store('package-details/promo', 'public');
        }

        $detail->save();

        return redirect()
            ->route('admin.packages.details.edit', $package->id)
            ->with('success', 'Package Details updated successfully.');
    }

    protected function parseLines(?string $text): array
    {
        return collect(preg_split('/\r\n|\r|\n/', (string) $text))
            ->map(fn ($line) => trim($line))
            ->filter()
            ->values()
            ->toArray();
    }

    protected function parseCityDays(?string $text): array
    {
        return collect(preg_split('/\r\n|\r|\n/', (string) $text))
            ->map(function ($line) {
                $line = trim($line);
                if ($line === '') return null;

                $parts = array_map('trim', explode('|', $line));
                return [
                    'days' => $parts[0] ?? '',
                    'city' => $parts[1] ?? '',
                ];
            })
            ->filter()
            ->values()
            ->toArray();
    }

    protected function parseIcons(?string $text): array
    {
        return collect(preg_split('/\r\n|\r|\n/', (string) $text))
            ->map(function ($line) {
                $line = trim($line);
                if ($line === '') return null;

                $parts = array_map('trim', explode('|', $line));
                return [
                    'icon' => $parts[0] ?? 'bi bi-check2-circle',
                    'label' => $parts[1] ?? '',
                ];
            })
            ->filter()
            ->values()
            ->toArray();
    }

    protected function parseLinks(?string $text): array
    {
        return collect(preg_split('/\r\n|\r|\n/', (string) $text))
            ->map(function ($line) {
                $line = trim($line);
                if ($line === '') return null;

                $parts = array_map('trim', explode('|', $line));
                return [
                    'label' => $parts[0] ?? '',
                    'url' => $parts[1] ?? '#',
                ];
            })
            ->filter()
            ->values()
            ->toArray();
    }
}