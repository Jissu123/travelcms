<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\Uploads;
use Illuminate\Http\Request;
use App\Models\SeoSetting;
use App\Models\PageSeo;

class AdminSeoController extends Controller
{
    use Uploads;

    public function editGlobal()
    {
        $item = SeoSetting::first();
        return view('admin.settings.seo_global', compact('item'));
    }

    public function updateGlobal(Request $request)
    {
        $data = $request->validate([
            'meta_title' => ['nullable','string','max:180'],
            'meta_description' => ['nullable','string','max:320'],
            'meta_keywords' => ['nullable','string','max:400'],
            'og_title' => ['nullable','string','max:180'],
            'og_description' => ['nullable','string','max:320'],
            'twitter_handle' => ['nullable','string','max:80'],
            'og_image' => ['nullable','image','max:4096'],
        ]);

        $item = SeoSetting::first() ?? SeoSetting::create([]);

        $img = $this->uploadImage($request, 'og_image', 'uploads/seo');
        if ($img) $data['og_image_path'] = $img;

        $item->update($data);

        return back()->with('success','SEO settings updated');
    }

    public function pagesIndex()
    {
        $items = PageSeo::orderByDesc('id')->paginate(25);
        return view('admin.settings.seo_pages_index', compact('items'));
    }

    public function pagesCreate()
    {
        return view('admin.settings.seo_pages_create');
    }

    public function pagesStore(Request $request)
    {
        $data = $request->validate([
            'page_key' => ['required','string','max:140'],
            'page_url' => ['nullable','string','max:240'],
            'meta_title' => ['nullable','string','max:180'],
            'meta_description' => ['nullable','string','max:320'],
            'meta_keywords' => ['nullable','string','max:400'],
            'og_title' => ['nullable','string','max:180'],
            'og_description' => ['nullable','string','max:320'],
            'canonical_url' => ['nullable','string','max:240'],
            'is_active' => ['nullable','boolean'],
            'og_image' => ['nullable','image','max:4096'],
        ]);

        $data['is_active'] = (bool)($data['is_active'] ?? true);

        $img = $this->uploadImage($request, 'og_image', 'uploads/seo');
        if ($img) $data['og_image_path'] = $img;

        PageSeo::create($data);

        return redirect()->route('admin.settings.seo.pages')->with('success','Page SEO created');
    }

    public function pagesEdit($id)
    {
        $item = PageSeo::findOrFail($id);
        return view('admin.settings.seo_pages_edit', compact('item'));
    }

    public function pagesUpdate(Request $request, $id)
    {
        $item = PageSeo::findOrFail($id);

        $data = $request->validate([
            'page_key' => ['required','string','max:140'],
            'page_url' => ['nullable','string','max:240'],
            'meta_title' => ['nullable','string','max:180'],
            'meta_description' => ['nullable','string','max:320'],
            'meta_keywords' => ['nullable','string','max:400'],
            'og_title' => ['nullable','string','max:180'],
            'og_description' => ['nullable','string','max:320'],
            'canonical_url' => ['nullable','string','max:240'],
            'is_active' => ['nullable','boolean'],
            'og_image' => ['nullable','image','max:4096'],
        ]);

        $data['is_active'] = (bool)($data['is_active'] ?? true);

        $img = $this->uploadImage($request, 'og_image', 'uploads/seo');
        if ($img) $data['og_image_path'] = $img;

        $item->update($data);

        return back()->with('success','Page SEO updated');
    }

    public function pagesDelete($id)
    {
        PageSeo::findOrFail($id)->delete();
        return back()->with('success','Page SEO deleted');
    }
}
