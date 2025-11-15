<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\News>
 */
class NewsFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $url = fake()->unique()->url();

        return [
            'title' => fake()->sentence(),
            'author' => fake()->name(),
            'content' => fake()->paragraph(3),
            'description' => fake()->paragraph(),
            'url' => $url,
            'url_hash' => hash('sha256', $url),
            'source' => fake()->company(),
            'source_id' => fake()->slug(),
            'category' => fake()->randomElement(config('news.categories', ['business'])),
            'image' => fake()->imageUrl(),
            'published_at' => fake()->dateTimeBetween('-1 month', 'now'),
        ];
    }
}
