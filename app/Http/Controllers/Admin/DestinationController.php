<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Destination;
use Illuminate\Http\Request;

class DestinationController extends Controller
{
    public function index()
    {
        $items = Destination::query()->orderBy('sort_order')->latest('id')->paginate(20);
        return view('admin.destinations.index', compact('items'));
    }

    public function create()
    {
        return view('admin.destinations.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required','string','max:160'],
            'slug' => ['nullable','string','max:180'],
            'short_desc' => ['nullable','string','max:500'],
            'hero_image' => ['nullable','string','max:500'],
            'sort_order' => ['nullable','integer','min:0','max:9999'],
            'is_active' => ['nullable','boolean'],
        ]);

        $data['is_active'] = (bool)($data['is_active'] ?? true);
        $data['sort_order'] = (int)($data['sort_order'] ?? 0);

        Destination::create($data);

        return redirect()->route('admin.destinations.index')->with('success', 'Destination created');
    }

    public function edit(Destination $destination)
    {
        return view('admin.destinations.edit', ['item' => $destination]);
    }

    public function update(Request $request, Destination $destination)
    {
        $data = $request->validate([
            'name' => ['required','string','max:160'],
            'slug' => ['nullable','string','max:180'],
            'short_desc' => ['nullable','string','max:500'],
            'hero_image' => ['nullable','string','max:500'],
            'sort_order' => ['nullable','integer','min:0','max:9999'],
            'is_active' => ['nullable','boolean'],
        ]);

        $data['is_active'] = (bool)($data['is_active'] ?? false);
        $data['sort_order'] = (int)($data['sort_order'] ?? 0);

        $destination->update($data);

        return redirect()->route('admin.destinations.index')->with('success', 'Destination updated');
    }

    public function destroy(Destination $destination)
    {
        $destination->delete();
        return back()->with('success', 'Destination deleted');
    }
}
