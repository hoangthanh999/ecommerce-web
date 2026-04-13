<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Customer;

class OrderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $customerIds = Customer::pluck('customerid')->toArray();

        if (empty($customerIds)) {
            return; // Không có khách hàng nào để gán đơn hàng
        }

        $statuses = ['pending', 'confirmed', 'shipped', 'delivered', 'cancelled'];
        $paymentMethods = ['COD', 'bank_transfer', 'momo'];

        $orders = [];

        for ($i = 1; $i <= 10; $i++) {
            $orders[] = [
                'customerid' => $customerIds[array_rand($customerIds)],
                'order_date' => now()->subDays(rand(0, 30)),
                'status' => $statuses[array_rand($statuses)],
                'note' => fake()->boolean(50) ? fake()->sentence() : null,
                'total' => rand(100000, 1000000),
                'payment_method' => $paymentMethods[array_rand($paymentMethods)],
                'shipping_address' => fake()->address(),
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        DB::table('orders')->insert($orders);
    }
}
