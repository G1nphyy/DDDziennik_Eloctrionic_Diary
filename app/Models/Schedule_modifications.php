<?php

namespace App\Models;

use Database\Factories\ScheduleModificationsFactory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Schedule_modifications extends Model
{
    use HasFactory;

    protected static function newFactory(): Factory
    {
        return ScheduleModificationsFactory::new();
    }
}
