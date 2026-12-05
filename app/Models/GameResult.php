<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GameResult extends Model
{
    protected $fillable = ['game_set_id', 'player_name', 'score', 'correct', 'total', 'wrong_answers'];

    protected function casts(): array
    {
        return [
            'wrong_answers' => 'array',
        ];
    }

    public function gameSet(): BelongsTo
    {
        return $this->belongsTo(GameSet::class);
    }
}
