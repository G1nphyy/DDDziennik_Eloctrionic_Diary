<?php

namespace Database\Seeders;

use App\Models\Class_textbooks;
use Illuminate\Database\Seeder;

class ClassTextbooksSeeder extends Seeder
{
    public function run(): void
    {
        // Powiązania klasa–podręcznik
        Class_textbooks::factory(900)->create();
    }
}
