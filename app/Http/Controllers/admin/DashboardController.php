<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Order;
use App\Models\Customer;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'totalProducts'   => Product::count(),
            'totalOrders'     => Order::count(),
            'totalCustomers'  => Customer::count(),
            'latestProducts'  => Product::latest()->take(5)->get(),
            'latestOrders'    => Order::with('customer')->latest('order_date')->take(5)->get(),
        ]);
    }
}
