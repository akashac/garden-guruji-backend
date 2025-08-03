<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ReviewSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('hd4px_reviews')->insert([
            [
                'user_id' => 1,
                'product_id' => 1,
                'rating' => 5,
                'comment' => 'Great plant!'
            ]
        ]);
    }
}
