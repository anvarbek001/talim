<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * test_attempts eng tez o'sadigan jadval. O'quvchi statistikasi
     * (user_id + status, submitted_at bo'yicha saralash) va o'qituvchi
     * natijalari (testable + status) shu indekslardan foydalanadi.
     */
    public function up(): void
    {
        Schema::table('test_attempts', function (Blueprint $table) {
            $table->index(['user_id', 'status', 'submitted_at'], 'test_attempts_user_status_submitted_index');
            $table->index(['testable_type', 'testable_id', 'status'], 'test_attempts_testable_status_index');
        });
    }

    public function down(): void
    {
        Schema::table('test_attempts', function (Blueprint $table) {
            $table->dropIndex('test_attempts_user_status_submitted_index');
            $table->dropIndex('test_attempts_testable_status_index');
        });
    }
};
