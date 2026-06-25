<?php
// database/factories/ReviewFactory.php

namespace Database\Factories;

use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ReviewFactory extends Factory
{
    public function definition(): array
    {
        $rating = $this->weightedRating();

        return [
            'user_id'    => User::query()->inRandomOrder()->value('id'),
            'product_id' => Product::query()->inRandomOrder()->value('id'),
            'rating'     => $rating,
            'comment'    => $this->commentForRating($rating),
        ];
    }

    /**
     * Distribusi rating realistis:
     * 40% bintang 5, 30% bintang 4, 20% bintang 3, 10% bintang 1-2
     */
    private function weightedRating(): int
    {
        $weighted = [
            5, 5, 5, 5,                            // 40% → rating 5
            4, 4, 4,                               // 30% → rating 4
            3, 3,                                  // 20% → rating 3
            $this->faker->randomElement([1, 2]),   // 10% → rating 1 atau 2
        ];

        return $this->faker->randomElement($weighted);
    }

    private function commentForRating(int $rating): ?string
    {
        // 20% review tanpa komentar (hanya rating saja)
        if ($this->faker->boolean(20)) {
            return null;
        }

        return match (true) {
            $rating >= 4 => $this->faker->randomElement([
                'Produk sangat bagus, sesuai ekspektasi!',
                'Pengiriman cepat, kualitas mantap.',
                'Puas banget belanja di sini, recommended!',
                $this->faker->sentence(),
            ]),
            $rating === 3 => $this->faker->randomElement([
                'Produk standar, sesuai harga.',
                'Cukup baik tapi ada yang bisa ditingkatkan.',
                $this->faker->sentence(),
            ]),
            default => $this->faker->randomElement([
                'Kurang sesuai dengan deskripsi.',
                'Kualitas mengecewakan, pengiriman juga lama.',
                $this->faker->sentence(),
            ]),
        };
    }

    // State opsional kalau butuh rating pasti tertentu
    public function rating(int $value): static
    {
        return $this->state(fn () => [
            'rating'  => $value,
            'comment' => $this->commentForRating($value),
        ]);
    }
}
