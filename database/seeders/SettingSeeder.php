<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('hd4px_settings')->insert([
            [
                'key' => 'site_name',
                'value' => 'Garden Guruji'
            ]
        ]);
    }
}
