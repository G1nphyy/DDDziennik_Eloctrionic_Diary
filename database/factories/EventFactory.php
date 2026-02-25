<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Random\RandomException;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Event>
 */
class EventFactory extends Factory
{
    /**
     * @throws RandomException
     */
    public function definition(): array
    {
        $prefix = fake()->randomElement([
            'Zebranie', 'Wycieczka', 'Sprawdzian', 'Dzień otwarty', 'Apel', 'Konkurs',
        ]);

        return [
            'title' => $prefix . ': ' . fake()->sentence(3),
            'description' => fake()->paragraph(random_int(1, 3)),
            'date' => fake()->dateTimeBetween('-3 months', '+6 months'),
        ];
    }
}
