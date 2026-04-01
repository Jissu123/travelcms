<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class AdminHomeSliderController extends Controller
{
    private string $table = 'home_sliders';

    private function imageUrl(?string $path): ?string
    {
        if (!$path) return null;

        $path = trim($path);

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        if (str_starts_with($path, '/storage/')) {
            return asset($path);
        }

        if (str_starts_with($path, 'storage/')) {
            return asset($path);
        }

        return Storage::disk('public')->url($path);
    }

    private function fillExistingColumns(array &$data, string $key, $value): void
    {
        if (Schema::hasColumn($this->table, $key)) {
            $data[$key] = $value;
        }
    }

    public function index()
    {
        $orderCol = Schema::hasColumn($this->table, 'sort_order') ? 'sort_order' : 'id';

        $sliders = DB::table($this->table)
            ->orderBy($orderCol, 'asc')
            ->get()
            ->map(function ($row) {
                $row->display_title = $row->title ?? $row->heading ?? '';
                $row->display_subtitle = $row->subtitle ?? '';
                $row->display_sort = $row->sort_order ?? $row->sort ?? 0;
                $row->display_active = (int)($row->is_active ?? $row->active ?? 0);

                $img = $row->image_path ?? $row->image ?? $row->photo ?? null;
                $row->display_image_url = $this->imageUrl($img);

                return $row;
            });

        return view('admin.home-sliders.index', compact('sliders'));
    }

    public function create()
    {
        $slider = null;
        return view('admin.home-sliders.create', compact('slider'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'heading'    => 'nullable|string|max:255',
            'subtitle'   => 'nullable|string|max:255',
            'sort_order' => 'nullable|integer|min:0',
            'variant'    => 'nullable|in:circle,one_big_picture',
            'image'      => 'nullable|file|mimes:jpg,jpeg,png,webp,avif,gif,bmp,svg|max:8192',
        ]);

        $data = [];

        $heading = trim((string) $request->input('heading'));
        $subtitle = $request->filled('subtitle') ? trim((string) $request->input('subtitle')) : null;
        $sort = (int) $request->input('sort_order', 0);
        $active = $request->boolean('is_active') ? 1 : 0;
        $variant = $request->input('variant', 'circle');

        $this->fillExistingColumns($data, 'title', $heading);
        $this->fillExistingColumns($data, 'heading', $heading);
        $this->fillExistingColumns($data, 'subtitle', $subtitle);
        $this->fillExistingColumns($data, 'variant', $variant);
        $this->fillExistingColumns($data, 'sort_order', $sort);
        $this->fillExistingColumns($data, 'sort', $sort);
        $this->fillExistingColumns($data, 'is_active', $active);
        $this->fillExistingColumns($data, 'active', $active);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('home-sliders', 'public');
            $this->fillExistingColumns($data, 'image_path', $path);
            $this->fillExistingColumns($data, 'image', $path);
            $this->fillExistingColumns($data, 'photo', $path);
        }

        if (Schema::hasColumn($this->table, 'created_at')) {
            $data['created_at'] = now();
        }

        if (Schema::hasColumn($this->table, 'updated_at')) {
            $data['updated_at'] = now();
        }

        $insertId = DB::table($this->table)->insertGetId($data);

        if ($active === 1 && Schema::hasColumn($this->table, 'variant')) {
            DB::table($this->table)
                ->where('id', '!=', $insertId)
                ->update(['variant' => $variant]);
        }

        return redirect()
            ->route('admin.home-sliders.index')
            ->with('success', 'Slider created successfully.');
    }


    public function edit($id)
    {
        $slider = DB::table($this->table)->where('id', $id)->first();
        abort_if(!$slider, 404);

        $slider->display_title = $slider->title ?? $slider->heading ?? '';
        $slider->display_subtitle = $slider->subtitle ?? '';
        $slider->display_sort = $slider->sort_order ?? $slider->sort ?? 0;
        $slider->display_active = (int)($slider->is_active ?? $slider->active ?? 0);

        $img = $slider->image_path ?? $slider->image ?? $slider->photo ?? null;
        $slider->display_image_url = $this->imageUrl($img);

        return view('admin.home-sliders.edit', compact('slider'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'heading'    => 'nullable|string|max:255',
            'subtitle'   => 'nullable|string|max:255',
            'sort_order' => 'nullable|integer|min:0',
            'variant'    => 'nullable|in:circle,one_big_picture',
            'image'      => 'nullable|file|mimes:jpg,jpeg,png,webp,avif,gif,bmp,svg|max:8192',
        ]);

        $old = DB::table($this->table)->where('id', $id)->first();
        abort_if(!$old, 404);

        $data = [];

        $heading = trim((string) $request->input('heading'));
        $subtitle = $request->filled('subtitle') ? trim((string) $request->input('subtitle')) : null;
        $sort = (int) $request->input('sort_order', 0);
        $active = $request->boolean('is_active') ? 1 : 0;
        $variant = $request->input('variant', 'circle');

        $this->fillExistingColumns($data, 'title', $heading);
        $this->fillExistingColumns($data, 'heading', $heading);
        $this->fillExistingColumns($data, 'subtitle', $subtitle);
        $this->fillExistingColumns($data, 'variant', $variant);
        $this->fillExistingColumns($data, 'sort_order', $sort);
        $this->fillExistingColumns($data, 'sort', $sort);
        $this->fillExistingColumns($data, 'is_active', $active);
        $this->fillExistingColumns($data, 'active', $active);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('home-sliders', 'public');

            $oldPath = $this->getStoredImagePath($old);
            if ($oldPath && !str_starts_with($oldPath, 'http://') && !str_starts_with($oldPath, 'https://')) {
                if (Storage::disk('public')->exists($oldPath)) {
                    Storage::disk('public')->delete($oldPath);
                }
            }

            $this->fillExistingColumns($data, 'image_path', $path);
            $this->fillExistingColumns($data, 'image', $path);
            $this->fillExistingColumns($data, 'photo', $path);
        }

        if (Schema::hasColumn($this->table, 'updated_at')) {
            $data['updated_at'] = now();
        }

        DB::table($this->table)->where('id', $id)->update($data);

        if ($active === 1 && Schema::hasColumn($this->table, 'variant')) {
            DB::table($this->table)
                ->where('id', '!=', $id)
                ->update(['variant' => $variant]);
        }

        return redirect()
            ->route('admin.home-sliders.index')
            ->with('success', 'Slider updated successfully.');
    }

    public function destroy($id)
    {
        $old = DB::table($this->table)->where('id', $id)->first();

        if ($old) {
            $oldPath = $old->image_path ?? $old->image ?? $old->photo ?? null;
            if ($oldPath && Storage::disk('public')->exists($oldPath)) {
                Storage::disk('public')->delete($oldPath);
            }

            DB::table($this->table)->where('id', $id)->delete();
        }

        return redirect()->route('admin.home-sliders.index')->with('success', 'Slider deleted');
    }
}
