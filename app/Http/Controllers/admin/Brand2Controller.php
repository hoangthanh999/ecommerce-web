<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use App\Models\Brand;
use App\Http\Requests\BrandRequest;
use Illuminate\Support\Facades\Storage;
use Throwable;

class Brand2Controller extends Controller
{
    public function index(Request $request): View
    {
        $perpage = (int) ($request->input('perpage', 5));
        $list = Brand::select('id', 'brandname', 'image', 'description')->paginate($perpage);


        return view("admin.brands-2.index", compact('list', 'perpage'));
    }

    public function create(): View
    {
        return view("admin.brands-2.create");
    }


    public function store(BrandRequest $req): RedirectResponse
    {
        try {
            $imagePath = null;
            if ($req->hasFile('image')) {
                $imagePath = $req->file('image')->store('images/brands', 'public');
            }

            Brand::create([
                'brandname' => $req->brandname,
                'image' => $imagePath,
                'description' => $req->description
            ]);

            $message = "Thêm mới thành công";
        } catch (Throwable $th) {
            $message = "Thêm mới thất bại: " . $th->getMessage();
        }

        return redirect()->route('brand2.create')->withInput()->with('message', $message);
    }


    public function edit($id): View
    {
        $brand = Brand::where('id', $id)->first();

        return view("admin.brands-2.edit", compact('brand'));
    }

    public function update(BrandRequest $req, $id): RedirectResponse
    {
        try {
            $brand = Brand::findOrFail($id);
            $brand->brandname = $req->brandname;
            $brand->description = $req->description;

            if ($req->hasFile('image')) {
                // Xóa ảnh cũ
                if ($brand->image && Storage::disk('public')->exists($brand->image)) {
                    Storage::disk('public')->delete($brand->image);
                }

                // Lưu ảnh mới
                $path = $req->file('image')->store('images/brands', 'public');
                $brand->image = $path;
            }

            $brand->save();

            $message = "Cập nhật thành công";
        } catch (Throwable $th) {
            $message = "Cập nhật thất bại: " . $th->getMessage();
        }

        return redirect()->route('brand2.edit', $id)->withInput()->with('message', $message);
    }




    public function delete($id): RedirectResponse
    {
        try {
            $brand = Brand::findOrFail($id);

            if ($brand->image) {
                $path = public_path('storage/' . $brand->image);
                if (file_exists($path)) {
                    unlink($path);
                }
            }

            $brand->delete();

            $message = "Xóa thành công";
        } catch (Throwable $th) {
            $message = "Xóa thất bại: " . $th->getMessage();
        }

        return redirect()->route('brand2.index')->with('message', $message);
    }
}
