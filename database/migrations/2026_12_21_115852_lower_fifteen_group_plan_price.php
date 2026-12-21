<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * "15 guruh" tarifi Premium paketdan (210 000: 15 guruh + o'yinlar + SI) qimmat edi (215 000).
 * Endi 199 000 so'm/oy: bitta guruh 10 guruhlikdan arzon, Premium esa alohida olishdan arzon qoladi.
 * Allaqachon sotib olingan obunalar o'zgarmaydi.
 */
return new class extends Migration
{
    public function up(): void
    {
        $this->setPrice(199000);
    }

    public function down(): void
    {
        $this->setPrice(215000);
    }

    private function setPrice(int $price): void
    {
        DB::table('group_plans')->where('max_groups', 15)->update(['price' => $price, 'updated_at' => now()]);
        Cache::forget('catalog:pricing');
    }
};
