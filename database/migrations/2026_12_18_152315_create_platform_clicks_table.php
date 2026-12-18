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
        Schema::create('platform_clicks', function (Blueprint $table) {
            $table->id();
            $table->string('platform', 20);
            $table->uuid('visitor_id');
            $table->boolean('is_mobile')->default(false);
            $table->timestamp('registered_at')->nullable();
            $table->timestamps();

            $table->index(['platform', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('platform_clicks');
    }
};
