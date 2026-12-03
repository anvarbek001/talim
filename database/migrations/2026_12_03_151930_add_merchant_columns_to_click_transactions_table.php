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
        Schema::table('click_transactions', function (Blueprint $table) {
            // 'external' turidagi tranzaksiyalar tashqi loyiha foydalanuvchisiga tegishli —
            // Talim'da user bo'lmaydi, shuning uchun user_id bo'sh qolishi mumkin.
            $table->foreignId('user_id')->nullable()->change();

            $table->foreignId('merchant_id')->nullable()->after('user_id')->constrained()->cascadeOnUpdate()->nullOnDelete();
            $table->string('external_user_id')->nullable()->after('merchant_id');
            $table->string('external_order_id')->nullable()->after('external_user_id');
            $table->string('description')->nullable()->after('amount');
            $table->string('return_url')->nullable()->after('description');
            $table->timestamp('callback_delivered_at')->nullable()->after('error_note');

            $table->unique(['merchant_id', 'external_order_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('click_transactions', function (Blueprint $table) {
            $table->dropUnique(['merchant_id', 'external_order_id']);
            $table->dropConstrainedForeignId('merchant_id');
            $table->dropColumn(['external_user_id', 'external_order_id', 'description', 'return_url', 'callback_delivered_at']);
            $table->foreignId('user_id')->nullable(false)->change();
        });
    }
};
