<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ThreadFactory extends Factory
{
    protected $model = \App\Models\Thread::class;

    public function definition(): array
    {
        return [
            'category_id' => \App\Models\Category::factory(),
            'title' => fake()->sentence(rand(5, 12)),
            'body' => fake()->paragraphs(rand(2, 5), true),
            'device_uuid' => (string) Str::uuid(),
            'is_pinned' => false,
            'pinned_at' => null,
            'views_count' => fake()->numberBetween(0, 1000),
            'replies_count' => 0,
        ];
    }

    public function pinned(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_pinned' => true,
            'pinned_at' => now(),
        ]);
    }
}
