<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\NavItem;

class PageController extends Controller
{
    public function show(string $slug)
    {
        $page = NavItem::where('link_type', 'page')
            ->where('page_slug', $slug)
            ->where('is_active', 1)
            ->firstOrFail();

        return view('site.pages.show', compact('page'));
    }
}