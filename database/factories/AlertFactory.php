<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Alert>
 */
class AlertFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => \App\Models\User::factory(),
            'type' => fake()->randomElement(['currency', 'stock', 'crypto']),
            'symbol' => fake()->randomElement(['USD', 'EUR', 'BTC', 'ETH', 'AAPL', 'TSLA']),
            'target_value' => fake()->randomFloat(2, 10, 100000),
        ];
    }
}
