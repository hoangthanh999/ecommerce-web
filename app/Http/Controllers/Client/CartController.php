<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    // 1) Show giỏ hàng
    public function index()
    {
        $cart = Session::get('cart', []);
        $total = array_sum(array_column($cart, 'subtotal'));
        return view('client.cart.index', compact('cart', 'total'));
    }

    // 2) Thêm sản phẩm vào giỏ
    public function add(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $cart = Session::get('cart', []);

        if (isset($cart[$id])) {
            $cart[$id]['quantity']++;
            $cart[$id]['subtotal'] = $cart[$id]['quantity'] * $cart[$id]['price'];
        } else {
            $cart[$id] = [
                'id'       => $product->id,
                'name'     => $product->proname,
                'price'    => $product->price,
                'quantity' => 1,
                'subtotal' => $product->price,
            ];
        }

        Session::put('cart', $cart);
        return back()->with('success', 'Đã thêm vào giỏ hàng thành công!');
    }

    // 3) Cập nhật số lượng
    public function update(Request $request, $id)
    {
        $qty = max(1, (int)$request->input('quantity', 1));
        $cart = Session::get('cart', []);
        if (isset($cart[$id])) {
            $cart[$id]['quantity'] = $qty;
            $cart[$id]['subtotal'] = $qty * $cart[$id]['price'];
            Session::put('cart', $cart);
        }
        return back()->with('success', 'Cập nhật giỏ hàng thành công!');
    }

    // 4) Xóa 1 item
    public function remove($id)
    {
        $cart = Session::get('cart', []);
        if (isset($cart[$id])) {
            unset($cart[$id]);
            Session::put('cart', $cart);
        }
        return back()->with('success', 'Đã xóa sản phẩm khỏi giỏ!');
    }

    // 5) Checkout: tạo Customer (nếu chưa tồn tại) và Order + OrderItems
    public function checkout(Request $request)
    {
        $request->validate([
            'fullname' => 'required|string|max:255',
            'phone'    => 'required|string|max:20',
            'email'    => 'required|email|max:255',
            'address'  => 'required|string',
        ]);

        $cart = Session::get('cart', []);
        if (empty($cart)) {
            return back()->withErrors('Giỏ hàng đang trống!');
        }

        DB::transaction(function () use ($request, $cart) {
            // 5.1: Tạo hoặc lấy customer
            $customer = Customer::firstOrCreate(
                ['email' => $request->email],
                [
                    'fullname' => $request->fullname,
                    'phone'    => $request->phone,
                    'address'  => $request->address,
                ]
            );

            // 5.2: Tạo order
            $total = array_sum(array_column($cart, 'subtotal'));
            $order = Order::create([
                'customerid'       => $customer->customerid,
                'order_date'       => now(),
                'status'           => 'pending',
                'note'             => null,
                'total'            => $total,
                'payment_method'   => 'COD',
                'shipping_address' => $request->address,
            ]);

            // 5.3: Tạo order items
            foreach ($cart as $item) {
                OrderItem::create([
                    'order_id'    => $order->id,
                    'product_id'  => $item['id'],
                    'quantity'    => $item['quantity'],
                    'price'       => $item['price'],
                    'total_price' => $item['subtotal'],
                ]);
            }
        });

        // 5.4: Clear session cart
        Session::forget('cart');

        return redirect()->route('client.home')
            ->with('success', 'Đặt hàng thành công! Chúng tôi sẽ liên hệ bạn sớm.');
    }
}
