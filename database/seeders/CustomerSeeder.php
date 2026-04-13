<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class CustomerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('customers')->insert([
            [
                'fullname' => 'Nguyễn Văn A',
                'phone' => '0900000001',
                'email' => 'a@gmail.com',
                'address' => '123 Lê Lợi, Q1, HCM',
                'dob' => '1990-01-01',
                'gender' => 'male',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'fullname' => 'Trần Thị B',
                'phone' => '0900000002',
                'email' => 'b@gmail.com',
                'address' => '456 Trần Hưng Đạo, Q5, HCM',
                'dob' => '1992-02-02',
                'gender' => 'female',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'fullname' => 'Lê Văn C',
                'phone' => '0900000003',
                'email' => 'c@gmail.com',
                'address' => '789 Nguyễn Trãi, Q10, HCM',
                'dob' => '1988-03-03',
                'gender' => 'male',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'fullname' => 'Phạm Thị D',
                'phone' => '0900000004',
                'email' => 'd@gmail.com',
                'address' => '321 Điện Biên Phủ, Q3, HCM',
                'dob' => '1995-04-04',
                'gender' => 'female',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'fullname' => 'Đỗ Văn E',
                'phone' => '0900000005',
                'email' => 'e@gmail.com',
                'address' => '654 Hai Bà Trưng, Q1, HCM',
                'dob' => '1991-05-05',
                'gender' => 'male',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'fullname' => 'Ngô Thị F',
                'phone' => '0900000006',
                'email' => 'f@gmail.com',
                'address' => '987 Lý Thường Kiệt, Q11, HCM',
                'dob' => '1993-06-06',
                'gender' => 'female',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'fullname' => 'Huỳnh Văn G',
                'phone' => '0900000007',
                'email' => 'g@gmail.com',
                'address' => '159 Nguyễn Oanh, Gò Vấp, HCM',
                'dob' => '1989-07-07',
                'gender' => 'male',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'fullname' => 'Bùi Thị H',
                'phone' => '0900000008',
                'email' => 'h@gmail.com',
                'address' => '753 Phan Văn Trị, Bình Thạnh, HCM',
                'dob' => '1994-08-08',
                'gender' => 'female',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'fullname' => 'Võ Văn I',
                'phone' => '0900000009',
                'email' => 'i@gmail.com',
                'address' => '357 CMT8, Q10, HCM',
                'dob' => '1990-09-09',
                'gender' => 'male',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'fullname' => 'Dương Thị K',
                'phone' => '0900000010',
                'email' => 'k@gmail.com',
                'address' => '951 Nguyễn Văn Linh, Q7, HCM',
                'dob' => '1996-10-10',
                'gender' => 'female',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
