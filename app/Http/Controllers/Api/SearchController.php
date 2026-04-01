<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Destination;
use App\Models\Package;

class SearchController extends Controller
{
    public function search(Request $req)
    {
        $q = $req->q;

        return response()->json([
            'destinations' => \App\Models\Destination::where('name','LIKE',"%$q%")->limit(5)->get(),
            'packages' => \App\Models\Package::where('title','LIKE',"%$q%")->limit(5)->get()
        ]);
    }
}