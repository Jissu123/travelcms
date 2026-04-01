<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Package;
use App\Models\PackageDay;
use Illuminate\Http\Request;

class AdminPackageDayController extends Controller
{
    public function index(Package $package)
    {
        $items = $package->days()->with('sections')->get();

        return view('admin.package_days.index', compact('package', 'items'));
    }

    public function create(Package $package)
    {
        $item = new PackageDay([
            'day_no' => ($package->days()->max('day_no') ?? 0) + 1,
            'is_active' => true,
            'sort_order' => 0,
        ]);

        return view('admin.package_days.create', compact('package', 'item'));
    }

    public function store(Request $request, Package $package)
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

        return redirect()
            ->route('admin.packages.days.index', $package->id)
            ->with('success', 'Day created successfully.');
    }

    public function edit(Package $package, PackageDay $day)
    {
        abort_unless($day->package_id === $package->id, 404);

        $day->load('sections');

        return view('admin.package_days.edit', compact('package', 'day'));
    }

    public function update(Request $request, Package $package, PackageDay $day)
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

        return redirect()
            ->route('admin.packages.days.index', $package->id)
            ->with('success', 'Day updated successfully.');
    }

    public function destroy(Package $package, PackageDay $day)
    {
        abort_unless($day->package_id === $package->id, 404);

        $day->delete();

        return redirect()
            ->route('admin.packages.days.index', $package->id)
            ->with('success', 'Day deleted successfully.');
    }
}