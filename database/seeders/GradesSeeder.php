<?php

namespace Database\Seeders;

use App\Models\Grades;
use Illuminate\Database\Seeder;

class GradesSeeder extends Seeder
{
    public function run(): void
    {
        Grades::factory(1200)->create();
    }
}
