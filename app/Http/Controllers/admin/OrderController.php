<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Customer;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $perpage = (int) $request->input('perpage', 5);

        $orders = Order::with([
            'customer',
            'orderItems.product'   // eager‐load luôn product trong mỗi order item
        ])
            ->orderByDesc('order_date')
            ->paginate($perpage);

        return view('admin.orders.index', compact('orders', 'perpage'));
    }


    public function create()
    {
        $customers = Customer::orderBy('fullname')->get();
        $products  = Product::orderBy('proname')->get();
        return view('admin.orders.create', compact('customers', 'products'));
    }

    public function store(Request $request)
    {
        // 1. Validation chung (chưa validate new_* nếu không tạo mới)
        $request->validate([
            'customer_id'      => 'required',
            'order_date'       => 'required|date',
            'payment_method'   => 'required|string',
            'shipping_address' => 'required|string',
            'products'         => 'required|array|min:1',
            'products.*.id'    => 'required|exists:products,id',
            'products.*.qty'   => 'required|integer|min:1',
        ]);

        // 2. Nếu tạo khách mới
        if ($request->customer_id === 'new') {
            $dataNew = $request->validate([
                'new_fullname' => 'required|string|max:255',
                'new_email'    => 'nullable|email|max:255',
                'new_phone'    => 'nullable|string|max:20',
                'new_address'  => 'nullable|string|max:500',
            ]);
            $customer = Customer::create([
                'fullname' => $dataNew['new_fullname'],
                'email'    => $dataNew['new_email']  ?? null,
                'phone'    => $dataNew['new_phone']  ?? null,
                'address'  => $dataNew['new_address'] ?? null,
            ]);
            $customerId = $customer->customerid;
        } else {
            // 3. Nếu chọn khách đã có
            $request->validate([
                'customer_id' => 'exists:customers,customerid',
            ]);
            $customerId = $request->customer_id;
        }

        // 4. Tạo Order và OrderItems trong Transaction
        DB::transaction(function () use ($request, $customerId) {
            $order = Order::create([
                'customerid'       => $customerId,
                'order_date'       => $request->order_date,
                'status'           => 'pending',
                'note'             => $request->note        ?? null,
                'payment_method'   => $request->payment_method,
                'shipping_address' => $request->shipping_address,
                'total'            => 0, // tính sau
            ]);

            $total = 0;
            foreach ($request->products as $item) {
                $product   = Product::findOrFail($item['id']);
                $lineTotal = $product->price * $item['qty'];

                $order->orderItems()->create([
                    'product_id'  => $product->id,
                    'quantity'    => $item['qty'],
                    'price'       => $product->price,
                    'total_price' => $lineTotal,
                ]);

                $total += $lineTotal;
            }

            // Cập nhật tổng tiền
            $order->update(['total' => $total]);
        });

        return redirect()
            ->route('admin.orders.index')
            ->with('success', 'Tạo đơn hàng thành công!');
    }

    public function edit($id)
    {
        $order = Order::findOrFail($id);
        $customers = Customer::all();
        return view('admin.orders.edit', compact('order', 'customers'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'customerid' => 'required|exists:customers,customerid',
            'order_date' => 'required|date',
            'status' => 'required',
            'note' => 'nullable|string',
            'total' => 'required|numeric',
            'payment_method' => 'nullable|string',
            'shipping_address' => 'nullable|string',
        ]);

        $order = Order::findOrFail($id);
        $order->update($validated);

        return redirect()->route('admin.orders.index')->with('success', 'Đã cập nhật đơn hàng.');
    }

    public function destroy($id)
    {
        Order::destroy($id);
        return back()->with('success', 'Đã xóa đơn hàng.');
    }
}
