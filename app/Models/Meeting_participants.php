<?php

namespace App\Models;

use Database\Factories\MeetingParticipantsFactory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Meeting_participants extends Model
{
    use HasFactory;

    /**
     * Model ma "_" w nazwie, więc konwencja Laravela próbuje znaleźć
     * Database\Factories\Meeting_participantsFactory. Wskazujemy poprawną klasę jawnie.
     */
    protected static function newFactory(): Factory
    {
        return MeetingParticipantsFactory::new();
    }
}
