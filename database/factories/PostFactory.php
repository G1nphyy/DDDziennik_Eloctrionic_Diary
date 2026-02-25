<?php

namespace Database\Factories;

use App\Models\Schools;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Post>
 */
class PostFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(6),
            'content' => fake()->paragraphs(fake()->numberBetween(2, 6), true),
            'user_id' => User::query()->inRandomOrder()->value('id') ?? 1,
            'school_id' => Schools::query()->inRandomOrder()->value('id') ?? 1,
            'image_url' => fake()->imageUrl(1280, 720, 'education', true),
        ];
    }
}
