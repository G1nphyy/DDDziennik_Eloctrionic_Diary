<?php

namespace Database\Seeders;

use App\Models\Roles;
use App\Models\schools;
use App\Models\User;
use App\Models\UserRole;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserRoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        UserRole::factory(1700)->create();
        $adminUserId = User::query()
            ->where('email', 'admin@admin.admin')
            ->value('id')
            ?? User::query()->latest('id')->value('id')
            ?? 1;
        $adminRoleId = Roles::query()
            ->where('name', 'admin_db')
            ->value('id')
            ?? 3;

        UserRole::factory()->create([
            'user_id' => $adminUserId,
            'role_id' => $adminRoleId,
            'school_id' => null,
        ]);
    }
}
