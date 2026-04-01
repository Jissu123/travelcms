<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Destination;
use App\Models\Package;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'destinations' => Destination::count(),
            'packages' => Package::count(),
            'enquiries' => DB::table('enquiries')->count(),
        ];

        $latestEnquiries = DB::table('enquiries')
            ->orderByDesc('id')
            ->limit(8)
            ->get();

        return view('admin.dashboard', compact('stats', 'latestEnquiries'));
    }
}
