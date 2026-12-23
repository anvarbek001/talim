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
        // Lesson::isFreePreview()/freePreviewIds(): fan bo'yicha eng birinchi darslar.
        Schema::table('lessons', function (Blueprint $table) {
            $table->index(['science_id', 'created_at', 'id'], 'lessons_free_preview_index');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('lessons', function (Blueprint $table) {
            $table->dropIndex('lessons_free_preview_index');
        });
    }
};
