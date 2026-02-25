<?php

namespace Database\Factories;

use App\Models\Classes;
use App\Models\Classrooms;
use App\Models\Subjects;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Schedule>
 */
class ScheduleFactory extends Factory
{
    public function definition(): array
    {
        $classId = Classes::query()->inRandomOrder()->value('id') ?? 1;

        // Próbujemy dobrać przedmiot z tej samej szkoły co klasa (jeśli się da).
        $class = Classes::query()->find($classId);
        $schoolId = $class?->school_id;

        $subjectId = $schoolId
            ? (Subjects::query()->where('school_id', $schoolId)->inRandomOrder()->value('id') ?? (Subjects::query()->inRandomOrder()->value('id') ?? 1))
            : (Subjects::query()->inRandomOrder()->value('id') ?? 1);

        $classroomId = $schoolId
            ? (Classrooms::query()->where('school_id', $schoolId)->inRandomOrder()->value('id') ?? (Classrooms::query()->inRandomOrder()->value('id') ?? 1))
            : (Classrooms::query()->inRandomOrder()->value('id') ?? 1);

        $startHour = fake()->randomElement([8, 9, 10, 11, 12, 13, 14, 15]);
        $startTime = sprintf('%02d:%02d:00', $startHour, fake()->randomElement([0, 5, 10, 15, 30, 45]));
        // 45 minut lekcji + 5 minut „bezpiecznika”
        $endTime = date('H:i:s', strtotime($startTime . ' +50 minutes'));

        return [
            'class_id' => $classId,
            'subject_id' => $subjectId,
            'teacher_id' => User::query()->inRandomOrder()->value('id') ?? 1,
            'classroom_id' => $classroomId,
            'day_of_week' => fake()->numberBetween(1, 5),
            'start_time' => $startTime,
            'end_time' => $endTime,
        ];
    }
}
