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
        Schema::create('visits', function (Blueprint $table) {
            $table->id();
            $table->string('source', 120);
            $table->string('referrer_host', 120)->nullable();
            $table->string('utm_campaign', 60)->nullable();
            $table->string('landing_path', 191);
            $table->string('exit_path', 191);
            $table->unsignedInteger('page_views')->default(1);
            $table->boolean('is_mobile')->default(false);
            $table->timestamp('reached_register_at')->nullable();
            $table->timestamp('registered_at')->nullable();
            $table->timestamp('logged_in_at')->nullable();
            $table->timestamps();

            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('visits');
    }
};
