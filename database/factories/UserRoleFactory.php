<?php

namespace Database\Factories;

use App\Models\Roles;
use App\Models\Schools;
use App\Models\User;
use App\Models\UserRole;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User_Role>
 */
class UserRoleFactory extends Factory
{
    protected $model = UserRole::class;

    public function definition(): array
    {
        $adminEmail = 'admin@admin.admin';

        $userId = User::query()
            ->where('email', '!=', $adminEmail)
            ->inRandomOrder()
            ->value('id')
            ?? User::query()->inRandomOrder()->value('id')
            ?? 1;

        return [
            'user_id' => $userId,
            'role_id' => Roles::query()->inRandomOrder()->value('id') ?? 1,
            'school_id' => Schools::query()->inRandomOrder()->value('id') ?? 1,
        ];
    }
}
