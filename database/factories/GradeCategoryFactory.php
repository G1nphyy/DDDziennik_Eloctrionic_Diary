<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\GradeCategory>
 */
class GradeCategoryFactory extends Factory
{
    public function definition(): array
    {
        $name = fake()->randomElement([
            'Sprawdzian',
            'Kartkówka',
            'Odpowiedź ustna',
            'Praca domowa',
            'Projekt',
            'Aktywność',
        ]);

        // W migracji defaultWeight jest stringiem, więc zapisujemy jako string.
        $defaultWeight = match ($name) {
            'Sprawdzian' => '5',
            'Kartkówka' => '3',
            'Odpowiedź ustna' => '2',
            'Projekt' => '4',
            'Praca domowa' => '1',
            default => '1',
        };

        return [
            'name' => $name,
            'defaultWeight' => $defaultWeight,
        ];
    }
}
