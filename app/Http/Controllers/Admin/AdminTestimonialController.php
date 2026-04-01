<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\Uploads;
use Illuminate\Http\Request;
use App\Models\Testimonial;

class AdminTestimonialController extends Controller
{
    use Uploads;

    public function index()
    {
        $items = Testimonial::orderBy('sort_order')->orderByDesc('id')->paginate(20);
        return view('admin.testimonials.index', compact('items'));
    }

    public function create()
    {
        return view('admin.testimonials.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required','string','max:120'],
            'rating' => ['required','integer','min:1','max:5'],
            'review' => ['required','string','max:1200'],
            'sort_order' => ['nullable','integer','min:0','max:999'],
            'is_active' => ['nullable','boolean'],
            'photo' => ['nullable','image','max:4096'],
        ]);

        $data['sort_order'] = (int)($data['sort_order'] ?? 0);
        $data['is_active'] = (bool)($data['is_active'] ?? true);

        $img = $this->uploadImage($request, 'photo', 'uploads/testimonials');
        if ($img) $data['photo_path'] = $img;

        Testimonial::create($data);

        return redirect()->route('admin.testimonials.index')->with('success','Testimonial created');
    }

    public function edit($id)
    {
        $item = Testimonial::findOrFail($id);
        return view('admin.testimonials.edit', compact('item'));
    }

    public function update(Request $request, $id)
    {
        $item = Testimonial::findOrFail($id);

        $data = $request->validate([
            'name' => ['required','string','max:120'],
            'rating' => ['required','integer','min:1','max:5'],
            'review' => ['required','string','max:1200'],
            'sort_order' => ['nullable','integer','min:0','max:999'],
            'is_active' => ['nullable','boolean'],
            'photo' => ['nullable','image','max:4096'],
        ]);

        $data['sort_order'] = (int)($data['sort_order'] ?? 0);
        $data['is_active'] = (bool)($data['is_active'] ?? true);

        $img = $this->uploadImage($request, 'photo', 'uploads/testimonials');
        if ($img) $data['photo_path'] = $img;

        $item->update($data);

        return redirect()->route('admin.testimonials.index')->with('success','Testimonial updated');
    }

    public function destroy($id)
    {
        Testimonial::findOrFail($id)->delete();
        return redirect()->route('admin.testimonials.index')->with('success','Testimonial deleted');
    }
}
