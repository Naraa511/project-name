<?php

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
        Schema::create('programs', function (Blueprint $table) {
    $table->id();

    $table->foreignId('department_id')
        ->constrained()
        ->cascadeOnDelete();

    $table->foreignId('degree_type_id')
        ->constrained('degree_types')
        ->cascadeOnDelete();

    // 👇 Сургалтын хэлбэр
    $table->foreignId('study_mode_id')
        ->constrained('study_modes')
        ->cascadeOnDelete();

    $table->string('name');
    $table->text('description')->nullable();

    $table->timestamps();
});

    }

    public function down(): void
    {
        Schema::dropIfExists('programs');
    }
};
