<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Enquiry;
use Illuminate\Http\Request;

class EnquiryController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'name'            => 'required|string|max:150',
            'email'           => 'required|email|max:150',
            'phone'           => 'required|string|max:30',
            'country_code'    => 'nullable|string|max:10',
            'destination_id'  => 'nullable|integer',
            'destination_name'=> 'nullable|string|max:160',
            'package_name'    => 'nullable|string|max:255',
            'source_page'     => 'nullable|string|max:255',
            'form_type'       => 'nullable|string|max:50',
        ]);

        Enquiry::create([
            'name'             => $request->name,
            'email'            => $request->email,
            'phone'            => ($request->country_code ?: '+91') . ' ' . $request->phone,
            'country_code'     => $request->country_code ?: '+91',
            'destination_id'   => $request->destination_id,
            'destination_name' => $request->destination_name,
            'package_name'     => $request->package_name,
            'source_page'      => $request->source_page,
            'form_type'        => $request->form_type,
            'status'           => 'new',
            'message'          => $request->message ?? null,
        ]);

        return back()->with('success', 'Your enquiry has been submitted successfully.');
    }
}