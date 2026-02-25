<?php

namespace Database\Factories;

use App\Models\Meeting_participants;
use App\Models\Meetings;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Meeting_participants>
 */
class MeetingParticipantsFactory extends Factory
{
    protected $model = Meeting_participants::class;

    public function definition(): array
    {
        return [
            'participant_id' => User::query()->inRandomOrder()->value('id') ?? 1,
            'meeting_id' => Meetings::query()->inRandomOrder()->value('id') ?? 1,
            'status' => fake()->randomElement(['pending', 'accepted', 'accepted', 'declined', 'rejected']),
        ];
    }
}
