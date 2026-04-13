<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductsTableSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            // Điện thoại
            ['proname' => 'iPhone 15 Pro Max', 'price' => 36990000, 'description' => 'Điện thoại flagship mới nhất của Apple', 'cateid' => 1, 'brandid' => 1, 'status' => 1, 'image' => 'iphone-15-pro-max.jpg'],
            ['proname' => 'Samsung Galaxy S24 Ultra', 'price' => 30990000, 'description' => 'Smartphone cao cấp với camera 200MP', 'cateid' => 1, 'brandid' => 2, 'status' => 0, 'image' => 'galaxy-s24-ultra.jpg'],
            ['proname' => 'Xiaomi Redmi Note 13', 'price' => 5490000, 'description' => 'Điện thoại tầm trung, pin khủng', 'cateid' => 1, 'brandid' => 3, 'status' => 1, 'image' => 'redmi-note-13.jpg'],
            ['proname' => 'iPhone SE 2022', 'price' => 11990000, 'description' => 'Điện thoại nhỏ gọn, chip A15 Bionic', 'cateid' => 1, 'brandid' => 1, 'status' => 1, 'image' => 'iphone-se-2022.jpg'],
            ['proname' => 'OnePlus Nord CE 3', 'price' => 7990000, 'description' => 'Điện thoại giá rẻ, hiệu năng tốt', 'cateid' => 1, 'brandid' => 11, 'status' => 1, 'image' => 'oneplus-nord-ce-3.jpg'],
            ['proname' => 'Samsung Galaxy A55', 'price' => 9990000, 'description' => 'Smartphone tầm trung mới ra mắt', 'cateid' => 1, 'brandid' => 2, 'status' => 1, 'image' => 'galaxy-a55.jpg'],
            ['proname' => 'Oppo Reno11 Pro', 'price' => 13990000, 'description' => 'Camera đẹp, sạc siêu nhanh', 'cateid' => 1, 'brandid' => 4, 'status' => 1, 'image' => 'oppo-reno11-pro.jpg'],
            ['proname' => 'Vivo X90 Pro', 'price' => 19990000, 'description' => 'Điện thoại cao cấp với camera Zeiss', 'cateid' => 1, 'brandid' => 5, 'status' => 1, 'image' => 'vivo-x90-pro.jpg'],
            ['proname' => 'Google Pixel 8 Pro', 'price' => 24990000, 'description' => 'Camera AI, Android thuần', 'cateid' => 1, 'brandid' => null, 'status' => 1, 'image' => 'google-pixel-8-pro.jpg'],
            ['proname' => 'Xiaomi 14 Ultra', 'price' => 28990000, 'description' => 'Điện thoại cao cấp với Leica camera', 'cateid' => 1, 'brandid' => 3, 'status' => 1, 'image' => 'xiaomi-14-ultra.jpg'],

            // Laptop
            ['proname' => 'MacBook Pro M3 14 inch', 'price' => 52990000, 'description' => 'Laptop mạnh mẽ dành cho lập trình và đồ họa', 'cateid' => 2, 'brandid' => 1, 'status' => 1, 'image' => 'macbook-pro-m3.jpg'],
            ['proname' => 'Dell Inspiron 15', 'price' => 19990000, 'description' => 'Laptop văn phòng với hiệu năng ổn định', 'cateid' => 2, 'brandid' => null, 'status' => 1, 'image' => 'dell-inspiron-15.jpg'],
            ['proname' => 'ASUS ZenBook 14', 'price' => 24990000, 'description' => 'Laptop mỏng nhẹ, pin trâu', 'cateid' => 2, 'brandid' => 9, 'status' => 1, 'image' => 'asus-zenbook-14.jpg'],
            ['proname' => 'Dell XPS 13 Plus', 'price' => 36990000, 'description' => 'Laptop siêu mỏng, hiệu năng cao', 'cateid' => 2, 'brandid' => null, 'status' => 1, 'image' => 'dell-xps-13-plus.jpg'],
            ['proname' => 'ASUS ROG Strix G16', 'price' => 42990000, 'description' => 'Laptop gaming với cấu hình khủng', 'cateid' => 2, 'brandid' => 9, 'status' => 1, 'image' => 'asus-rog-strix-g16.jpg'],
            ['proname' => 'HP Envy 16', 'price' => 31990000, 'description' => 'Laptop mỏng nhẹ, màn hình OLED', 'cateid' => 2, 'brandid' => null, 'status' => 1, 'image' => 'hp-envy-16.jpg'],
            ['proname' => 'Lenovo Legion 5 Pro', 'price' => 34990000, 'description' => 'Gaming laptop hiệu năng ổn định', 'cateid' => 2, 'brandid' => 10, 'status' => 0, 'image' => 'lenovo-legion-5-pro.jpg'],
            ['proname' => 'Acer Aspire 5', 'price' => 14990000, 'description' => 'Laptop văn phòng phổ thông', 'cateid' => 2, 'brandid' => null, 'status' => 1, 'image' => 'acer-aspire-5.jpg'],

            // Phụ kiện
            ['proname' => 'AirPods Pro 2', 'price' => 5490000, 'description' => 'Tai nghe chống ồn chủ động của Apple', 'cateid' => 3, 'brandid' => 1, 'status' => 1, 'image' => 'airpods-pro-2.jpg'],
            ['proname' => 'Sony WH-1000XM5', 'price' => 8990000, 'description' => 'Tai nghe over-ear chống ồn tốt nhất', 'cateid' => 3, 'brandid' => 6, 'status' => 1, 'image' => 'sony-wh-1000xm5.jpg'],
            ['proname' => 'Bose QuietComfort 45', 'price' => 10990000, 'description' => 'Tai nghe chống ồn cao cấp', 'cateid' => 3, 'brandid' => null, 'status' => 1, 'image' => 'bose-quietcomfort-45.jpg'],
            ['proname' => 'JBL Flip 6', 'price' => 2990000, 'description' => 'Loa bluetooth di động chống nước', 'cateid' => 3, 'brandid' => null, 'status' => 1, 'image' => 'jbl-flip-6.jpg'],
            ['proname' => 'Anker Soundcore Motion+', 'price' => 1990000, 'description' => 'Loa bluetooth với âm thanh mạnh mẽ', 'cateid' => 3, 'brandid' => null, 'status' => 1, 'image' => 'anker-soundcore-motion-plus.jpg'],
            ['proname' => 'Apple Magic Mouse', 'price' => 2290000, 'description' => 'Chuột không dây thiết kế tinh tế', 'cateid' => 3, 'brandid' => 1, 'status' => 1, 'image' => 'apple-magic-mouse.jpg'],
            ['proname' => 'Logitech MX Master 3', 'price' => 1990000, 'description' => 'Chuột không dây chuyên nghiệp', 'cateid' => 3, 'brandid' => null, 'status' => 1, 'image' => 'logitech-mx-master-3.jpg'],
            ['proname' => 'Razer DeathAdder V2', 'price' => 1590000, 'description' => 'Chuột gaming với cảm biến chính xác', 'cateid' => 3, 'brandid' => null, 'status' => 1, 'image' => 'razer-deathadder-v2.jpg'],
            ['proname' => 'Logitech MX Master 3S', 'price' => 2790000, 'description' => 'Chuột chuyên nghiệp cho công việc', 'cateid' => 3, 'brandid' => null, 'status' => 1, 'image' => 'logitech-mx-master-3s.jpg'],
        ];

        foreach ($products as &$product) {
            $createdAt = now()->subDays(rand(1, 30));
            $updatedAt = (clone $createdAt)->addHours(rand(1, 48));

            $product['created_at'] = $createdAt;
            $product['updated_at'] = $updatedAt;
        }

        DB::table('products')->insert($products);
    }
}
