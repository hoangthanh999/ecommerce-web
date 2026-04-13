<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategoriesTableSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('categories')->insert([
            ['catename' => 'Điện thoại', 'description' => 'Danh mục điện thoại di động', 'image' => 'images/categories/phone.png'],
            ['catename' => 'Laptop', 'description' => 'Danh mục máy tính xách tay', 'image' => 'images/categories/laptop.jpg'],
            ['catename' => 'Phụ kiện', 'description' => 'Tai nghe, sạc, dây cáp...', 'image' => 'images/categories/accessories.jpg'],
            ['catename' => 'Máy tính bảng', 'description' => 'iPad, Galaxy Tab...', 'image' => 'images/categories/tablet.jpg'],
            ['catename' => 'Đồng hồ thông minh', 'description' => 'Smartwatch các loại', 'image' => 'images/categories/smartwatch.jpg'],
            ['catename' => 'Màn hình', 'description' => 'Màn hình máy tính, gaming', 'image' => 'images/categories/monitor.jpg'],
            ['catename' => 'Thiết bị mạng', 'description' => 'Router, modem, switch...', 'image' => 'images/categories/network.jpg'],
            ['catename' => 'Camera giám sát', 'description' => 'Camera an ninh, IP', 'image' => 'images/categories/camera.jpg'],
            ['catename' => 'Máy in', 'description' => 'In laser, phun, photo...', 'image' => 'images/categories/printer.jpg'],
            ['catename' => 'Gaming gear', 'description' => 'Chuột, bàn phím, tay cầm...', 'image' => 'images/categories/gaming.jpg'],
            ['catename' => 'Lưu trữ', 'description' => 'Ổ cứng, USB, thẻ nhớ...', 'image' => 'images/categories/storage.jpg'],
        ]);
    }
}
