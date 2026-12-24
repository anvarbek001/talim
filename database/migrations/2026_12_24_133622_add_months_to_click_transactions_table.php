<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('click_transactions', function (Blueprint $table) {
            // Obuna necha oyga olinayotgani; amount shu oylar uchun jami summa.
            $table->unsignedSmallInteger('months')->default(1)->after('amount');
        });
    }

    public function down(): void
    {
        Schema::table('click_transactions', function (Blueprint $table) {
            $table->dropColumn('months');
        });
    }
};
