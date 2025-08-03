<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CouponSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('hd4px_coupons')->insert([
            'code' => 'WELCOME10',
            'type' => 'percent',
            'value' => 10,
            'min_cart_value' => 500,
            'usage_limit' => 100,
            'used' => 0,
            'start_date' => now(),
            'end_date' => now()->addMonth(),
            'is_active' => true,
        ]);
    }
}
