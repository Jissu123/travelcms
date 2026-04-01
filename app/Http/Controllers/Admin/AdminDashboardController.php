<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use App\Models\Package;
use App\Models\Destination;
use App\Models\Testimonial;
use App\Models\Booking;
use App\Models\Enquiry;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'bookings' => Booking::count(),
            'packages' => Package::count(),
            'destinations' => Destination::count(),
            'testimonials' => Testimonial::count(),
            'enquiries' => Enquiry::count(),
        ];

        $chart = DB::table('bookings')
            ->selectRaw("DATE_FORMAT(created_at,'%Y-%m') as ym, COUNT(*) as total")
            ->groupBy('ym')
            ->orderBy('ym','desc')
            ->limit(6)
            ->get()
            ->reverse()
            ->values();

        $latestEnquiries = Enquiry::orderByDesc('id')->limit(8)->get();

        return view('admin.dashboard', compact('stats','chart','latestEnquiries'));
    }
}
