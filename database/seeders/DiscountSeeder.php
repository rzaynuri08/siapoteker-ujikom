<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Discount;
use Carbon\Carbon;

class DiscountSeeder extends Seeder
{
    public function run(): void
    {
        $discounts = [
            ['name' => 'Diskon Spesial Imlek', 'description' => 'Diskon untuk perayaan Imlek', 'code' => 'IMLEK20', 'discount_percent' => 20, 'max_discount_amount' => 100000, 'max_usage' => 100, 'start_date' => Carbon::now(), 'end_date' => Carbon::now()->addDays(7), 'is_active' => true],
            ['name' => 'Diskon Member Baru', 'description' => 'Diskon khusus member baru', 'code' => 'MEMBER10', 'discount_percent' => 10, 'max_discount_amount' => 50000, 'max_usage' => 500, 'start_date' => Carbon::now(), 'end_date' => Carbon::now()->addDays(30), 'is_active' => true],
            ['name' => 'Diskon Flash Sale', 'description' => 'Diskon terbatas waktu', 'code' => 'FLASH15', 'discount_percent' => 15, 'max_discount_amount' => 75000, 'max_usage' => 200, 'start_date' => Carbon::now()->subDays(5), 'end_date' => Carbon::now()->addDays(5), 'is_active' => true],
            ['name' => 'Diskon Pembelian Paket', 'description' => 'Diskon untuk pembelian paket hemat', 'code' => 'PAKET25', 'discount_percent' => 25, 'max_discount_amount' => 150000, 'max_usage' => 50, 'start_date' => Carbon::now(), 'end_date' => Carbon::now()->addDays(15), 'is_active' => true],
        ];

        foreach ($discounts as $discount) {
            Discount::create($discount);
        }
    }
}
