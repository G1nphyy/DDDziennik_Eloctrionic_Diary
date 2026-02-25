<?php

namespace Database\Factories;

use App\Models\GradeCategory;
use App\Models\Subjects;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Grades>
 */
class GradesFactory extends Factory
{
    public function definition(): array
    {
        $grade = fake()->randomElement([1.0, 2.0, 3.0, 3.5, 4.0, 4.5, 5.0, 6.0]);

        return [
            'student_id' => User::query()->inRandomOrder()->value('id') ?? 1,
            'teacher_id' => User::query()->inRandomOrder()->value('id') ?? 1,
            'subject_id' => Subjects::query()->inRandomOrder()->value('id') ?? 1,
            'grade' => $grade,
            'weight' => fake()->numberBetween(1, 5),
            'category_id' => GradeCategory::query()->inRandomOrder()->value('id') ?? 1,
            'description' => fake()->sentence(10),
        ];
    }
}
