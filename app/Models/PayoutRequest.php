<?php

namespace App\Models;

use Database\Factories\PayoutRequestFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * O'qituvchining pul yechib olish so'rovi. Admin pulni kartaga o'tkazib "To'landi" bosganda
 * TeacherPayout yoziladi va balans kamayadi; rad etsa — sababi yoziladi.
 */
class PayoutRequest extends Model
{
    /** @use HasFactory<PayoutRequestFactory> */
    use HasFactory;

    public const STATUS_PENDING = 'pending';

    public const STATUS_PAID = 'paid';

    public const STATUS_REJECTED = 'rejected';

    /** @var array<string, string> */
    public const STATUS_LABELS = [
        self::STATUS_PENDING => "Ko'rib chiqilmoqda",
        self::STATUS_PAID => "To'landi",
        self::STATUS_REJECTED => 'Rad etildi',
    ];

    protected $fillable = [
        'teacher_id',
        'amount',
        'card_number',
        'card_holder',
        'status',
        'admin_note',
        'processed_by',
        'teacher_payout_id',
        'processed_at',
    ];

    protected $hidden = ['card_number'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'amount' => 'integer',
            'card_number' => 'encrypted',
            'processed_at' => 'datetime',
        ];
    }

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function isPending(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }

    /**
     * Kartaning faqat oxirgi 4 raqami: "•••• 1234".
     */
    public function maskedCard(): string
    {
        return '•••• '.substr((string) $this->card_number, -4);
    }

    /**
     * To'liq raqam 4 tadan guruhlab: "8600 1234 5678 9012" (faqat admin uchun).
     */
    public function formattedCard(): string
    {
        return trim(chunk_split((string) $this->card_number, 4, ' '));
    }
}
