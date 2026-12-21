<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * "Qiziqarli darslar" bo'limi aslida o'yinlar — nomi hamma joyda "O'quv o'yinlari".
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::table('game_plans')->where('name', 'Qiziqarli darslar obunasi')->update(['name' => "O'quv o'yinlari obunasi"]);
        Cache::forget('catalog:pricing');
    }

    public function down(): void
    {
        DB::table('game_plans')->where('name', "O'quv o'yinlari obunasi")->update(['name' => 'Qiziqarli darslar obunasi']);
        Cache::forget('catalog:pricing');
    }
};
