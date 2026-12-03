<?php

namespace App\Http\Resources;

use App\Models\ClickTransaction;
use App\Services\ClickPaymentService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin ClickTransaction
 */
class MerchantPaymentResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(?Request $request = null): array
    {
        $isPayable = in_array($this->status, ['pending', 'prepared'], true);

        return [
            'id' => $this->id,
            'order_id' => $this->external_order_id,
            'user_id' => $this->external_user_id,
            'amount' => (int) $this->amount,
            'currency' => 'UZS',
            'description' => $this->description,
            'status' => $this->status,
            'checkout_url' => $isPayable ? app(ClickPaymentService::class)->checkoutUrl($this->resource) : null,
            'click_trans_id' => $this->click_trans_id,
            'click_paydoc_id' => $this->click_paydoc_id,
            'error_code' => $this->error_code,
            'error_note' => $this->error_note,
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
