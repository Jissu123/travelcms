<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class AdminSettingsController extends Controller
{
    /* =========================
       Helpers
    ========================= */

    private function siteRow()
    {
        if (!Schema::hasTable('site_settings')) {
            abort(500, "Table 'site_settings' not found. Please create migration/table first.");
        }

        // common pattern: single row id=1
        $row = DB::table('site_settings')->where('id', 1)->first();

        if (!$row) {
            $now = now();
            DB::table('site_settings')->insert([
                'id' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
            $row = DB::table('site_settings')->where('id', 1)->first();
        }

        return $row;
    }

    private function updateSiteRow(array $data): void
    {
        $now = now();

        // only update columns that really exist in DB
        $cols = Schema::getColumnListing('site_settings');
        $safe = [];
        foreach ($data as $k => $v) {
            if (in_array($k, $cols, true)) {
                $safe[$k] = $v;
            }
        }
        if (in_array('updated_at', $cols, true)) $safe['updated_at'] = $now;

        DB::table('site_settings')->where('id', 1)->update($safe);
    }

    /* =========================
       SITE SETTINGS
    ========================= */

    // GET /admin/settings/site
    public function site()
    {
        $site = $this->siteRow();
        $settings = $site; // ✅ some blades use $settings
        return view('admin.settings.site', compact('site', 'settings'));
    }

    // POST /admin/settings/site
    public function updateSite(Request $request)
    {
        $site = $this->siteRow();

        // basic fields (only saved if column exists)
        $data = [
            'brand_name'   => $request->input('brand_name'),
            'phone'        => $request->input('phone'),
            'email'        => $request->input('email'),
            'address'      => $request->input('address'),
            'tagline'      => $request->input('tagline'),
            'footer_text'  => $request->input('footer_text'),
        ];

        // file uploads (only if column exists)
        if ($request->hasFile('logo')) {
            $path = $request->file('logo')->store('site', 'public');
            $data['logo_path'] = $path;
        }

        if ($request->hasFile('favicon')) {
            $path = $request->file('favicon')->store('site', 'public');
            $data['favicon_path'] = $path;
        }

        $this->updateSiteRow($data);

        return back()->with('success', 'Site settings updated.');
    }

    /* =========================
       HOME SETTINGS
    ========================= */

    // GET /admin/settings/home
    public function home()
    {
        $site = $this->siteRow();
        $settings = $site;
        return view('admin.settings.home', compact('site', 'settings'));
    }

    // POST /admin/settings/home
    public function updateHome(Request $request)
    {
        // Put your home fields here (only saved if columns exist)
        $data = [
            'home_title'    => $request->input('home_title'),
            'home_subtitle' => $request->input('home_subtitle'),
        ];

        if ($request->hasFile('home_hero_image')) {
            $path = $request->file('home_hero_image')->store('site', 'public');
            $data['home_hero_image'] = $path;
        }

        $this->updateSiteRow($data);

        return back()->with('success', 'Home settings updated.');
    }

    /* =========================
       SEO SETTINGS
    ========================= */

    // GET /admin/settings/seo
    public function seo()
    {
        $site = $this->siteRow();
        $settings = $site;
        return view('admin.settings.seo', compact('site', 'settings'));
    }

    // POST /admin/settings/seo
    public function updateSeo(Request $request)
    {
        $data = [
            'meta_title'       => $request->input('meta_title'),
            'meta_description' => $request->input('meta_description'),
            'meta_keywords'    => $request->input('meta_keywords'),
        ];

        $this->updateSiteRow($data);

        return back()->with('success', 'SEO settings updated.');
    }

    /* =========================
       SEO PAGES (Dynamic)
    ========================= */

    // GET /admin/settings/seo/pages
    public function seoPages()
    {
        if (!Schema::hasTable('seo_pages')) {
            // If you don't have this table yet, show blank page instead of crashing
            $pages = collect();
            return view('admin.settings.seo-pages.index', compact('pages'))
                ->with('warning', "Table 'seo_pages' not found. Create it to use SEO Pages.");
        }

        $pages = DB::table('seo_pages')->orderByDesc('id')->get();
        return view('admin.settings.seo-pages.index', compact('pages'));
    }

    // GET /admin/settings/seo/pages/create
    public function seoPagesCreate()
    {
        return view('admin.settings.seo-pages.create');
    }

    // POST /admin/settings/seo/pages/store
    public function seoPagesStore(Request $request)
    {
        if (!Schema::hasTable('seo_pages')) {
            abort(500, "Table 'seo_pages' not found.");
        }

        $request->validate([
            'slug' => 'required|string|max:255',
        ]);

        $data = [
            'slug'            => $request->input('slug'),
            'meta_title'      => $request->input('meta_title'),
            'meta_description'=> $request->input('meta_description'),
            'meta_keywords'   => $request->input('meta_keywords'),
            'robots'          => $request->input('robots'),
            'created_at'      => now(),
            'updated_at'      => now(),
        ];

        // Save only existing columns
        $cols = Schema::getColumnListing('seo_pages');
        $safe = [];
        foreach ($data as $k => $v) {
            if (in_array($k, $cols, true)) $safe[$k] = $v;
        }

        DB::table('seo_pages')->insert($safe);

        return redirect()->route('admin.settings.seo.pages')->with('success', 'SEO Page created.');
    }

    // GET /admin/settings/seo/pages/{id}/edit
    public function seoPagesEdit($id)
    {
        if (!Schema::hasTable('seo_pages')) abort(500, "Table 'seo_pages' not found.");

        $page = DB::table('seo_pages')->where('id', $id)->first();
        abort_if(!$page, 404);

        return view('admin.settings.seo-pages.edit', compact('page'));
    }

    // POST /admin/settings/seo/pages/{id}/update
    public function seoPagesUpdate(Request $request, $id)
    {
        if (!Schema::hasTable('seo_pages')) abort(500, "Table 'seo_pages' not found.");

        $data = [
            'slug'            => $request->input('slug'),
            'meta_title'      => $request->input('meta_title'),
            'meta_description'=> $request->input('meta_description'),
            'meta_keywords'   => $request->input('meta_keywords'),
            'robots'          => $request->input('robots'),
            'updated_at'      => now(),
        ];

        $cols = Schema::getColumnListing('seo_pages');
        $safe = [];
        foreach ($data as $k => $v) {
            if (in_array($k, $cols, true)) $safe[$k] = $v;
        }

        DB::table('seo_pages')->where('id', $id)->update($safe);

        return redirect()->route('admin.settings.seo.pages')->with('success', 'SEO Page updated.');
    }

    // POST /admin/settings/seo/pages/{id}/delete
    public function seoPagesDelete($id)
    {
        if (!Schema::hasTable('seo_pages')) abort(500, "Table 'seo_pages' not found.");

        DB::table('seo_pages')->where('id', $id)->delete();
        return back()->with('success', 'SEO Page deleted.');
    }

    /* =========================
       ROBOTS
    ========================= */

    // GET /admin/settings/robots
    public function robots()
    {
        $robotsPath = public_path('robots.txt');
        $content = file_exists($robotsPath) ? file_get_contents($robotsPath) : "";

        return view('admin.settings.robots', [
            'content' => $content
        ]);
    }

    // POST /admin/settings/robots
    public function updateRobots(Request $request)
    {
        $robotsPath = public_path('robots.txt');
        file_put_contents($robotsPath, (string)$request->input('content', ''));

        return back()->with('success', 'robots.txt updated.');
    }
}