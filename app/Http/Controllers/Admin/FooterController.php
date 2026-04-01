<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FooterLink;
use App\Models\FooterSection;
use Illuminate\Http\Request;

class FooterController extends Controller
{
    public function index()
    {
        $sections = FooterSection::with(['links' => function ($q) {
                $q->orderBy('sort_order')->orderBy('id');
            }])
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('admin.footer.index', compact('sections'));
    }

    public function updateSection(Request $request, $id)
    {
        $section = FooterSection::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'key' => 'required|string|max:100|unique:footer_sections,key,' . $section->id,
            'sort_order' => 'nullable|integer',
        ]);

        $section->update([
            'title' => $request->title,
            'key' => $request->key,
            'sort_order' => $request->sort_order ?? 0,
            'is_active' => $request->has('is_active') ? 1 : 0,
        ]);

        return back()->with('success', 'Footer section updated successfully.');
    }

    public function storeLink(Request $request, $sectionId)
    {
        $request->validate([
            'label' => 'required|string|max:255',
            'url' => 'required|string|max:255',
            'target' => 'required|in:_self,_blank',
            'sort_order' => 'nullable|integer',
        ]);

        FooterLink::create([
            'footer_section_id' => $sectionId,
            'label' => $request->label,
            'url' => $request->url,
            'target' => $request->target,
            'sort_order' => $request->sort_order ?? 0,
            'is_active' => $request->has('is_active') ? 1 : 0,
        ]);

        return back()->with('success', 'Footer link added successfully.');
    }

    public function updateLink(Request $request, $id)
    {
        $link = FooterLink::findOrFail($id);

        $request->validate([
            'label' => 'required|string|max:255',
            'url' => 'required|string|max:255',
            'target' => 'required|in:_self,_blank',
            'sort_order' => 'nullable|integer',
        ]);

        $link->update([
            'label' => $request->label,
            'url' => $request->url,
            'target' => $request->target,
            'sort_order' => $request->sort_order ?? 0,
            'is_active' => $request->has('is_active') ? 1 : 0,
        ]);

        return back()->with('success', 'Footer link updated successfully.');
    }

    public function deleteLink($id)
    {
        FooterLink::findOrFail($id)->delete();

        return back()->with('success', 'Footer link deleted successfully.');
    }
}