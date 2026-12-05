<?php

namespace App\Models;

use Database\Factories\TeacherEarningFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

/**
 * O'qituvchi resursi sotilganda uning hisobiga tushgan daromad yozuvi.
 * `price` — xaridor to'lagan summa, `amount` — o'qituvchiga tushgan ulush.
 */
class TeacherEarning extends Model
{
    /** @use HasFactory<TeacherEarningFactory> */
    use HasFactory;

    public const SOURCE_BALANCE = 'balance';

    public const SOURCE_CLICK = 'click';

    protected $fillable = [
        'teacher_id',
        'buyer_id',
        'purchase_id',
        'purchasable_type',
        'purchasable_id',
        'price',
        'amount',
        'source',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'amount' => 'integer',
        ];
    }

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function buyer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'buyer_id');
    }

    public function purchasable(): MorphTo
    {
        return $this->morphTo();
    }
}
