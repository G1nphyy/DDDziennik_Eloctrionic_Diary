<?php

namespace App\Models;

use Database\Factories\StudentsTestsHomeworksFactory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Students_tests_homeworks extends Model
{
    use HasFactory;

    protected static function newFactory(): Factory
    {
        return StudentsTestsHomeworksFactory::new();
    }
}
