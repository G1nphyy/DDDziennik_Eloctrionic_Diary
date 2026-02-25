<?php

namespace Database\Seeders;

use App\Models\Roles;
use Illuminate\Database\Seeder;

class RolesSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'student', 'admin_db', 'teacher'] as $roleName) {
            Roles::query()->firstOrCreate(['name' => $roleName]);
        }
    }
}
