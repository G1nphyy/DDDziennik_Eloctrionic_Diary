<?php

use App\Models\Classes;
use App\Models\schools;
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
        Schema::create('tests_homeworks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained("schools");
            $table->foreignId('class_id')->constrained("classes");
            $table->foreignId('subject_id')->constrained("subjects");
            $table->foreignId( 'teacher_id')->constrained("users");
            $table->enum('type', ['homework', 'test', 'quiz']);
            $table->string('name');
            $table->text('description');
            $table->date('due_date');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tests_homeworks');
    }
};
