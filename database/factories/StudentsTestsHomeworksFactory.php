<?php

namespace Database\Factories;

use App\Models\Tests_homeworks;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Students_tests_homeworks;


/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Students_tests_homeworks>
 */
class StudentsTestsHomeworksFactory extends Factory
{
    protected $model = Students_tests_homeworks::class;
    public function definition(): array
    {
        $status = fake()->randomElement(['pending', 'completed', 'completed', 'missing']);

        // Gdy „missing”, to grade sensownie ustawić na 0.0
        $grade = $status === 'missing'
            ? 0.0
            : fake()->randomElement([1.0, 2.0, 3.0, 3.5, 4.0, 4.5, 5.0, 6.0]);

        $weight = fake()->numberBetween(1, 5);

        return [
            'student_id' => User::query()->inRandomOrder()->value('id') ?? 1,
            'test_homework_id' => Tests_homeworks::query()->inRandomOrder()->value('id') ?? 1,
            'status' => $status,
            'grade' => $grade,
            'weight' => $weight,
            'submitted_at' => fake()->dateTimeBetween('-1 month', 'now')->format('Y-m-d'),
        ];
    }
}
