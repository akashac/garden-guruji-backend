<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FaqSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('hd4px_faqs')->insert([
            [
                'product_id' => 1,
                'question'   => 'How often should I water the Peace Lily?',
                'answer'     => 'Water once the top inch of soil feels dry.'
            ],
            [
                'product_id' => 1,
                'question'   => 'Can I keep this plant in low light?',
                'answer'     => 'Peace Lilies tolerate low light but prefer bright indirect light.'
            ],
        ]);
    }
}
