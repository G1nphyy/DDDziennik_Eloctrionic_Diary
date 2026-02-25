<?php

namespace Database\Seeders;

use App\Models\Meetings;
use Illuminate\Database\Seeder;

class MeetingsSeeder extends Seeder
{
    public function run(): void
    {
        Meetings::factory(180)->create();
    }
}
