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
        Schema::table('posts', function (Blueprint $table) {
            $table->string('position')->nullable(); // For instructor positions
            $table->string('category')->nullable(); // For specific categories like 'research', 'publication', etc.
            $table->string('video_url')->nullable(); // For embedding videos
            $table->date('event_date')->nullable(); // For event dates
            $table->string('role')->nullable(); // For alumni roles
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->dropColumn(['position', 'category', 'video_url', 'event_date', 'role']);
        });
    }
};
