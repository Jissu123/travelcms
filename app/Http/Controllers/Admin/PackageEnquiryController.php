<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\PackageEnquiry;
class PackageEnquiryController extends Controller
{
public function index()
{
$items = PackageEnquiry::with(['package.destination'])->latest()->paginate(30);
return view('admin.package_enquiries.index', compact('items'));
}
public function destroy(PackageEnquiry $packageEnquiry)
{
$packageEnquiry->delete();
return redirect()->route('admin.package-enquiries.index')->with('success', 'Enquiry deleted successfully.');
}
}
