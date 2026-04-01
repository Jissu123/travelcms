<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Destination;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminDestinationController extends Controller
{
    public function index()
    {
        $items = Destination::orderByDesc('id')->paginate(20);
        return view('admin.destinations.index', compact('items'));
    }

    public function create()
    {
        $item = new Destination();
        return view('admin.destinations.create', compact('item'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'            => ['required', 'string', 'max:180'],
            'slug'            => ['nullable', 'string', 'max:220', 'unique:destinations,slug'],
            'category'        => ['required', 'in:domestic,international'],
            'starting_price'  => ['nullable', 'numeric', 'min:0'],
            'short_desc'      => ['nullable', 'string'],
            'long_desc'       => ['nullable', 'string'],
            'image'           => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'banner_images'   => ['nullable', 'array'],
            'banner_images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $data['slug'] = !empty($data['slug']) ? Str::slug($data['slug']) : Str::slug($data['name']);
        $data['is_active'] = $request->has('is_active') ? 1 : 0;

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('destinations', 'public');
        }

        $bannerPaths = [];
        if ($request->hasFile('banner_images')) {
            foreach ($request->file('banner_images') as $file) {
                $bannerPaths[] = $file->store('destinations/banners', 'public');
            }
        }

        $data['banner_images'] = !empty($bannerPaths) ? array_values($bannerPaths) : null;

        Destination::create($data);

        return redirect()->route('admin.destinations.index')->with('success', 'Destination created successfully.');
    }

    public function edit($id)
    {
        $item = Destination::findOrFail($id);
        return view('admin.destinations.edit', compact('item'));
    }

    public function update(Request $request, $id)
    {
        $item = Destination::findOrFail($id);

        $data = $request->validate([
            'name'                   => ['required', 'string', 'max:180'],
            'slug'                   => ['nullable', 'string', 'max:220', 'unique:destinations,slug,' . $item->id],
            'category'               => ['required', 'in:domestic,international'],
            'starting_price'         => ['nullable', 'numeric', 'min:0'],
            'short_desc'             => ['nullable', 'string'],
            'long_desc'              => ['nullable', 'string'],
            'image'                  => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'banner_images'          => ['nullable', 'array'],
            'banner_images.*'        => ['image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'remove_banner_images'   => ['nullable', 'array'],
            'remove_banner_images.*' => ['string'],
        ]);

        $data['slug'] = !empty($data['slug']) ? Str::slug($data['slug']) : Str::slug($data['name']);
        $data['is_active'] = $request->has('is_active') ? 1 : 0;

        if ($request->hasFile('image')) {
            if (!empty($item->image_path) && Storage::disk('public')->exists($item->image_path)) {
                Storage::disk('public')->delete($item->image_path);
            }
            $data['image_path'] = $request->file('image')->store('destinations', 'public');
        }

        $existingBanners = is_array($item->banner_images) ? $item->banner_images : [];

        $removeList = $request->input('remove_banner_images', []);
        if (!empty($removeList)) {
            foreach ($removeList as $removePath) {
                if (in_array($removePath, $existingBanners, true) && Storage::disk('public')->exists($removePath)) {
                    Storage::disk('public')->delete($removePath);
                }
            }

            $existingBanners = array_values(array_filter($existingBanners, function ($path) use ($removeList) {
                return !in_array($path, $removeList, true);
            }));
        }

        if ($request->hasFile('banner_images')) {
            foreach ($request->file('banner_images') as $file) {
                $existingBanners[] = $file->store('destinations/banners', 'public');
            }
        }

        $data['banner_images'] = !empty($existingBanners) ? array_values($existingBanners) : null;

        unset($data['remove_banner_images']);

        $item->update($data);

        return redirect()->route('admin.destinations.index')->with('success', 'Destination updated successfully.');
    }

    public function destroy($id)
    {
        $item = Destination::findOrFail($id);

        if (!empty($item->image_path) && Storage::disk('public')->exists($item->image_path)) {
            Storage::disk('public')->delete($item->image_path);
        }

        if (!empty($item->banner_images)) {
            $banners = json_decode($item->banner_images, true);
            if (is_array($banners)) {
                foreach ($banners as $banner) {
                    if (!empty($banner) && Storage::disk('public')->exists($banner)) {
                        Storage::disk('public')->delete($banner);
                    }
                }
            }
        }

        $item->delete();

        return redirect()->route('admin.destinations.index')->with('success', 'Destination deleted successfully.');
    }
}