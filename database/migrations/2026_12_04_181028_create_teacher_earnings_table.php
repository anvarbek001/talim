<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * O'quvchi o'qituvchining resursini (bo'lim, kitob, test, obuna) sotib
     * olganda o'qituvchi hisobiga tushgan har bir summa shu yerda qayd etiladi.
     */
    public function up(): void
    {
        Schema::create('teacher_earnings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('teacher_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('buyer_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('purchase_id')->nullable()->constrained('purchases')->nullOnDelete();
            $table->morphs('purchasable');
            $table->unsignedInteger('price');
            $table->unsignedInteger('amount');
            $table->string('source', 20);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('teacher_earnings');
    }
};
