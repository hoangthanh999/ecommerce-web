<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BannerSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('banners')->insert([
            [
                'title' => 'Mừng Khai Trương',
                'subtitle' => 'Giảm 20% toàn bộ sản phẩm',
                'image' => 'uploads/banners/banner1.jpg',
                'link' => '/collections/all',
                'position' => 'home_top',
                'order' => 1,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Giảm giá Sốc Cuối Tuần',
                'subtitle' => 'Chỉ từ 99.000đ',
                'image' => 'uploads/banners/banner2.jpg',
                'link' => '/deals/weekend',
                'position' => 'home_top',
                'order' => 2,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Miễn Phí Vận Chuyển',
                'subtitle' => 'Cho đơn hàng từ 500K',
                'image' => 'uploads/banners/banner3.jpg',
                'link' => '/shipping',
                'position' => 'sidebar',
                'order' => 1,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Bộ sưu tập mới',
                'subtitle' => 'Xuân Hè 2025',
                'image' => 'uploads/banners/banner4.jpg',
                'link' => '/collections/spring-summer',
                'position' => 'home_bottom',
                'order' => 1,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Quà tặng cho người thân',
                'subtitle' => 'Tặng phẩm từ 199K',
                'image' => 'uploads/banners/banner5.jpg',
                'link' => '/gifts',
                'position' => 'sidebar',
                'order' => 2,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
