<?php

namespace App\Models;

use App\Contracts\Purchasable;
use App\Contracts\Searchable;
use App\Contracts\Subscribable;
use App\Contracts\TeacherOwned;
use App\Models\Concerns\IsPurchasable;
use App\Models\Concerns\IsSearchable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Book extends Model implements Purchasable, Searchable, Subscribable, TeacherOwned
{
    use IsPurchasable, IsSearchable;

    protected $fillable = [
        'user_id',
        'title',
        'description',
        'price',
    ];

    /**
     * @return array<string, int>
     */
    public function searchableColumns(): array
    {
        return ['title' => 3, 'description' => 1];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function files(): HasMany
    {
        return $this->hasMany(BookFile::class);
    }

    public function teacherId(): int
    {
        return $this->user_id;
    }
}
