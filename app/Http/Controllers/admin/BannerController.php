<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class BannerController extends Controller
{
    public function index()
    {
        $banners = DB::table('banners')->orderByDesc('id')->paginate(10);
        return view('admin.banners.index', compact('banners'));
    }

    public function create()
    {
        return view('admin.banners.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'image' => 'required|image|max:2048',
            'link' => 'nullable|string|max:255',
            'position' => 'required|in:home_top,home_bottom,sidebar',
            'order' => 'nullable|integer',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/banners'), $filename);
            $imagePath = 'uploads/banners/' . $filename;
        }

        DB::table('banners')->insert([
            'title' => $request->title,
            'subtitle' => $request->subtitle,
            'link' => $request->link,
            'position' => $request->position,
            'order' => $request->order ?? 0,
            'is_active' => $request->has('is_active'),
            'image' => $imagePath,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('admin.banners.index')->with('success', 'Thêm banner thành công!');
    }

    public function edit($id)
    {
        $banner = DB::table('banners')->where('id', $id)->first();
        return view('admin.banners.edit', compact('banner'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'image' => 'nullable|image|max:2048',
            'link' => 'nullable|string|max:255',
            'position' => 'required|in:home_top,home_bottom,sidebar',
            'order' => 'nullable|integer',
        ]);

        $banner = DB::table('banners')->where('id', $id)->first();
        $imagePath = $banner->image;

        if ($request->hasFile('image')) {
            if ($imagePath && file_exists(public_path($imagePath))) {
                File::delete(public_path($imagePath));
            }

            $file = $request->file('image');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/banners'), $filename);
            $imagePath = 'uploads/banners/' . $filename;
        }

        DB::table('banners')->where('id', $id)->update([
            'title' => $request->title,
            'subtitle' => $request->subtitle,
            'link' => $request->link,
            'position' => $request->position,
            'order' => $request->order ?? 0,
            'is_active' => $request->has('is_active'),
            'image' => $imagePath,
            'updated_at' => now(),
        ]);

        return redirect()->route('admin.banners.index')->with('success', 'Cập nhật banner thành công!');
    }

    public function destroy($id)
    {
        $banner = DB::table('banners')->where('id', $id)->first();
        if ($banner && $banner->image && file_exists(public_path($banner->image))) {
            File::delete(public_path($banner->image));
        }

        DB::table('banners')->where('id', $id)->delete();
        return redirect()->back()->with('success', 'Đã xóa banner.');
    }
}
