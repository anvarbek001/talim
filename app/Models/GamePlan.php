<?php

namespace App\Models;

use App\Contracts\Purchasable;
use App\Contracts\Subscribable;
use App\Models\Concerns\IsPurchasable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

/**
 * "Qiziqarli darslar" oylik obunasi — o'qituvchiga pullik o'yinlarni
 * (App\Enums\GameType) ochadi. GroupPlan kabi balans yoki Click.uz orqali
 * sotib olinadi va oyiga bir marta yangilanadi.
 */
class GamePlan extends Model implements Purchasable, Subscribable
{
    use IsPurchasable;

    protected $fillable = [
        'name',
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
