<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Package;
use App\Models\PackageGalleryImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminPackageGalleryImageController extends Controller
{
    public function index(Package $package)
    {
        $items = $package->galleryImages()->get();

        return view('admin.package_gallery_images.index', compact('package', 'items'));
    }

    public function create(Package $package)
    {
        $item = new PackageGalleryImage([
            'category' => 'destination',
            'is_active' => true,
            'sort_order' => 0,
        ]);

        return view('admin.package_gallery_images.create', compact('package', 'item'));
    }

    public function store(Request $request, Package $package)
    {
        $data = $request->validate([
            'category'   => ['required', 'string', 'max:50'],
            'city_name'  => ['nullable', 'string', 'max:255'],
            'title'      => ['nullable', 'string', 'max:255'],
            'caption'    => ['nullable', 'string'],
            'image_file' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'is_cover'   => ['required', 'boolean'],
            'is_active'  => ['required', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $path = $request->file('image_file')->store('packages/gallery', 'public');

        PackageGalleryImage::create([
            'package_id' => $package->id,
            'category'   => $data['category'],
            'city_name'  => $data['city_name'] ?? null,
            'title'      => $data['title'] ?? null,
            'caption'    => $data['caption'] ?? null,
            'image_path' => $path,
            'is_cover'   => $data['is_cover'],
            'is_active'  => $data['is_active'],
            'sort_order' => $data['sort_order'] ?? 0,
        ]);

        return redirect()
            ->route('admin.packages.gallery.index', $package->id)
            ->with('success', 'Gallery image added successfully.');
    }

    public function edit(Package $package, PackageGalleryImage $image)
    {
        abort_unless($image->package_id === $package->id, 404);

        return view('admin.package_gallery_images.edit', compact('package', 'image'));
    }

    public function update(Request $request, Package $package, PackageGalleryImage $image)
    {
        abort_unless($image->package_id === $package->id, 404);

        $data = $request->validate([
            'category'   => ['required', 'string', 'max:50'],
            'city_name'  => ['nullable', 'string', 'max:255'],
            'title'      => ['nullable', 'string', 'max:255'],
            'caption'    => ['nullable', 'string'],
            'image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'is_cover'   => ['required', 'boolean'],
            'is_active'  => ['required', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        if ($request->hasFile('image_file')) {
            if ($image->image_path && Storage::disk('public')->exists($image->image_path)) {
                Storage::disk('public')->delete($image->image_path);
            }

            $image->image_path = $request->file('image_file')->store('packages/gallery', 'public');
        }

        $image->category   = $data['category'];
        $image->city_name  = $data['city_name'] ?? null;
        $image->title      = $data['title'] ?? null;
        $image->caption    = $data['caption'] ?? null;
        $image->is_cover   = $data['is_cover'];
        $image->is_active  = $data['is_active'];
        $image->sort_order = $data['sort_order'] ?? 0;
        $image->save();

        return redirect()
            ->route('admin.packages.gallery.index', $package->id)
            ->with('success', 'Gallery image updated successfully.');
    }

    public function destroy(Package $package, PackageGalleryImage $image)
    {
        abort_unless($image->package_id === $package->id, 404);

        if ($image->image_path && Storage::disk('public')->exists($image->image_path)) {
            Storage::disk('public')->delete($image->image_path);
        }

        $image->delete();

        return redirect()
            ->route('admin.packages.gallery.index', $package->id)
            ->with('success', 'Gallery image deleted successfully.');
    }
}