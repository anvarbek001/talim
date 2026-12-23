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
        Schema::table('topic_tests', function (Blueprint $table) {
            $table->boolean('is_shared')->default(false)->after('duration_minutes');
            $table->foreignId('copied_from_id')->nullable()->after('is_shared')
                ->constrained('topic_tests')->cascadeOnUpdate()->nullOnDelete();
            $table->index(['is_shared', 'science_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('topic_tests', function (Blueprint $table) {
            $table->dropIndex(['is_shared', 'science_id']);
            $table->dropConstrainedForeignId('copied_from_id');
            $table->dropColumn('is_shared');
        });
    }
};
