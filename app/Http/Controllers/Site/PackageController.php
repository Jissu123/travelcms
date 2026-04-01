<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Destination;
use App\Models\Package;
use App\Models\PackageEnquiry;
use Illuminate\Http\Request;

class PackageController extends Controller
{
    public function index(Request $request)
    {
        $items = Package::with('destination')
            ->where('is_active', 1)
            ->latest()
            ->paginate(12);

        return view('site.packages.index', compact('items'));
    }

    public function legacyShow(string $slug)
    {
        $package = Package::with('destination')
            ->where('slug', $slug)
            ->where('is_active', 1)
            ->firstOrFail();

        abort_unless($package->destination, 404);

        return redirect()->route('packages.show', [
            'destinationSlug' => $package->destination->slug,
            'packageSlug'     => $package->slug,
        ], 301);
    }

    public function show(string $destinationSlug, string $packageSlug)
    {
        $destination = Destination::where('slug', $destinationSlug)
            ->where('is_active', 1)
            ->firstOrFail();

        $package = Package::with([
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
            ])
            ->where('destination_id', $destination->id)
            ->where('slug', $packageSlug)
            ->where('is_active', 1)
            ->firstOrFail();

        return view('site.packages.show', compact('destination', 'package'));
    }

    public function gallery(string $destinationSlug, string $packageSlug)
    {
        $destination = Destination::where('slug', $destinationSlug)
            ->where('is_active', 1)
            ->firstOrFail();

        $package = Package::with([
                'destination',
                'galleryImages' => function ($q) {
                    $q->where('is_active', 1)->orderBy('sort_order')->orderBy('id');
                },
            ])
            ->where('destination_id', $destination->id)
            ->where('slug', $packageSlug)
            ->where('is_active', 1)
            ->firstOrFail();

        return view('site.packages.gallery', compact('destination', 'package'));
    }

    public function payment(string $destinationSlug, string $packageSlug, Request $request)
    {
        $destination = Destination::where('slug', $destinationSlug)
            ->where('is_active', 1)
            ->firstOrFail();

        $package = Package::with('destination')
            ->where('destination_id', $destination->id)
            ->where('slug', $packageSlug)
            ->where('is_active', 1)
            ->firstOrFail();

        $priceType = $request->get('price_type', 'offer');

        $offerPrice = (float) ($package->offer_price ?? 0);
        $actualPrice = (float) ($package->actual_price ?? 0);

        $selectedPrice = $offerPrice > 0 ? $offerPrice : $actualPrice;
        if ($priceType === 'actual' && $actualPrice > 0) {
            $selectedPrice = $actualPrice;
        }

        return view('site.packages.payment', compact(
            'destination',
            'package',
            'priceType',
            'selectedPrice',
            'offerPrice',
            'actualPrice'
        ));
    }

    public function paymentCheckout(string $destinationSlug, string $packageSlug, Request $request)
    {
        $destination = Destination::where('slug', $destinationSlug)
            ->where('is_active', 1)
            ->firstOrFail();

        $package = Package::with('destination')
            ->where('destination_id', $destination->id)
            ->where('slug', $packageSlug)
            ->where('is_active', 1)
            ->firstOrFail();

        $data = $request->validate([
            'full_name'       => ['required', 'string', 'max:120'],
            'email'           => ['required', 'email', 'max:190'],
            'country_code'    => ['required', 'string', 'max:10'],
            'phone'           => ['required', 'string', 'max:30'],
            'travel_date'     => ['required', 'date'],
            'traveller_count' => ['required', 'integer', 'min:1', 'max:50'],
            'price_type'      => ['required', 'in:offer,actual'],
            'message'         => ['nullable', 'string'],
        ]);

        $offerPrice = (float) ($package->offer_price ?? 0);
        $actualPrice = (float) ($package->actual_price ?? 0);

        $selectedPrice = $offerPrice > 0 ? $offerPrice : $actualPrice;
        if ($data['price_type'] === 'actual' && $actualPrice > 0) {
            $selectedPrice = $actualPrice;
        }

        $gatewayUrl = env('PACKAGE_PAYMENT_GATEWAY_URL');

        if (empty($gatewayUrl)) {
            return redirect()
                ->route('packages.payment', [
                    'destinationSlug' => $destinationSlug,
                    'packageSlug'     => $packageSlug,
                    'price_type'      => $data['price_type'],
                ])
                ->with('payment_error', 'Payment gateway URL abhi configure nahi hai. PACKAGE_PAYMENT_GATEWAY_URL set karo.');
        }

        $query = http_build_query([
            'package_id'       => $package->id,
            'package_title'    => $package->title,
            'destination'      => $destination->name,
            'price_type'       => $data['price_type'],
            'amount'           => $selectedPrice,
            'full_name'        => $data['full_name'],
            'email'            => $data['email'],
            'country_code'     => $data['country_code'],
            'phone'            => $data['phone'],
            'travel_date'      => $data['travel_date'],
            'traveller_count'  => $data['traveller_count'],
            'message'          => $data['message'] ?? '',
        ]);

        return redirect()->away($gatewayUrl . '?' . $query);
    }

    public function storeEnquiry(Request $request, string $destinationSlug, string $packageSlug)
    {
        $destination = Destination::where('slug', $destinationSlug)
            ->where('is_active', 1)
            ->firstOrFail();

        $package = Package::where('destination_id', $destination->id)
            ->where('slug', $packageSlug)
            ->where('is_active', 1)
            ->firstOrFail();

        $data = $request->validate([
            'full_name'       => ['required', 'string', 'max:120'],
            'email'           => ['required', 'email', 'max:190'],
            'country_code'    => ['required', 'string', 'max:10'],
            'phone'           => ['required', 'string', 'max:30'],
            'travel_date'     => ['required', 'date'],
            'traveller_count' => ['required', 'integer', 'min:1', 'max:50'],
            'message'         => ['nullable', 'string'],
        ]);

        PackageEnquiry::create([
            'package_id'      => $package->id,
            'destination_id'  => $destination->id,
            'full_name'       => $data['full_name'],
            'email'           => $data['email'],
            'country_code'    => $data['country_code'],
            'phone'           => $data['phone'],
            'travel_date'     => $data['travel_date'],
            'traveller_count' => $data['traveller_count'],
            'message'         => $data['message'] ?? null,
            'status'          => 'new',
        ]);

        return redirect()->route('packages.show', [
            'destinationSlug' => $destinationSlug,
            'packageSlug'     => $packageSlug,
        ])->with('package_enquiry_success', 'Thank you! Your enquiry has been submitted successfully.');
    }
}