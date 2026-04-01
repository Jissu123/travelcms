<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Package;
use App\Models\PackageDay;
use App\Models\PackageDaySection;
use App\Models\PackageGalleryImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminPackageWorkspaceController extends Controller
{
    protected function jsonOk(string $message, string $html = '')
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'html'    => $html,
        ]);
    }

    protected function jsonError(string $message, array $errors = [], int $code = 422)
    {
        return response()->json([
            'success' => false,
            'message' => $message,
            'errors'  => $errors,
        ], $code);
    }

    protected function renderGalleryList(Package $package): string
    {
        $package->load([
            'galleryImages' => function ($q) {
                $q->orderBy('sort_order')->orderBy('id');
            }
        ]);

        return view('admin.packages.partials.workspace-gallery-list', compact('package'))->render();
    }

    protected function renderDaysList(Package $package): string
    {
        $package->load([
            'days' => function ($q) {
                $q->orderBy('day_no')->orderBy('sort_order')->orderBy('id');
            },
            'days.sections' => function ($q) {
                $q->orderBy('sort_order')->orderBy('id');
            }
        ]);

        return view('admin.packages.partials.workspace-days-list', compact('package'))->render();
    }

    public function galleryList(Package $package)
    {
        return response($this->renderGalleryList($package));
    }

    public function galleryCreateForm(Package $package)
    {
        $image = new PackageGalleryImage([
            'category'   => 'hero',
            'media_type' => 'image',
            'is_cover'   => false,
            'is_active'  => true,
            'sort_order' => 0,
        ]);

        return response()->json([
            'title' => 'Add Gallery Media',
            'html'  => view('admin.packages.partials.workspace-gallery-form', compact('package', 'image'))->render(),
        ]);
    }

    public function galleryEditForm(Package $package, PackageGalleryImage $image)
    {
        abort_unless($image->package_id === $package->id, 404);

        return response()->json([
            'title' => 'Edit Gallery Media',
            'html'  => view('admin.packages.partials.workspace-gallery-form', compact('package', 'image'))->render(),
        ]);
    }

    public function galleryStore(Request $request, Package $package)
    {
        $data = $request->validate([
            'category'    => ['required', 'string', 'max:50'],
            'city_name'   => ['nullable', 'string', 'max:255'],
            'title'       => ['nullable', 'string', 'max:255'],
            'media_type'  => ['required', 'in:image,video'],
            'caption'     => ['nullable', 'string'],
            'media_file'  => ['required', 'file', 'mimes:jpg,jpeg,png,webp,mp4,mov,webm', 'max:51200'],
            'poster_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'is_cover'    => ['required', 'boolean'],
            'is_active'   => ['required', 'boolean'],
            'sort_order'  => ['nullable', 'integer', 'min:0'],
        ]);

        $mediaPath = $request->file('media_file')->store('packages/gallery', 'public');
        $posterPath = null;

        if ($request->hasFile('poster_file')) {
            $posterPath = $request->file('poster_file')->store('packages/gallery/posters', 'public');
        }

        PackageGalleryImage::create([
            'package_id'  => $package->id,
            'category'    => $data['category'],
            'city_name'   => $data['city_name'] ?? null,
            'title'       => $data['title'] ?? null,
            'media_type'  => $data['media_type'],
            'image_path'  => $mediaPath,
            'poster_path' => $posterPath,
            'caption'     => $data['caption'] ?? null,
            'is_cover'    => (bool) $data['is_cover'],
            'is_active'   => (bool) $data['is_active'],
            'sort_order'  => $data['sort_order'] ?? 0,
        ]);

        return $this->jsonOk('Gallery media saved successfully.', $this->renderGalleryList($package));
    }

    public function galleryUpdate(Request $request, Package $package, PackageGalleryImage $image)
    {
        abort_unless($image->package_id === $package->id, 404);

        $data = $request->validate([
            'category'    => ['required', 'string', 'max:50'],
            'city_name'   => ['nullable', 'string', 'max:255'],
            'title'       => ['nullable', 'string', 'max:255'],
            'media_type'  => ['required', 'in:image,video'],
            'caption'     => ['nullable', 'string'],
            'media_file'  => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,mp4,mov,webm', 'max:51200'],
            'poster_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'is_cover'    => ['required', 'boolean'],
            'is_active'   => ['required', 'boolean'],
            'sort_order'  => ['nullable', 'integer', 'min:0'],
        ]);

        if ($request->hasFile('media_file')) {
            if ($image->image_path && Storage::disk('public')->exists($image->image_path)) {
                Storage::disk('public')->delete($image->image_path);
            }
            $image->image_path = $request->file('media_file')->store('packages/gallery', 'public');
        }

        if ($request->hasFile('poster_file')) {
            if ($image->poster_path && Storage::disk('public')->exists($image->poster_path)) {
                Storage::disk('public')->delete($image->poster_path);
            }
            $image->poster_path = $request->file('poster_file')->store('packages/gallery/posters', 'public');
        }

        $image->category   = $data['category'];
        $image->city_name  = $data['city_name'] ?? null;
        $image->title      = $data['title'] ?? null;
        $image->media_type = $data['media_type'];
        $image->caption    = $data['caption'] ?? null;
        $image->is_cover   = (bool) $data['is_cover'];
        $image->is_active  = (bool) $data['is_active'];
        $image->sort_order = $data['sort_order'] ?? 0;
        $image->save();

        return $this->jsonOk('Gallery media updated successfully.', $this->renderGalleryList($package));
    }

    public function galleryDestroy(Package $package, PackageGalleryImage $image)
    {
        abort_unless($image->package_id === $package->id, 404);

        if ($image->image_path && Storage::disk('public')->exists($image->image_path)) {
            Storage::disk('public')->delete($image->image_path);
        }

        $image->delete();

        return $this->jsonOk('Gallery image deleted successfully.', $this->renderGalleryList($package));
    }

    public function daysList(Package $package)
    {
        return response($this->renderDaysList($package));
    }

    public function dayCreateForm(Package $package)
    {
        $day = new PackageDay([
            'day_no' => (($package->days()->max('day_no')) ?? 0) + 1,
            'is_active' => true,
            'sort_order' => 0,
        ]);

        return response()->json([
            'title' => 'Add Day',
            'html'  => view('admin.packages.partials.workspace-day-form', compact('package', 'day'))->render(),
        ]);
    }

    public function dayEditForm(Package $package, PackageDay $day)
    {
        abort_unless($day->package_id === $package->id, 404);

        return response()->json([
            'title' => 'Edit Day',
            'html'  => view('admin.packages.partials.workspace-day-form', compact('package', 'day'))->render(),
        ]);
    }

    public function dayStore(Request $request, Package $package)
    {
        $data = $request->validate([
            'day_no'         => ['required', 'integer', 'min:1'],
            'city_name'      => ['nullable', 'string', 'max:255'],
            'day_title'      => ['nullable', 'string', 'max:255'],
            'day_badge_text' => ['nullable', 'string', 'max:255'],
            'hero_title'     => ['nullable', 'string', 'max:255'],
            'hero_subtitle'  => ['nullable', 'string', 'max:255'],
            'hero_image'     => ['nullable', 'string'],
            'is_active'      => ['required', 'boolean'],
            'sort_order'     => ['nullable', 'integer', 'min:0'],
        ]);

        $data['package_id'] = $package->id;
        $data['hero_gallery'] = [];

        PackageDay::create($data);

        return $this->jsonOk('Day created successfully.', $this->renderDaysList($package));
    }

    public function dayUpdate(Request $request, Package $package, PackageDay $day)
    {
        abort_unless($day->package_id === $package->id, 404);

        $data = $request->validate([
            'day_no'         => ['required', 'integer', 'min:1'],
            'city_name'      => ['nullable', 'string', 'max:255'],
            'day_title'      => ['nullable', 'string', 'max:255'],
            'day_badge_text' => ['nullable', 'string', 'max:255'],
            'hero_title'     => ['nullable', 'string', 'max:255'],
            'hero_subtitle'  => ['nullable', 'string', 'max:255'],
            'hero_image'     => ['nullable', 'string'],
            'is_active'      => ['required', 'boolean'],
            'sort_order'     => ['nullable', 'integer', 'min:0'],
        ]);

        $day->update($data);

        return $this->jsonOk('Day updated successfully.', $this->renderDaysList($package));
    }

    public function dayDestroy(Package $package, PackageDay $day)
    {
        abort_unless($day->package_id === $package->id, 404);

        $day->delete();

        return $this->jsonOk('Day deleted successfully.', $this->renderDaysList($package));
    }

    public function sectionCreateForm(Package $package, PackageDay $day)
    {
        abort_unless($day->package_id === $package->id, 404);

        $section = new PackageDaySection([
            'section_type' => 'simple_text',
            'layout_style' => 'default',
            'is_active'    => true,
            'sort_order'   => 0,
            'content_json' => [],
        ]);

        return response()->json([
            'title' => 'Add Section',
            'html'  => view('admin.packages.partials.workspace-section-form', compact('package', 'day', 'section'))->render(),
        ]);
    }

    public function sectionEditForm(Package $package, PackageDay $day, PackageDaySection $section)
    {
        abort_unless($day->package_id === $package->id, 404);
        abort_unless($section->package_day_id === $day->id, 404);

        return response()->json([
            'title' => 'Edit Section',
            'html'  => view('admin.packages.partials.workspace-section-form', compact('package', 'day', 'section'))->render(),
        ]);
    }

    public function sectionStore(Request $request, Package $package, PackageDay $day)
    {
        abort_unless($day->package_id === $package->id, 404);

        $data = $request->validate([
            'section_type' => ['required', 'string', 'max:60'],
            'title'        => ['nullable', 'string', 'max:255'],
            'subtitle'     => ['nullable', 'string', 'max:255'],
            'icon'         => ['nullable', 'string', 'max:255'],
            'layout_style' => ['nullable', 'string', 'max:50'],
            'content_json' => ['nullable', 'array'],
            'is_active'    => ['required', 'boolean'],
            'sort_order'   => ['nullable', 'integer', 'min:0'],
        ]);

        $data['package_day_id'] = $day->id;

        PackageDaySection::create($data);

        return $this->jsonOk('Section added successfully.', $this->renderDaysList($package));
    }

    public function sectionUpdate(Request $request, Package $package, PackageDay $day, PackageDaySection $section)
    {
        abort_unless($day->package_id === $package->id, 404);
        abort_unless($section->package_day_id === $day->id, 404);

        $data = $request->validate([
            'section_type' => ['required', 'string', 'max:60'],
            'title'        => ['nullable', 'string', 'max:255'],
            'subtitle'     => ['nullable', 'string', 'max:255'],
            'icon'         => ['nullable', 'string', 'max:255'],
            'layout_style' => ['nullable', 'string', 'max:50'],
            'content_json' => ['nullable', 'array'],
            'is_active'    => ['required', 'boolean'],
            'sort_order'   => ['nullable', 'integer', 'min:0'],
        ]);

        $section->update($data);

        return $this->jsonOk('Section updated successfully.', $this->renderDaysList($package));
    }

    public function sectionDestroy(Package $package, PackageDay $day, PackageDaySection $section)
    {
        abort_unless($day->package_id === $package->id, 404);
        abort_unless($section->package_day_id === $day->id, 404);

        $section->delete();

        return $this->jsonOk('Section deleted successfully.', $this->renderDaysList($package));
    }
}