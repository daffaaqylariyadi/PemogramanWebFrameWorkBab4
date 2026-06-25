<?php
// database/factories/CouponFactory.php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class CouponFactory extends Factory
{
    public function definition(): array
    {
        $type  = $this->faker->randomElement(['percent', 'fixed']);
        $value = $type === 'percent'
            ? $this->faker->randomElement([5, 10, 15, 20, 25])
            : $this->faker->randomElement([10000, 20000, 25000, 50000]);

        $usageLimit = $this->faker->randomElement([null, 50, 100, 200, 500]);
        $usedCount  = $usageLimit ? $this->faker->numberBetween(0, $usageLimit) : 0;

        return [
            'code'           => strtoupper(Str::random(4)) . '-' . $this->faker->numberBetween(10, 99),
            'discount_type'  => $type,
            'discount_value' => $value,
            'min_order'      => $this->faker->randomElement([0, 50000, 100000, 200000]),
            'expires_at'     => $this->faker->dateTimeBetween('-2 months', '+3 months'),
            'usage_limit'    => $usageLimit,
            'used_count'     => $usedCount,
        ];
    }

    // State: kupon dipastikan masih aktif
    public function active(): static
    {
        return $this->state(fn () => [
            'expires_at'  => $this->faker->dateTimeBetween('now', '+2 months'),
            'usage_limit' => 100,
            'used_count'  => $this->faker->numberBetween(0, 60),
        ]);
    }

    // State: kupon dipastikan sudah kadaluarsa
    public function expired(): static
    {
        return $this->state(fn () => [
            'expires_at'  => $this->faker->dateTimeBetween('-3 months', '-1 day'),
            'usage_limit' => 100,
            'used_count'  => $this->faker->numberBetween(0, 100),
        ]);
    }
}
