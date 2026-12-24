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
        Schema::create('search_words', function (Blueprint $table) {
            $table->id();
            $table->string('searchable_type', 40)->charset('ascii');
            $table->unsignedBigInteger('searchable_id');
            $table->string('word', 40)->charset('ascii');
            $table->unsignedTinyInteger('weight')->default(1);

            $table->unique(['searchable_type', 'searchable_id', 'word']);
            $table->index(['searchable_type', 'word', 'searchable_id', 'weight']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('search_words');
    }
};
