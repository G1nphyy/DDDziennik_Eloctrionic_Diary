<?php

namespace Database\Seeders;

use App\Models\Students_tests_homeworks;
use Illuminate\Database\Seeder;

class StudentsTestsHomeworksSeeder extends Seeder
{
    public function run(): void
    {
        Students_tests_homeworks::factory(2200)->create();
    }
}
