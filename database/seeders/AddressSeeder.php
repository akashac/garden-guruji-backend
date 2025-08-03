<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AddressSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('hd4px_addresses')->insert([
            'user_id' => 1,
            'name' => 'Akash Chougale',
            'phone' => '9876543210',
            'email' => 'akash@example.com',
            'address_line1' => '123 Garden Street',
            'address_line2' => 'Near Central Park',
            'city' => 'Pune',
            'state' => 'Maharashtra',
            'postal_code' => '411001',
            'country' => 'India',
            'is_default' => true,
        ]);
    }
}
