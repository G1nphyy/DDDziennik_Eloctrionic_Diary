<?php

namespace Database\Factories;

use App\Models\Classes;
use App\Models\Class_textbooks;
use App\Models\Textbooks;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Class_textbooks>
 */
class ClassTextbooksFactory extends Factory
{
    protected $model = Class_textbooks::class;

    public function definition(): array
    {
        $classId = Classes::query()->inRandomOrder()->value('id') ?? 1;
        $textbookId = Textbooks::query()->inRandomOrder()->value('id') ?? 1;

        return [
            'class_id' => $classId,
            'textbook_id' => $textbookId,
        ];
    }
}
