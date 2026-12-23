<?php

namespace App\Http\Requests;

use App\Services\ClickPaymentService;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreMerchantPaymentRequest extends FormRequest
{
    public const MAX_AMOUNT = 100_000_000;

    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'amount' => ['required', 'integer', 'min:'.ClickPaymentService::MIN_TOPUP_AMOUNT, 'max:'.self::MAX_AMOUNT],
            'user_id' => ['required', 'string', 'max:100'],
            'order_id' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:255'],
            'return_url' => ['nullable', 'url:http,https', 'max:255'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'amount.min' => 'Eng kamida '.number_format(ClickPaymentService::MIN_TOPUP_AMOUNT, 0, '.', ' ').' so\'m to\'lash mumkin.',
            'amount.max' => 'Eng ko\'pi bilan '.number_format(self::MAX_AMOUNT, 0, '.', ' ').' so\'m to\'lash mumkin.',
        ];
    }
}
