<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Package;
use App\Models\PackageDay;
use App\Models\PackageDaySection;
use Illuminate\Http\Request;

class AdminPackageDaySectionController extends Controller
{
    public function create(Package $package, PackageDay $day)
    {
        abort_unless($day->package_id === $package->id, 404);

        $item = new PackageDaySection([
            'is_active' => true,
            'sort_order' => 0,
            'content_json' => [],
        ]);

        return view('admin.package_day_sections.create', compact('package', 'day', 'item'));
    }

    public function store(Request $request, Package $package, PackageDay $day)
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

        return redirect()
            ->route('admin.packages.days.edit', [$package->id, $day->id])
            ->with('success', 'Section added successfully.');
    }

    public function edit(Package $package, PackageDay $day, PackageDaySection $section)
    {
        abort_unless($day->package_id === $package->id, 404);
        abort_unless($section->package_day_id === $day->id, 404);

        return view('admin.package_day_sections.edit', compact('package', 'day', 'section'));
    }

    public function update(Request $request, Package $package, PackageDay $day, PackageDaySection $section)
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

        return redirect()
            ->route('admin.packages.days.edit', [$package->id, $day->id])
            ->with('success', 'Section updated successfully.');
    }

    public function destroy(Package $package, PackageDay $day, PackageDaySection $section)
    {
        abort_unless($day->package_id === $package->id, 404);
        abort_unless($section->package_day_id === $day->id, 404);

        $section->delete();

        return redirect()
            ->route('admin.packages.days.edit', [$package->id, $day->id])
            ->with('success', 'Section deleted successfully.');
    }
}