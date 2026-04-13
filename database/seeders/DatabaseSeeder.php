<?php

namespace Database\Seeders;


use Database\Seeders\BrandsTableSeeder;
use Database\Seeders\CategoriesTableSeeder;
use Database\Seeders\ProductsTableSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Database\Seeder;
use Database\Seeders\OrderSeeder;
use Database\Seeders\CustomerSeeder;
use Database\Seeders\OrderItemSeeder;

class DatabaseSeeder extends Seeder
{

    public function run(): void
    {
        $this->call([
            CategoriesTableSeeder::class,
            BrandsTableSeeder::class,
            ProductsTableSeeder::class,
           
            UserSeeder::class,
            CustomerSeeder::class,
            OrderSeeder::class,

            OrderItemSeeder::class,
        ]);
    }
}
