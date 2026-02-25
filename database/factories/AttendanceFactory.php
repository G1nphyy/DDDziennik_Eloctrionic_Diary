<?php

namespace Database\Factories;

use App\Models\Schedule;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Attendance>
 */
class AttendanceFactory extends Factory
{
    public function definition(): array
    {
        $status = fake()->randomElement(['present', 'present', 'present', 'absent', 'late', 'excused', 'absent_I', 'absent_S']);

        return [
            'student_id' => User::query()->inRandomOrder()->value('id') ?? 1,
            'schedule_id' => Schedule::query()->inRandomOrder()->value('id') ?? 1,
            'teacher_id' => User::query()->inRandomOrder()->value('id') ?? 1,
            'date' => fake()->dateTimeBetween('-2 months', 'now')->format('Y-m-d'),
            'status' => $status,
            'comment' => $status === 'present' ? null : fake()->optional(0.6)->sentence(8),
        ];
    }
}
