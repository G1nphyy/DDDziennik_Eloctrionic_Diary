<?php

namespace Database\Factories;

use App\Models\Schools;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Classes>
 */
class ClassesFactory extends Factory
{
    public function definition(): array
    {
        $grade = fake()->numberBetween(1, 8);
        $letter = fake()->randomElement(['A', 'B', 'C', 'D']);

        return [
            'school_id' => Schools::query()->inRandomOrder()->value('id') ?? 1,
            'name' => "Klasa {$grade}{$letter}",
            'description' => fake()->sentence(12),
        ];
    }
}
