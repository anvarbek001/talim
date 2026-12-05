<?php

namespace App\Models;

use App\Enums\GameType;
use Database\Factories\GameSetFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * O'qituvchining bitta o'yin to'plami (masalan "Viktorina — 7-sinf biologiya"):
 * elementlari, QR havolasi (token) va o'quvchilar natijalari.
 */
class GameSet extends Model
{
    /** @use HasFactory<GameSetFactory> */
    use HasFactory;

    protected $fillable = ['user_id', 'game', 'name', 'token'];

    protected function casts(): array
    {
        return [
            'game' => GameType::class,
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(GameItem::class);
    }

    public function results(): HasMany
    {
        return $this->hasMany(GameResult::class);
    }
}
