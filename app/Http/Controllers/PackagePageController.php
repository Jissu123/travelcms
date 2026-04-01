<?php
namespace App\Http\Controllers;
use App\Models\Destination;
use App\Models\Package;
use App\Models\PackageEnquiry;
use Illuminate\Http\Request;
class PackagePageController extends Controller
{
public function show(string $destinationSlug, string $packageSlug)
{
$destination = Destination::where('slug', $destinationSlug)
->where('is_active', 1)->firstOrFail();
$package = Package::with('destination')
->where('destination_id', $destination->id)
->where('slug', $packageSlug)
->where('is_active', 1)
->firstOrFail();
return view('site.packages.show', compact('destination', 'package'));
}
public function storeEnquiry(Request $request, string $destinationSlug,
string $packageSlug)
{
$destination = Destination::where('slug', $destinationSlug)
->where('is_active', 1)->firstOrFail();
$package = Package::where('destination_id', $destination->id)
->where('slug', $packageSlug)->where('is_active', 1)->firstOrFail();
$data = $request->validate([
'full_name' => ['required', 'string', 'max:120'],
'email' => ['required', 'email', 'max:190'],
'country_code' => ['required', 'string', 'max:10'],
'phone' => ['required', 'string', 'max:30'],
'travel_date' => ['required', 'date'],

'traveller_count' => ['required', 'integer', 'min:1', 'max:50'],
'message' => ['nullable', 'string'],
]);
PackageEnquiry::create([
'package_id' => $package->id,
'destination_id' => $destination->id,
'full_name' => $data['full_name'],
'email' => $data['email'],
'country_code' => $data['country_code'],
'phone' => $data['phone'],
'travel_date' => $data['travel_date'],
'traveller_count' => $data['traveller_count'],
'message' => $data['message'] ?? null,
'status' => 'new',
]);
return redirect()->route('packages.show', ['destinationSlug' =>
$destinationSlug, 'packageSlug' => $packageSlug])
->with('package_enquiry_success', 'Thank you! Your enquiry has been
submitted successfully.');
}
}
