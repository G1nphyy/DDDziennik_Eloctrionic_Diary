<?php

namespace Database\Seeders;

use App\Models\Textbooks;
use Illuminate\Database\Seeder;

class TextbooksSeeder extends Seeder
{
    public function run(): void
    {
        Textbooks::factory(450)->create();
    }
}
