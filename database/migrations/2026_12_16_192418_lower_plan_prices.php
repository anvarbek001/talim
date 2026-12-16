<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * Narxlarni tushirish (2026-12):
 *  - Qiziqarli darslar (o'yinlar) obunasi: 45 000 → 15 000 so'm/oy.
 *  - Jonli darslar: 5 guruh 80 000, 10 guruh 150 000, 15 guruh 215 000 so'm/oy
 *    (guruh qancha ko'p bo'lsa, bitta guruh shuncha arzon).
 *  - Premium paket: 15 guruh + o'yinlar alohida 230 000 o'rniga 210 000 so'm/oy.
 *
 * Allaqachon sotib olingan obunalar (purchases) o'zgarmaydi — yangi narx
 * faqat keyingi xaridlarga tegishli.
 */
return new class extends Migration
{
    /**
     * @var array{games: int, premium: int, groups: array<int, int>}
     */
    private const NEW_PRICES = [
        'games' => 15000,
        'premium' => 210000,
        'groups' => [5 => 80000, 10 => 150000, 15 => 215000],
    ];

    /**
     * @var array{games: int, premium: int, groups: array<int, int>}
     */
    private const OLD_PRICES = [
        'games' => 45000,
        'premium' => 315000,
        'groups' => [5 => 100000, 10 => 200000, 15 => 300000],
    ];

    public function up(): void
    {
        $this->applyPrices(self::NEW_PRICES);
    }

    public function down(): void
    {
        $this->applyPrices(self::OLD_PRICES);
    }

    /**
     * @param  array{games: int, premium: int, groups: array<int, int>}  $prices
     */
    private function applyPrices(array $prices): void
    {
        DB::table('game_plans')->update(['price' => $prices['games'], 'updated_at' => now()]);
        DB::table('all_access_plans')->update(['price' => $prices['premium'], 'updated_at' => now()]);

        foreach ($prices['groups'] as $maxGroups => $price) {
            DB::table('group_plans')->where('max_groups', $maxGroups)->update(['price' => $price, 'updated_at' => now()]);
        }

        Cache::forget('catalog:pricing');
    }
};
