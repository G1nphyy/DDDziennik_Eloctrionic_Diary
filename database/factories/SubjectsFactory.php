<?php

namespace Database\Factories;

use App\Models\Classes;
use App\Models\Schools;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Subjects>
 */
class SubjectsFactory extends Factory
{
    public function definition(): array
    {
        $subjects = [
            'Matematyka', 'Język polski', 'Język angielski', 'Biologia', 'Chemia',
            'Fizyka', 'Historia', 'Geografia', 'Informatyka', 'W-F', 'Plastyka',
            'Muzyka', 'EDB', 'Religia', 'WOS',
        ];

        $schoolId = Schools::query()->inRandomOrder()->value('id') ?? 1;

        return [
            'name' => fake()->randomElement($subjects),
            'school_id' => $schoolId,
            'class_id' => Classes::query()
                    ->where('school_id', $schoolId)
                    ->inRandomOrder()
                    ->value('id') ?? (Classes::query()->inRandomOrder()->value('id') ?? 1),
        ];
    }
}
