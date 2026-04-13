<?php


namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function search(Request $request)
    {
        $keyword = $request->input('keyword');

        $products = Product::where('proname', 'like', '%' . $keyword . '%')
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        return view('client.search', compact('products', 'keyword'));
    }
}
