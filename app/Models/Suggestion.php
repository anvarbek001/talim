<?php

namespace App\Models;

use App\Enums\SuggestionStatus;
use App\Enums\SuggestionType;
use Database\Factories\SuggestionFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Foydalanuvchi (o'quvchi, o'qituvchi, OTM) panelidagi tugma orqali
 * yuborilgan taklif yoki kamchilik. Faqat adminlar ko'radi (sayt + Telegram bot).
 */
class Suggestion extends Model
{
    /** @use HasFactory<SuggestionFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id',
        'type',
        'message',
        'page_url',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'type' => SuggestionType::class,
            'status' => SuggestionStatus::class,
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
