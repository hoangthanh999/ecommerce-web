<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\Banner;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // Lấy banner đang active, sắp xếp theo thứ tự hiển thị
        $banners = Banner::where('is_active', true)
            ->orderBy('order')
            ->get();

        // Lấy tất cả danh mục
        $categories = Category::orderBy('catename')->get();

        // Lấy 8 sản phẩm mới nhất
        $products = Product::latest()->take(8)->get();

        return view('client.home', compact('banners', 'categories', 'products'));
    }
}
