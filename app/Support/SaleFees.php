<?php

namespace App\Support;

/**
 * Sotuv summasidan ushlab qolinadigan qismlar (qarang: config/payments.php).
 * Har bir qism butun so'mgacha yaxlitlanadi, o'qituvchi ulushi — qoldiq, shuning
 * uchun qismlar yig'indisi doim sotuv narxiga teng.
 */
class SaleFees
{
    public static function clickFee(int $price): int
    {
        return self::part($price, 'click_fee_percent');
    }

    public static function tax(int $price): int
    {
        return self::part($price, 'tax_percent');
    }

    public static function teacherShare(int $price): int
    {
        return max(0, $price - self::clickFee($price) - self::tax($price) - self::part($price, 'platform_commission_percent'));
    }

    public static function teacherPercent(): float
    {
        return max(0, 100 - self::percent('click_fee_percent') - self::percent('tax_percent') - self::percent('platform_commission_percent'));
    }

    public static function percent(string $key): float
    {
        return max(0, min(100, (float) config("payments.{$key}", 0)));
    }

    protected static function part(int $price, string $key): int
    {
        return (int) round($price * self::percent($key) / 100);
    }
}
