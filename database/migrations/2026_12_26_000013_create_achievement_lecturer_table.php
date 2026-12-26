<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('achievement_lecturer', function (Blueprint $table) {
            $table->id();
            $table->foreignId('achievement_id')->constrained()->cascadeOnDelete();
            $table->foreignId('lecturer_id')->constrained()->restrictOnDelete();
            $table->unsignedTinyInteger('advisor_order')->default(1);
            $table->timestamps();
            $table->unique(['achievement_id', 'lecturer_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('achievement_lecturer');
    }
};
