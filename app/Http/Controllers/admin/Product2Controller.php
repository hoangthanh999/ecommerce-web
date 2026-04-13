<?php

namespace App\Http\Controllers\admin;

use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use Illuminate\View\View;
use Illuminate\Http\Request;
use App\Http\Requests\ProductRequest;
use App\Models\ProductImg;
use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;

use Throwable;

class Product2Controller extends Controller
{

    public function index5(Request $request)
    {
        $perpage = max(1, (int) ($request->perpage ?? 5));


        $list = Product::with([
            'category:cateid,catename',
            'brand:id,brandname',
            'images'
        ])->select('id', 'proname', 'price', 'cateid', 'brandid', 'image')
            ->paginate($perpage);


        return view('admin.products-2.index5', compact('list', 'perpage'));
    }

    public function create(): View
    {
        $categories = Category::select('cateid', 'catename')->get();
        $brands = Brand::select('id', 'brandname')->get();

        $product = new Product();

        return view('admin.products-2.create', compact('categories', 'brands', 'product'));
    }

    public function store(ProductRequest $req): RedirectResponse
    {
        $message = null;

        try {
            $data = $req->only(['proname', 'price', 'cateid', 'brandid', 'description']);
            $data['status'] = $req->status ?? 1;

            // Xử lý ảnh đại diện
            if ($req->hasFile('image')) {
                $file = $req->file('image');
                $originalName = $file->getClientOriginalName();
                $nameWithoutExt = pathinfo($originalName, PATHINFO_FILENAME);
                $ext = $file->getClientOriginalExtension();
                $slug = Str::slug($nameWithoutExt);
                $filename = $slug . '-' . time() . '.' . $ext;

                $file->storeAs('products', $filename, 'public');
                $data['image'] = $filename;
            }

            // Tạo sản phẩm
            $product = Product::create($data);

            // Xử lý các ảnh phụ
            if ($req->hasFile('images')) {
                foreach ($req->file('images') as $img) {
                    $originalName = $img->getClientOriginalName();
                    $nameWithoutExt = pathinfo($originalName, PATHINFO_FILENAME);
                    $ext = $img->getClientOriginalExtension();
                    $slug = Str::slug($nameWithoutExt);
                    $filename = $slug . '-' . time() . uniqid() . '.' . $ext;

                    $img->storeAs('products', $filename, 'public');

                    // Lưu vào bảng productimgs
                    $product->images()->create(['filename' => $filename]);
                }
            }

            $message = "Thêm sản phẩm thành công";
        } catch (Throwable $th) {
            $message = "Thêm sản phẩm thất bại: " . $th->getMessage();
        }

        return redirect()->route('product2.create')->withInput()->with('message', $message);
    }



    public function edit($id): View
    {
        $product = Product::findOrFail($id);
        $categories = Category::select('cateid', 'catename')->get();
        $brands = Brand::select('id', 'brandname')->get();

        return view('admin.products-2.edit', compact('product', 'categories', 'brands'));
    }

    public function update($id, ProductRequest $req): RedirectResponse
    {
        $message = null;

        try {
            $product = Product::findOrFail($id);
            $data = $req->only(['proname', 'price', 'cateid', 'brandid', 'description']);

            // Cập nhật ảnh đại diện
            if ($req->hasFile('image')) {
                // Xóa ảnh cũ nếu có
                if ($product->image) {
                    $oldImagePath = public_path('storage/products/' . $product->image);
                    if (file_exists($oldImagePath)) {
                        unlink($oldImagePath);
                    }
                }

                $file = $req->file('image');
                $originalName = $file->getClientOriginalName();
                $nameWithoutExt = pathinfo($originalName, PATHINFO_FILENAME);
                $ext = $file->getClientOriginalExtension();
                $slug = Str::slug($nameWithoutExt);
                $filename = $slug . '-' . time() . '.' . $ext;

                $file->storeAs('products', $filename, 'public');
                $data['image'] = $filename;
            }

            // Cập nhật thông tin sản phẩm
            $product->update($data);

            // Thêm ảnh phụ mới nếu có
            if ($req->hasFile('images')) {
                foreach ($req->file('images') as $img) {
                    $originalName = $img->getClientOriginalName();
                    $nameWithoutExt = pathinfo($originalName, PATHINFO_FILENAME);
                    $ext = $img->getClientOriginalExtension();
                    $slug = Str::slug($nameWithoutExt);
                    $filename = $slug . '-' . time() . uniqid() . '.' . $ext;

                    $img->storeAs('products', $filename, 'public');

                    // Lưu vào bảng productimgs
                    $product->images()->create(['filename' => $filename]);
                }
            }

            $message = "Cập nhật thành công";
        } catch (Throwable $th) {
            $message = "Cập nhật thất bại - Lỗi: " . $th->getMessage();
        }

        return redirect()->route('product2.edit', $id)->withInput()->with('message', $message);
    }




    public function delete($id): RedirectResponse
    {
        $message = null;
        try {
            $product = Product::findOrFail($id);
            if ($product->image) {
                $oldImagePath = public_path('storage/products/' . $product->image);
                if (file_exists($oldImagePath)) {
                    unlink($oldImagePath);
                }
            }
            foreach ($product->images as $img) {
                $imgPath = public_path('storage/products/' . $img->filename);
                if (file_exists($imgPath)) {
                    unlink($imgPath);
                }
                $img->delete();
            }

            $product->delete();
            $message = "Xóa sản phẩm thành công";
        } catch (Throwable $th) {
            $message = "Xóa sản phẩm thất bại: " . $th->getMessage();
        }

        return redirect()->route('product2.index5')->with('message', $message);
    }
}




///
