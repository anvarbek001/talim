<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Telegram botga admin login/paroli bilan kirgan chatlar — faqat shu
     * chatlarga statistika ko'rsatiladi va yangi ro'yxatdan o'tish/to'lov
     * xabarlari yuboriladi.
     */
    public function up(): void
    {
        Schema::create('telegram_admin_chats', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('chat_id')->unique();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('telegram_username')->nullable();
            $table->boolean('notifications_enabled')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('telegram_admin_chats');
    }
};
