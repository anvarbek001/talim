<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Test yechilayotganda belgilangan (hali yuborilmagan) javoblar — sahifa
     * yangilansa ham yo'qolmasligi uchun avtomatik saqlanadi.
     */
    public function up(): void
    {
        Schema::table('test_attempts', function (Blueprint $table) {
            $table->json('draft_answers')->nullable()->after('max_score');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('test_attempts', function (Blueprint $table) {
            $table->dropColumn('draft_answers');
        });
    }
};
