<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('game_plans', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->unsignedInteger('price');
            $table->timestamps();
        });

        // Yagona oylik tarif — group_plans kabi migratsiyaning o'zida seed
        // qilinadi (serverda alohida `db:seed` shart emas).
        DB::table('game_plans')->insert([
            'name' => 'Qiziqarli darslar obunasi',
            'price' => 45000,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('game_plans');
    }
};
