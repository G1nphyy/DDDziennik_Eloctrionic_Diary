<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Roles>
 */
class RolesFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->randomElement(['admin', 'user', 'admin_db', 'teacher']),
        ];
    }
}
