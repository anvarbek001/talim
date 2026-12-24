<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * O'qituvchining har oyda bepul limitdan sarflagan jonli dars vaqti.
     * Alohida jadval: guruh yoki dars o'chirilsa ham hisob yo'qolmaydi.
     */
    public function up(): void
    {
        Schema::create('live_usages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('teacher_id')->constrained('users')->cascadeOnUpdate()->cascadeOnDelete();
            $table->char('month', 7);
            $table->unsignedInteger('seconds')->default(0);
            $table->timestamps();

            $table->unique(['teacher_id', 'month']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('live_usages');
    }
};
