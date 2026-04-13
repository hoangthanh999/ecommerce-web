<?php
// app/Http/Controllers/Client/CategoryController.php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function show(Request $request, $cateid)
    {
        // Lấy danh mục
        $category = Category::withCount('products')->findOrFail($cateid);

        // Lấy sản phẩm của danh mục, phân trang 12/sp
        $products = $category
            ->products()
            ->orderByDesc('created_at')
            ->paginate(12)
            ->appends(['cateid' => $cateid]);

        return view('client.category.index', compact('category', 'products'));
    }
}
