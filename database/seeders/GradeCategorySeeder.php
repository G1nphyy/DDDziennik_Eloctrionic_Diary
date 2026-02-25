<?php

namespace Database\Seeders;

use App\Models\GradeCategory;
use Illuminate\Database\Seeder;

class GradeCategorySeeder extends Seeder
{
    public function run(): void
    {
        // Kilka kategorii wystarczy (nie musi być ich setki)
        GradeCategory::factory(8)->create();
    }
}
