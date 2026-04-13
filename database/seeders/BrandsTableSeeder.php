<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BrandsTableSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('brands')->insert([
            [
                'brandname' => 'Apple',
                'image' => 'images/brands/apple.png',
                'description' => 'Apple Inc. is an American multinational technology company headquartered in Cupertino, California.',
            ],
            [
                'brandname' => 'Samsung',
                'image' => 'images/brands/samsung.png',
                'description' => 'Samsung Electronics is a South Korean multinational electronics company headquartered in Suwon, South Korea.',
            ],
            [
                'brandname' => 'Xiaomi',
                'image' => 'images/brands/xiaomi.png',
                'description' => 'Xiaomi Corporation is a Chinese electronics company founded in April 2010, headquartered in Beijing.',
            ],
            [
                'brandname' => 'Oppo',
                'image' => 'images/brands/oppo.png',
                'description' => 'OPPO is a Chinese consumer electronics and mobile communications company headquartered in Dongguan, Guangdong.',
            ],
            [
                'brandname' => 'Vivo',
                'image' => 'images/brands/vivo.png',
                'description' => 'Vivo is a Chinese technology company owned by BBK Electronics that designs and manufactures smartphones and accessories.',
            ],
            [
                'brandname' => 'Sony',
                'image' => 'images/brands/sony.png',
                'description' => 'Sony Corporation is a Japanese multinational conglomerate corporation headquartered in Kōnan, Minato, Tokyo.',
            ],
            [
                'brandname' => 'Nokia',
                'image' => 'images/brands/nokia.png',
                'description' => 'Nokia is a Finnish multinational telecommunications, information technology, and consumer electronics corporation.',
            ],
            [
                'brandname' => 'Realme',
                'image' => 'images/brands/realme.png',
                'description' => 'Realme is a Chinese consumer electronics manufacturer headquartered in Shenzhen, founded in 2018.',
            ],
            [
                'brandname' => 'Asus',
                'image' => 'images/brands/asus.png',
                'description' => 'ASUSTeK Computer Inc. is a Taiwanese multinational computer and phone hardware and electronics company.',
            ],
            [
                'brandname' => 'Lenovo',
                'image' => 'images/brands/lenovo.png',
                'description' => 'Lenovo is a Chinese multinational technology company that designs, manufactures, and sells consumer electronics.',
            ],
            [
                'brandname' => 'OnePlus',
                'image' => 'images/brands/oneplus.jpg',
                'description' => 'OnePlus is a Chinese consumer electronics manufacturer headquartered in Shenzhen, known for flagship smartphones.',
            ],
        ]);
    }
}
