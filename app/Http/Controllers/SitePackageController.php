<?php
namespace App\Http\Controllers;
use App\Models\Package;
class SitePackageController extends Controller
{
public function legacy(string $slug)
{
$package = Package::with('destination')->where('slug', $slug)
->where('is_active', 1)->firstOrFail();
abort_unless($package->destination, 404);
return redirect()->route('packages.show', [
'destinationSlug' => $package->destination->slug,
'packageSlug' => $package->slug,
], 301);
}
}