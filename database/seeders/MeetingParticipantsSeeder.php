<?php

namespace Database\Seeders;

use App\Models\Meeting_participants;
use Illuminate\Database\Seeder;

class MeetingParticipantsSeeder extends Seeder
{
    public function run(): void
    {
        Meeting_participants::factory(900)->create();
    }
}
