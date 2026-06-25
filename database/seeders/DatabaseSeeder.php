<?php
// database/seeders/DatabaseSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            CategorySeeder::class,
            AdminUserSeeder::class,
            UserSeeder::class,
            ProductSeeder::class,
            OrderSeeder::class,
            ReviewSeeder::class,   // butuh User & Product sudah ada
            CouponSeeder::class,   // independen, bisa kapan saja
        ]);
    }
}
