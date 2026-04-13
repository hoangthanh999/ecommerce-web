<?php

namespace App\Http\Controllers\Admin;

use Illuminate\View\View;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Throwable;

class Category2Controller extends Controller
{
    public function index(Request $request): View
    {
        $perpage = (int) $request->input('perpage', 5);

        //$list = Category::orderBy('catename')->paginate($perpage);
        $list = Category::with(['products'])->orderBy('catename')->paginate($perpage);

        return view("admin.Categories-2.index", compact('list', 'perpage'));
    }

    public function create(): View
    {

        return view("admin.Categories-2.create");
    }

    public function store(Request $req): RedirectResponse
    {
        $req->validate([
            'catename' => 'required|min:10|max:100|unique:categories,catename',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'catename.required' => 'Tên loại sản phẩm không được để trống',
            'catename.min' => ':attribute có ít nhất :min ký tự',
            'catename.max' => ':attribute không vượt quá :max ký tự',
            'catename.unique' => ':attribute đã tồn tại trong hệ thống',
            'image.image' => 'Phải là file ảnh',
            'image.mimes' => 'Chỉ chấp nhận ảnh JPG, PNG, JPEG, WEBP',
            'image.max' => 'Ảnh không vượt quá 2MB'
        ], [
            'catename' => 'Tên loại sản phẩm/danh mục',
            'image' => 'Ảnh'
        ]);

        try {
            $data = [
                'catename' => $req->catename,
                'description' => $req->description,
            ];

            // Xử lý ảnh nếu có
            if ($req->hasFile('image')) {
                $file = $req->file('image');
                $filename = 'cate_' . time() . '.' . $file->getClientOriginalExtension();
                $file->storeAs('images/categories', $filename, 'public');
                $data['image'] = 'images/categories/' . $filename;
            }

            Category::create($data);

            $message = "Thêm mới thành công";
        } catch (Throwable $th) {
            $message = "Thêm mới thất bại: " . $th->getMessage();
        }

        return redirect()->route('cate2.create')->withInput()->with('message', $message);
    }


    public function edit($id): View
    {
        $category = Category::where('cateid', $id)->first();

        return view("admin.Categories-2.edit", compact('category'));
    }

    public function update(Request $req, $id)
    {
        $req->validate([
            'catename' => 'required|min:10|max:100|unique:categories,catename,' . $id . ',cateid',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'catename.required' => 'Tên loại sản phẩm không được để trống',
            'catename.min' => ':attribute có ít nhất :min ký tự',
            'catename.max' => ':attribute không vượt quá :max ký tự',
            'catename.unique' => ':attribute đã tồn tại trong hệ thống',
            'image.image' => 'Phải là file ảnh',
            'image.mimes' => 'Chỉ chấp nhận ảnh JPG, PNG, JPEG, WEBP',
            'image.max' => 'Ảnh không vượt quá 2MB'
        ], [
            'catename' => 'Tên loại sản phẩm/danh mục',
            'image' => 'Ảnh'
        ]);

        try {
            $category = Category::findOrFail($id);

            $data = [
                'catename' => $req->catename,
                'description' => $req->description,
            ];

            if ($req->hasFile('image')) {
                // Xóa ảnh cũ nếu có
                if ($category->image && \Storage::disk('public')->exists($category->image)) {
                    \Storage::disk('public')->delete($category->image);
                }

                $file = $req->file('image');
                $filename = 'cate_' . time() . '.' . $file->getClientOriginalExtension();
                $file->storeAs('images/categories', $filename, 'public');
                $data['image'] = 'images/categories/' . $filename;
            }

            $category->update($data);

            $message = 'Cập nhật thành công';
        } catch (Throwable $th) {
            $message = 'Cập nhật thất bại: ' . $th->getMessage();
        }

        return redirect()->route('cate2.edit', $id)->with('message', $message);
    }

    public function destroy($id): RedirectResponse
    {
        $message = null;
        try {
            $category = Category::findOrFail($id);

            // Xóa ảnh nếu có
            if ($category->image) {
                $path = public_path('storage/' . $category->image);
                if (file_exists($path)) {
                    unlink($path);
                }
            }

            $category->delete();

            $message = "Xóa thành công";
        } catch (Throwable $th) {
            $message = "Xóa thất bại: " . $th->getMessage();
        }

        return redirect()->route('cate2.index')->with('message', $message);
    }
}
