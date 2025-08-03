<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PaymentSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('hd4px_payments')->insert([
            [
                'order_id' => 1,
                'payment_id' => 'PAY123456',
                'amount' => 1398.00,
                'status' => 'completed',
                'method' => 'razorpay'
            ]
        ]);
    }
}
