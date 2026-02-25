<?php

namespace Database\Factories;

use App\Models\Schools;
use App\Models\Subjects;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Textbooks>
 */
class TextbooksFactory extends Factory
{
    public function definition(): array
    {
        $schoolId = Schools::query()->inRandomOrder()->value('id') ?? 1;

        $subjectId = Subjects::query()
            ->where('school_id', $schoolId)
            ->inRandomOrder()
            ->value('id') ?? (Subjects::query()->inRandomOrder()->value('id') ?? 1);

        $year = fake()->numberBetween(2008, (int) date('Y'));

        return [
            'school_id' => $schoolId,
            'subject_id' => $subjectId,
            'title' => fake()->randomElement([
                    'Podręcznik ucznia',
                    'Zeszyt ćwiczeń',
                    'Vademecum',
                    'Repetytorium',
                ]) . ': ' . fake()->sentence(3),
            'author' => fake()->name(),
            'publisher' => fake()->company(),
            'isbn' => fake()->optional(0.75)->isbn13(),
            'edition' => fake()->optional(0.6)->randomElement(['I', 'II', 'III', 'IV']) . ' wydanie',
            'year' => $year,
        ];
    }
}
