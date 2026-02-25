<?php

use App\Models\Classes;
use App\Models\Textbooks;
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
        Schema::create('class_textbooks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('class_id')->constrained("classes");
            $table->foreignId('textbook_id')->constrained("textbooks");
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('class_textbooks');
    }
};
