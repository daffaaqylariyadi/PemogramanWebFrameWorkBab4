<?php
// database/seeders/ReviewSeeder.php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;

class ReviewSeeder extends Seeder
{
    public function run(): void
    {
        if (Product::count() === 0 || User::count() === 0) {
            $this->command->warn('Tidak ada produk/user! Jalankan UserSeeder & ProductSeeder terlebih dahulu.');
            return;
        }

        $this->command->info('Membuat 300 review...');
        $bar = $this->command->getOutput()->createProgressBar(300);
        $bar->start();

        // Buat dalam chunk agar memori terkontrol (pola sama seperti OrderSeeder di modul)
        collect(range(1, 30))->each(function () use ($bar) {
            Review::factory()->count(10)->create();
            $bar->advance(10);
        });

        $bar->finish();
        $this->command->newLine();
        $this->command->info('✅ Review berhasil dibuat: ' . Review::count());
    }
}
