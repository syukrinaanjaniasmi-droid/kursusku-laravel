<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            // kolom description sudah ada dari migration create_courses_table
            $table->string('cover')->nullable();
            $table->string('icon')->nullable();
            $table->string('video')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->dropColumn(['cover', 'icon', 'video']);
        });
    }
};
