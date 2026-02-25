<?php

namespace Database\Factories;

use App\Models\Classes;
use App\Models\Classrooms;
use App\Models\Schedule;
use App\Models\Schedule_modifications;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;


/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Schedule_modifications>
 */
class ScheduleModificationsFactory extends Factory
{
    protected $model = Schedule_modifications::class;

    public function definition(): array
    {
        $changeType = fake()->randomElement(['cancelled', 'moved', 'replaced']);

        $startHour = fake()->randomElement([8, 9, 10, 11, 12, 13, 14, 15]);
        $startTime = sprintf('%02d:%02d:00', $startHour, fake()->randomElement([0, 15, 30, 45]));
        $endTime = date('H:i:s', strtotime($startTime . ' +50 minutes'));

        return [
            'schedule_id' => Schedule::query()->inRandomOrder()->value('id') ?? 1,
            'new_teacher_id' => User::query()->inRandomOrder()->value('id') ?? 1,
            'new_class_id' => Classes::query()->inRandomOrder()->value('id') ?? 1,
            'new_classroom_id' => Classrooms::query()->inRandomOrder()->value('id') ?? 1,
            'modification_date' => fake()->dateTimeBetween('-2 weeks', '+6 weeks')->format('Y-m-d'),
            'new_day_of_week' => fake()->numberBetween(1, 5),
            'new_start_time' => $startTime,
            'new_end_time' => $endTime,
            'note' => fake()->sentence(12),
            'change_type' => $changeType,
        ];
    }
}
