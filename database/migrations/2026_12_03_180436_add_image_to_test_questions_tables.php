<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Rasmli testlar uchun — har bir savolga ixtiyoriy rasm (public diskdagi yo'l).
     *
     * @var list<string>
     */
    protected array $tables = [
        'topic_test_questions',
        'dtm_test_questions',
        'sertifikat_test_questions',
        'language_exam_test_questions',
    ];

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        foreach ($this->tables as $table) {
            Schema::table($table, function (Blueprint $table) {
                $table->string('image')->nullable()->after('question');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        foreach ($this->tables as $table) {
            Schema::table($table, function (Blueprint $table) {
                $table->dropColumn('image');
            });
        }
    }
};
