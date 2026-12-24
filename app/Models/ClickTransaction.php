<?php

namespace App\Models;

use App\Jobs\NotifyTelegramAdmins;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class ClickTransaction extends Model
{
    protected $fillable = [
        'user_id',
        'merchant_id',
        'external_user_id',
        'external_order_id',
        'type',
        'purchasable_type',
        'purchasable_id',
        'amount',
        'months',
        'description',
        'return_url',
        'click_trans_id',
        'click_paydoc_id',
        'merchant_prepare_id',
        'status',
        'error_code',
        'error_note',
        'callback_delivered_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'months' => 'integer',
            'callback_delivered_at' => 'datetime',
        ];
    }

    /**
     * To'lov "paid" holatiga o'tganda adminlarning Telegram botiga xabar ketadi.
     */
    protected static function booted(): void
    {
        static::updated(function (ClickTransaction $transaction) {
            if ($transaction->wasChanged('status') && $transaction->isPaid()) {
                NotifyTelegramAdmins::dispatchAfterResponse(NotifyTelegramAdmins::NEW_PAYMENT, $transaction->id);
            }
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function merchant(): BelongsTo
    {
        return $this->belongsTo(Merchant::class);
    }

    public function purchasable(): MorphTo
    {
        return $this->morphTo();
    }

    public function isPaid(): bool
    {
        return $this->status === 'paid';
    }
}
