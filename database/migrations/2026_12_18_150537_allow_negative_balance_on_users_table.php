<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Balans manfiy bo'lishi mumkin: o'qituvchiga ortiqcha o'tkazilgan va allaqachon
     * berilgan summa qarz bo'lib turadi va keyingi daromadidan ushlanadi.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->bigInteger('balance')->default(0)->change();
        });
    }

    public function down(): void
    {
        DB::table('users')->where('balance', '<', 0)->update(['balance' => 0]);

        Schema::table('users', function (Blueprint $table) {
            $table->unsignedBigInteger('balance')->default(0)->change();
        });
    }
};
