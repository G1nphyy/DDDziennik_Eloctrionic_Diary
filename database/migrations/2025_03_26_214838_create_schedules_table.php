<?php

use App\Models\Classes;
use App\Models\Classrooms;
use App\Models\Subjects;
use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('class_id')->constrained("classes");
            $table->foreignId('subject_id')->constrained("subjects");
            $table->foreignId('teacher_id')->constrained("users");
            $table->foreignId('classroom_id')->constrained("classrooms");
            $table->smallInteger('day_of_week');
            $table->time('start_time');
            $table->time('end_time');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('schedules');
    }
};
