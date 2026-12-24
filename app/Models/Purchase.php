<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Purchase extends Model
{
    /** Obunani bir martada eng ko'pi bilan shuncha oyga olish mumkin. */
    public const MAX_MONTHS = 36;

    protected $fillable = [
        'user_id',
        'purchasable_type',
        'purchasable_id',
        'price',
        'expires_at',
    ];

    protected function casts(): array
    {
        return [
            'expires_at' => 'datetime',
        ];
    }

    /**
     * Sotib olish formasidagi "necha oyga" maydoni; yuborilmasa 1 oy.
     *
     * @return list<string>
     */
    public static function monthsRules(): array
    {
        return ['sometimes', 'required', 'integer', 'min:1', 'max:'.self::MAX_MONTHS];
    }

    /**
     * Yangi muddat: faol obunaning qolgan kunlari kuyib ketmaydi, oylar ustiga qo'shiladi.
     */
    public static function expiryAfter(?self $existing, int $months): ?CarbonInterface
    {
        if ($existing !== null && $existing->expires_at === null) {
            return null;
        }

        $start = $existing?->isActive() ? $existing->expires_at->copy() : now();

        return $start->addMonths($months);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * `purchasable.user` is eager-loaded per morph type here (morphWith)
     * instead of via a bare `with('purchasable.user')` string, because one
     * of the morph types — User itself, for teacher subscriptions — has no
     * `user()` relation and would blow up a naive nested eager load.
     */
    public function purchasable(): MorphTo
    {
        return $this->morphTo()->morphWith([
            Section::class => ['user'],
            Book::class => ['user'],
            DtmTest::class => ['user'],
            SertifikatTest::class => ['user'],
            LanguageExamTest::class => ['user'],
        ]);
    }

    /**
     * Null expires_at means "never expires" (DTM/sertifikat/til imtihoni
     * testlari — bir martalik xarid). Otherwise active until that moment.
     */
    public function isActive(): bool
    {
        return $this->expires_at === null || $this->expires_at->isFuture();
    }
}
