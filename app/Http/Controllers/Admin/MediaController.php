<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Media;

class MediaController extends Controller
{
    public function index()
    {
        return response()->json(Media::latest()->get());
    }

    public function upload(Request $request)
    {
        $request->validate([
            'file' => 'required|image|max:2048'
        ]);

        $file = $request->file('file');
        $path = $file->store('uploads', 'public');

        $media = Media::create([
            'file_name' => $file->getClientOriginalName(),
            'file_path' => $path
        ]);

        return response()->json([
            'url' => asset('storage/'.$path),
            'id' => $media->id
        ]);
    }

    public function destroy($id)
    {
        $media = Media::findOrFail($id);

        \Storage::disk('public')->delete($media->file_path);

        $media->delete();

        return response()->json(['success' => true]);
    }
}