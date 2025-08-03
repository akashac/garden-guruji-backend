<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('hd4px_orders')->insert([
            [
                'user_id' => 1,
                'order_number' => 'ORD123456',
                'status' => 'pending',
                'payment_method' => 'cod',
                'total_amount' => 1398.00,
                'shipping_address' => 1
            ]
        ]);
    }
}
