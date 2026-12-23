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
        Schema::create('group_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('group_id')->constrained()->cascadeOnUpdate()->cascadeOnDelete();
            $table->morphs('testable');
            $table->foreignId('assigned_by')->constrained('users')->cascadeOnUpdate()->cascadeOnDelete();
            $table->timestamp('due_at');
            $table->timestamp('reminder_sent_at')->nullable();
            $table->timestamps();

            $table->unique(['group_id', 'testable_type', 'testable_id']);
            $table->index('due_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('group_assignments');
    }
};
