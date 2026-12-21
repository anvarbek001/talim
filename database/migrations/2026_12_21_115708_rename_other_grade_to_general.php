<?php

use App\Models\Grade;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Sinfga bog'liq bo'lmagan fanlar uchun "boshqa" sinfi "Umumiy" deb ataladi.
     */
    public function up(): void
    {
        DB::table('grades')->where('title', 'boshqa')->update(['title' => Grade::GENERAL_TITLE]);
    }

    public function down(): void
    {
        DB::table('grades')->where('title', Grade::GENERAL_TITLE)->update(['title' => 'boshqa']);
    }
};
