<?php

namespace Database\Seeders;

use App\Models\Schedule_modifications;
use Illuminate\Database\Seeder;

class ScheduleModificationsSeeder extends Seeder
{
    public function run(): void
    {
        Schedule_modifications::factory(220)->create();
    }
}
