<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Offer;

class OfferController extends Controller
{
    public function index()
    {
        $offers = Offer::latest()->get();
        return view('admin.offers.index', compact('offers'));
    }

    public function create()
    {
        return view('admin.offers.create');
    }

    public function store(Request $request)
    {
        $data = $request->all();

        if($request->hasFile('image')){
            $data['image'] = $request->file('image')->store('offers','public');
        }

        Offer::create($data);

        return redirect()->route('admin.offers.index')->with('success','Offer Created');
    }

    public function edit($id)
    {
        $offer = Offer::findOrFail($id);
        return view('admin.offers.edit', compact('offer'));
    }

    public function update(Request $request, $id)
    {
        $offer = Offer::findOrFail($id);

        $data = $request->all();

        if($request->hasFile('image')){
            $data['image'] = $request->file('image')->store('offers','public');
        }

        $offer->update($data);

        return redirect()->route('admin.offers.index')->with('success','Offer Updated');
    }

    public function destroy($id)
    {
        Offer::findOrFail($id)->delete();
        return back()->with('success','Deleted');
    }
}