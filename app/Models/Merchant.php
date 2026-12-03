<?php

namespace App\Models;

use Database\Factories\MerchantFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

/**
 * Talim'ning Click to'lov tizimidan API orqali foydalanadigan tashqi loyiha.
 */
class Merchant extends Model
{
    /** @use HasFactory<MerchantFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'api_key_hash',
        'secret',
        'callback_url',
        'return_url',
        'is_active',
    ];

    protected $hidden = [
        'api_key_hash',
        'secret',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'secret' => 'encrypted',
            'is_active' => 'boolean',
        ];
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(ClickTransaction::class);
    }

    public static function hashApiKey(string $apiKey): string
    {
        return hash('sha256', $apiKey);
    }

    public static function findActiveByApiKey(string $apiKey): ?self
    {
        return static::where('api_key_hash', static::hashApiKey($apiKey))
            ->where('is_active', true)
            ->first();
    }

    /**
     * Yangi merchant yaratadi va ochiq API kalitni qaytaradi —
     * u faqat shu yerda bir marta ko'rinadi.
     *
     * @param  array<string, mixed>  $attributes
     * @return array{merchant: self, api_key: string}
     */
    public static function register(array $attributes): array
    {
        $apiKey = 'tk_'.Str::random(40);

        $merchant = static::create($attributes + [
            'api_key_hash' => static::hashApiKey($apiKey),
            'secret' => Str::random(48),
        ]);

        return ['merchant' => $merchant, 'api_key' => $apiKey];
    }

    public function sign(string $payload): string
    {
        return hash_hmac('sha256', $payload, $this->secret);
    }
}
