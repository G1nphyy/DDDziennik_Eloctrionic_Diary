<?php

namespace Database\Factories;

use App\Models\Schools;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Meetings>
 */
class MeetingsFactory extends Factory
{
    public function definition(): array
    {
        $schoolId = Schools::query()->inRandomOrder()->value('id') ?? 1;

        return [
            'school_id' => $schoolId,
            'organizer_id' => User::query()->inRandomOrder()->value('id') ?? 1,
            'title' => fake()->randomElement([
                    'Zebranie z rodzicami',
                    'Rada pedagogiczna',
                    'Spotkanie organizacyjne',
                    'Konsultacje',
                ]) . ' – ' . fake()->sentence(2),
            'description' => fake()->paragraphs(fake()->numberBetween(1, 3), true),
            'date' => fake()->dateTimeBetween('-1 month', '+2 months')->format('Y-m-d'),
            'location' => fake()->randomElement([
                'Aula główna',
                'Sala konferencyjna',
                'Biblioteka',
                'Pokój nauczycielski',
            ]),
        ];
    }
}
