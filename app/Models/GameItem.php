<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GameItem extends Model
{
    protected $fillable = ['game_set_id', 'data'];

    protected function casts(): array
    {
        return [
            'data' => 'array',
        ];
    }

    public function gameSet(): BelongsTo
    {
        return $this->belongsTo(GameSet::class);
    }
}
