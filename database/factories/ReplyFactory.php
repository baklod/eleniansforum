<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ReplyFactory extends Factory
{
    protected $model = \App\Models\Reply::class;

    public function definition(): array
    {
        return [
            'thread_id' => \App\Models\Thread::factory(),
            'body' => fake()->paragraphs(rand(1, 3), true),
            'device_uuid' => (string) Str::uuid(),
        ];
    }
}
