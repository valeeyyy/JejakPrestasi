<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('achievement_student_skill', function (Blueprint $table) {
            $table->id();
            $table->foreignId('achievement_student_id')->constrained('achievement_student')->cascadeOnDelete();
            $table->foreignId('skill_id')->constrained()->restrictOnDelete();
            $table->timestamps();
            $table->unique(['achievement_student_id', 'skill_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('achievement_student_skill');
    }
};
