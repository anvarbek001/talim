<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Foydalanuvchining o'z Claude API kaliti (shifrlangan holda saqlanadi).
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->text('claude_api_key')->nullable();
            $table->timestamp('claude_connected_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['claude_api_key', 'claude_connected_at']);
        });
    }
};
