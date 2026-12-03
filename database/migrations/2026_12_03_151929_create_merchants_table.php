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
        // Talim'ning Click to'lov tizimidan API orqali foydalanadigan tashqi loyihalar.
        Schema::create('merchants', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            // API kalitning o'zi saqlanmaydi — faqat sha256 hash (yaratilganda bir marta ko'rsatiladi).
            $table->string('api_key_hash', 64)->unique();
            // Callback imzolash uchun kerak, shuning uchun shifrlangan holda saqlanadi.
            $table->text('secret');
            $table->string('callback_url')->nullable();
            $table->string('return_url')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('merchants');
    }
};
