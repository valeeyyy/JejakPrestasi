<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('achievement_placement', function (Blueprint $table) {
            $table->id();
            $table->foreignId('achievement_id')->constrained()->cascadeOnDelete();
            $table->foreignId('placement_id')->constrained()->restrictOnDelete();
            $table->string('title_detail')->nullable();
            $table->timestamps();
            $table->unique(['achievement_id', 'placement_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('achievement_placement');
    }
};
