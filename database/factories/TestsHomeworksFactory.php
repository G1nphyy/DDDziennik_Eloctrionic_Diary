<?php

namespace Database\Factories;
use App\Models\Tests_homeworks;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Classes;
use App\Models\Schools;
use App\Models\Subjects;
use App\Models\User;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Tests_homeworks>
 */
class TestsHomeworksFactory extends Factory
{
    protected $model = Tests_homeworks::class;

    public function definition(): array
    {
        $schoolId = Schools::query()->inRandomOrder()->value('id') ?? 1;

        $classId = Classes::query()
            ->where('school_id', $schoolId)
            ->inRandomOrder()
            ->value('id') ?? (Classes::query()->inRandomOrder()->value('id') ?? 1);

        $subjectId = Subjects::query()
            ->where('school_id', $schoolId)
            ->inRandomOrder()
            ->value('id') ?? (Subjects::query()->inRandomOrder()->value('id') ?? 1);

        $type = fake()->randomElement(['homework', 'test', 'quiz']);

        return [
            'school_id' => $schoolId,
            'class_id' => $classId,
            'subject_id' => $subjectId,
            'teacher_id' => User::query()->inRandomOrder()->value('id') ?? 1,
            'type' => $type,
            'name' => match ($type) {
                'homework' => 'Praca domowa: ' . fake()->sentence(3),
                'quiz' => 'Kartkówka: ' . fake()->sentence(3),
                default => 'Sprawdzian: ' . fake()->sentence(3),
            },
            'description' => fake()->paragraphs(fake()->numberBetween(1, 3), true),
            'due_date' => fake()->dateTimeBetween('now', '+2 months')->format('Y-m-d'),
        ];
    }
}
