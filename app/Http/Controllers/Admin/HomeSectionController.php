<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HomeSection;

class HomeSectionController extends Controller
{
    public function index()
    {
        $sections = HomeSection::all();

        return view('admin.settings.home', compact('sections'));
    }
}