<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {

        $this->call([
            RoleSeeder::class,
            UserSeeder::class,
            AddressSeeder::class,
            CategorieSeeder::class,
            ProductSeeder::class,
            WishlistSeeder::class,
            CartSeeder::class,
            CartItemSeeder::class,
            OrderSeeder::class,
            OrderItemSeeder::class,
            PaymentSeeder::class,
            CouponSeeder::class,
            EnquirieSeeder::class,
            FaqSeeder::class,
            ReviewSeeder::class,
            SettingSeeder::class,
        ]);
    }
}
