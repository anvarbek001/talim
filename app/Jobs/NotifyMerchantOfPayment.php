<?php

namespace App\Jobs;

use App\Http\Resources\MerchantPaymentResource;
use App\Models\ClickTransaction;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Http;

/**
 * Tashqi loyihaning callback_url manziliga to'lov natijasini yuboradi.
 *
 * So'rov tanasi HMAC-SHA256 (merchant secret bilan) orqali imzolanadi va
 * `X-Talim-Signature` sarlavhasida yuboriladi. Merchant 2xx qaytarmaguncha
 * bir necha marta qayta uriniladi.
 */
class NotifyMerchantOfPayment implements ShouldQueue
{
    use Queueable;

    public int $tries = 6;

    public function __construct(public ClickTransaction $transaction) {}

    /**
     * @return list<int>
     */
    public function backoff(): array
    {
        return [10, 60, 300, 900, 3600];
    }

    public function handle(): void
    {
        $merchant = $this->transaction->merchant;

        if (! $merchant?->callback_url) {
            return;
        }

        $body = json_encode([
            'event' => 'payment.'.$this->transaction->status,
            'sent_at' => now()->toIso8601String(),
            'payment' => (new MerchantPaymentResource($this->transaction))->resolve(),
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

        Http::timeout(10)
            ->withHeaders(['X-Talim-Signature' => $merchant->sign($body)])
            ->withBody($body, 'application/json')
            ->post($merchant->callback_url)
            ->throw();

        $this->transaction->update(['callback_delivered_at' => now()]);
    }
}
