<?php

namespace Database\Seeders;

use App\Models\Tests_homeworks;
use Illuminate\Database\Seeder;

class TestsHomeworksSeeder extends Seeder
{
    public function run(): void
    {
        Tests_homeworks::factory(650)->create();
    }
}
