<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Destination;

class DestinationController extends Controller
{
    public function index()
    {
        $destinations = Destination::where('is_active', 1)
            ->orderBy('name')
            ->paginate(12);

        return view('site.destinations.index', compact('destinations'));
    }

    public function show($slug)
    {
        $destination = \App\Models\Destination::with(['packages' => function ($q) {
            $q->where('is_active', 1)->orderBy('sort_order');
        }])->where('slug', $slug)->firstOrFail();

        return view('site.destinations.show', compact('destination'));
    }
}