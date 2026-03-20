<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('study_modes', function (Blueprint $table) {
            $table->id();

            // Монгол нэр (ж: Өдрийн анги, Оройн анги, Зайн, Хосолсон)
            $table->string('name');

            // Англи нэр (ж: Full-time, Part-time, Online, Hybrid)
            $table->string('name_en')->nullable();

            // Тайлбар
            $table->text('description')->nullable();

            $table->timestamps();

            // Давхардалгүй байлгах (сонголт)
            $table->unique(['name']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('study_modes');
    }
};