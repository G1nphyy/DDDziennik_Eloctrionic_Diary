<?php

namespace Database\Seeders;

use App\Models\Schedule;
use Illuminate\Database\Seeder;

class ScheduleSeeder extends Seeder
{
    public function run(): void
    {
        // Plan lekcji robi dużo rekordów — ale tu trzymamy umiarkowanie
        Schedule::factory(1800)->create();
    }
}
