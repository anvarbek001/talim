<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Xonadagi brauzerdan oxirgi signal vaqti — sarflangan daqiqalar shu bilan o'lchanadi.
     */
    public function up(): void
    {
        Schema::table('live_session_participants', function (Blueprint $table) {
            $table->timestamp('last_seen_at')->nullable()->after('joined_at');
        });
    }

    public function down(): void
    {
        Schema::table('live_session_participants', function (Blueprint $table) {
            $table->dropColumn('last_seen_at');
        });
    }
};
