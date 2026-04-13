<?php


namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductDetailController extends Controller
{
    public function show($id)
    {
        $product = Product::with(['category', 'brand', 'images'])->findOrFail($id);

        // Tìm các sản phẩm liên quan cùng danh mục (loại trừ sản phẩm hiện tại)
        $relatedProducts = Product::where('cateid', $product->cateid)
            ->where('id', '!=', $product->id)
            ->latest()
            ->take(4) // Giới hạn 4 sản phẩm
            ->get();

        return view('client.product-detail', compact('product', 'relatedProducts'));
    }
}
