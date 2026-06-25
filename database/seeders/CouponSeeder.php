<?php
// database/seeders/CouponSeeder.php

namespace Database\Seeders;

use App\Models\Coupon;
use Illuminate\Database\Seeder;

class CouponSeeder extends Seeder
{
    public function run(): void
    {
        Coupon::factory()->count(15)->active()->create();
        Coupon::factory()->count(10)->expired()->create();

        $this->command->info('✅ 25 kupon berhasil dibuat (15 aktif, 10 kadaluarsa).');
    }
}
