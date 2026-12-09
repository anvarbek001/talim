<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('all_access_plans', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->unsignedInteger('max_groups');
            $table->unsignedInteger('price');
            $table->timestamps();
        });

        // Yagona "Premium paket" — group_plans/game_plans kabi migratsiyaning
        // o'zida seed qilinadi (serverda alohida `db:seed` shart emas).
        // Tarkibi: eng katta guruh tarifi (15 guruh, 300 000) + qiziqarli
        // darslar obunasi (45 000) = 345 000 so'm o'rniga 315 000 so'm.
        DB::table('all_access_plans')->insert([
            'name' => 'Premium paket',
            'max_groups' => 15,
            'price' => 315000,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('all_access_plans');
    }
};
