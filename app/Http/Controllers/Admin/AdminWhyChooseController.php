<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\WhyChooseItem;

class AdminWhyChooseController extends Controller
{
    public function index()
    {
        $items = WhyChooseItem::orderBy('sort_order')->orderByDesc('id')->paginate(20);
        return view('admin.why_choose.index', compact('items'));
    }

    public function create()
    {
        return view('admin.why_choose.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required','string','max:120'],
            'icon' => ['required','string','max:60'],
            'sort_order' => ['nullable','integer','min:0','max:999'],
            'is_active' => ['nullable','boolean'],
        ]);

        $data['sort_order'] = (int)($data['sort_order'] ?? 0);
        $data['is_active'] = $request->boolean('is_active');

        WhyChooseItem::create($data);

        return redirect()->route('admin.why-choose.index')->with('success','Item created');
    }

    public function edit($id)
    {
        $item = WhyChooseItem::findOrFail($id);
        return view('admin.why_choose.edit', compact('item'));
    }

    public function update(Request $request, $id)
    {
        $item = WhyChooseItem::findOrFail($id);

        $data = $request->validate([
            'title' => ['required','string','max:120'],
            'icon' => ['required','string','max:60'],
            'sort_order' => ['nullable','integer','min:0','max:999'],
            'is_active' => ['nullable','boolean'],
        ]);

        $data['sort_order'] = (int)($data['sort_order'] ?? 0);
        $data['is_active'] = $request->boolean('is_active');

        $item->update($data);

        return redirect()->route('admin.why-choose.index')->with('success','Item updated');
    }

    public function destroy($id)
    {
        WhyChooseItem::findOrFail($id)->delete();
        return redirect()->route('admin.why-choose.index')->with('success','Item deleted');
    }
}
