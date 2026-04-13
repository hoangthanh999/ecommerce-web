<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Arr;
use App\Models\Order;

class OrderItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Lấy danh sách id hiện có trong bảng orders
        $orderIds = Order::pluck('id')->toArray();

        if (empty($orderIds)) {
            return;
        }

        // Danh sách sản phẩm mẫu
        $sampleProducts = [
            ['product_id' => 1, 'price' => 100000],
            ['product_id' => 2, 'price' => 250000],
            ['product_id' => 3, 'price' => 175000],
            ['product_id' => 4, 'price' => 95000],
            ['product_id' => 5, 'price' => 310000],
        ];

        $orderItems = [];

        for ($i = 1; $i <= 10; $i++) {
            $product = Arr::random($sampleProducts);
            $quantity = rand(1, 5);
            $price = $product['price'];

            $orderItems[] = [
                'order_id' => Arr::random($orderIds),
                'product_id' => $product['product_id'],
                'quantity' => $quantity,
                'price' => $price,
                'total_price' => $price * $quantity,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        DB::table('order_items')->insert($orderItems);
    }
}
