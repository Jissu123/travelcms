<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminRobotsController extends Controller
{
    public function edit()
    {
        $item = DB::table('robots_settings')->where('id',1)->first();
        return view('admin.settings.robots', compact('item'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'content' => ['nullable','string','max:6000'],
        ]);

        DB::table('robots_settings')->updateOrInsert(['id'=>1], ['content'=>$data['content'] ?? '']);
        return back()->with('success','Robots.txt updated');
    }
}
