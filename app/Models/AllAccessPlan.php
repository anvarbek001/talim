<?php

namespace App\Models;

use App\Contracts\Purchasable;
use App\Contracts\Subscribable;
use App\Models\Concerns\IsPurchasable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

/**
 * O'qituvchi uchun "Premium paket" — bitta oylik to'lov bilan barcha
 * pullik platforma xizmatlarini ochadi: max_groups tagacha guruh (jonli
 * darslar) va barcha pullik o'yinlar. Alohida tariflar (GroupPlan,
 * GamePlan) ham sotilishda davom etadi — ular bilan birga ishlaydi.
 */
class AllAccessPlan extends Model implements Purchasable, Subscribable
{
    use IsPurchasable;

    protected $fillable = [
        'name',
        'max_groups',
        'price',
    ];

    /**
     * Yagona tarif (migratsiyada yaratiladi).
     */
    public static function current(): self
    {
        return static::query()->oldest('id')->firstOrFail();
    }

    protected function title(): Attribute
    {
        return Attribute::make(get: fn () => $this->name);
    }
}
