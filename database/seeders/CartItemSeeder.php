<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CartItemSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('hd4px_cart_items')->insert([
            ['cart_id' => 1, 'product_id' => 1, 'quantity' => 2]
        ]);
    }
}
