<?php

namespace App\Models;

use Database\Factories\SaleFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

/**
 * Har bir sotuvning o'zgarmas yozuvi: to'langan summa qanday taqsimlangani.
 * `Purchase` obuna yangilanganda ustidan yoziladi, bu jadval esa tarixni saqlaydi.
 * price = click_fee + tax + teacher_amount + platform_amount.
 */
class Sale extends Model
{
    /** @use HasFactory<SaleFactory> */
    use HasFactory;

    protected $fillable = [
        'buyer_id',
        'teacher_id',
        'purchasable_type',
        'purchasable_id',
        'price',
        'click_fee',
        'tax',
        'teacher_amount',
        'platform_amount',
        'source',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'click_fee' => 'integer',
            'tax' => 'integer',
            'teacher_amount' => 'integer',
            'platform_amount' => 'integer',
        ];
    }

    public function buyer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'buyer_id');
    }

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function purchasable(): MorphTo
    {
        return $this->morphTo();
    }
}
