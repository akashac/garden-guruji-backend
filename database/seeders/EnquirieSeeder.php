<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EnquirieSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('hd4px_enquiries')->insert([
            [
                'name' => 'Visitor',
                'email' => 'visitor@example.com',
                'subject' => 'Product Query',
                'message' => 'Do you ship to Bangalore?'
            ]
        ]);
    }
}
