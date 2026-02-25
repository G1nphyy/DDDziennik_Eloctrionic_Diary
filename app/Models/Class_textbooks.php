<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Model;
use Database\Factories\ClassTextbooksFactory;

class Class_textbooks extends Model
{
    use HasFactory;

    protected static function newFactory(): Factory
    {
        return ClassTextbooksFactory::new();
    }
}
