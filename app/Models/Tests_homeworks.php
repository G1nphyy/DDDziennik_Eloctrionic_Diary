<?php

namespace App\Models;

use Database\Factories\TestsHomeworksFactory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tests_homeworks extends Model
{
    use HasFactory;

    /** @use HasFactory<\Database\Factories\TestsHomeworksFactory> */
    protected static function newFactory(): Factory
    {
        return TestsHomeworksFactory::new();
    }
}
