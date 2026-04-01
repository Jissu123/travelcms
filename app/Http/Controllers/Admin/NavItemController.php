<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NavItem;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

use App\Models\Destination;

class NavItemController extends Controller
{

    public function index()
    {
        $items = NavItem::orderBy('sort_order')->orderBy('id')->paginate(20);
        return view('admin.nav_items.index', compact('items'));
    }

    public function create()
    {
        $destinations = \App\Models\Destination::all(); // MUST

        return view('admin.nav_items.create', compact('destinations'));
    }

    public function edit(NavItem $nav_item)
    {
        $item = $nav_item;

        $destinations = Destination::all(); // 🔥 FIX

        return view('admin.nav_items.edit', compact('item','destinations'));
    }

        // ✅ FIXED (only add, no change)
    // public function edit(NavItem $nav_item)
    // {
    //     $item = $nav_item;

    //     $destinations = Destination::where('is_active',1)->get(); // ADD

    //     return view('admin.nav_items.edit', compact('item','destinations')); // FIX
    // }

    public function store(Request $request)
    {
        $data = $this->validatedData($request);

        NavItem::create($data);

        return redirect()
            ->route('admin.nav-items.index')
            ->with('success', 'Menu item created successfully.');
    }


    public function update(Request $request, NavItem $nav_item)
    {
        $data = $this->validatedData($request, $nav_item->id);

        $nav_item->update($data);

        return redirect()
            ->route('admin.nav-items.index')
            ->with('success', 'Menu item updated successfully.');
    }

    public function destroy(NavItem $nav_item)
    {
        $nav_item->delete();

        return redirect()
            ->route('admin.nav-items.index')
            ->with('success', 'Menu item deleted successfully.');
    }

    protected function validatedData(Request $request, ?int $ignoreId = null): array
    {
        $data = $request->validate([
            'label'          => ['required', 'string', 'max:255'],
            'link_type'      => ['required', Rule::in(['route', 'url', 'page'])],
            'route_name'     => ['nullable', 'string', 'max:255'],
            'url'            => ['nullable', 'string', 'max:500'],
            'icon_class'     => ['nullable', 'string', 'max:255'],
            'badge_text'     => ['nullable', 'string', 'max:50'],
            'badge_variant'  => ['nullable', 'string', 'max:50'],
            'sort_order'     => ['nullable', 'integer'],
            'footer_group'   => ['nullable', Rule::in(['explore', 'destinations', 'legal'])],
            'page_title'     => ['nullable', 'string', 'max:255'],
            'page_slug'      => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('nav_items', 'page_slug')->ignore($ignoreId),
            ],
            'page_content'   => ['nullable', 'string'],
        ]);

        $data['is_active']      = $request->boolean('is_active');
        $data['open_new_tab']   = $request->boolean('open_new_tab');
        $data['show_in_header'] = $request->boolean('show_in_header');
        $data['show_in_footer'] = $request->boolean('show_in_footer');
        $data['sort_order']     = $request->input('sort_order', 0);
        $data['badge_variant']  = $request->input('badge_variant', 'success');
        $data['icon_class']     = $request->input('icon_class', 'bi-circle');

        if ($data['link_type'] === 'route') {
            if (empty($data['route_name'])) {
                return back()->withErrors(['route_name' => 'Route Name is required'])->withInput()->throwResponse();
            }

            $data['url'] = null;
            $data['page_title'] = null;
            $data['page_slug'] = null;
            $data['page_content'] = null;
        }

        if ($data['link_type'] === 'url') {
            if (empty($data['url'])) {
                return back()->withErrors(['url' => 'URL is required'])->withInput()->throwResponse();
            }

            $data['route_name'] = null;
            $data['page_title'] = null;
            $data['page_slug'] = null;
            $data['page_content'] = null;
        }

        if ($data['link_type'] === 'page') {
            $data['route_name'] = null;
            $data['url'] = null;

            $data['page_title'] = $request->input('page_title') ?: $request->input('label');
            $data['page_slug']  = Str::slug($request->input('page_slug') ?: $data['page_title']);

            if (empty($data['page_slug'])) {
                return back()->withErrors(['page_slug' => 'Slug error'])->withInput()->throwResponse();
            }
        }

        // ✅ IMPORTANT (no change, already correct)
        if (!$data['show_in_footer']) {
            $data['footer_group'] = null;
        }

        return $data;
    }
}