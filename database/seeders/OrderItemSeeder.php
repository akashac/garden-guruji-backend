<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OrderItemSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('hd4px_order_items')->insert([
            ['order_id' => 1, 'product_id' => 1, 'price' => 699.00, 'quantity' => 2]
        ]);
    }
}
