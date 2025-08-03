<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class WishlistSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('hd4px_wishlists')->insert([
            'user_id' => 1,
            'product_id' => 1
        ]);
    }
}
