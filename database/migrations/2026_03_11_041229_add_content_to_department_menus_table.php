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
        Schema::table('department_menus', function (Blueprint $table) {
            $table->longText('content')->nullable()->after('url');
        });
    }

    public function down(): void
    {
        Schema::table('department_menus', function (Blueprint $table) {
            $table->dropColumn('content');
        });
    }
};
