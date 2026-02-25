<?php

namespace Database\Factories;

use App\Models\Schools;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Classrooms>
 */
class ClassroomsFactory extends Factory
{
    public function definition(): array
    {
        $type = fake()->randomElement(['Sala', 'Pracownia', 'Lab', 'Aula', 'Biblioteka']);

        return [
            'name' => $type . ' ' . fake()->numberBetween(1, 320),
            'school_id' => Schools::query()->inRandomOrder()->value('id') ?? 1,
        ];
    }
}
