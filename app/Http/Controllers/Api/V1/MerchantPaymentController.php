<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMerchantPaymentRequest;
use App\Http\Resources\MerchantPaymentResource;
use App\Models\ClickTransaction;
use App\Models\Merchant;
use App\Services\ClickPaymentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Tashqi loyihalar uchun Click to'lov API'si.
 */
class MerchantPaymentController extends Controller
{
    public function __construct(protected ClickPaymentService $clickServ) {}

    /**
     * Yangi to'lov yaratadi va foydalanuvchi yo'naltiriladigan checkout_url qaytaradi.
     */
    public function store(StoreMerchantPaymentRequest $request): JsonResponse
    {
        $transaction = $this->clickServ->initiateForMerchant($this->merchant($request), $request->validated());

        return (new MerchantPaymentResource($transaction))
            ->response()
            ->setStatusCode($transaction->wasRecentlyCreated ? 201 : 200);
    }

    /**
     * To'lov holatini ID yoki order_id bo'yicha qaytaradi.
     */
    public function show(Request $request, string $payment): MerchantPaymentResource
    {
        $transaction = ClickTransaction::where('merchant_id', $this->merchant($request)->id)
            ->where(fn ($query) => $query
                ->where('external_order_id', $payment)
                ->when(ctype_digit($payment), fn ($q) => $q->orWhere('id', (int) $payment)))
            ->firstOrFail();

        return new MerchantPaymentResource($transaction);
    }

    protected function merchant(Request $request): Merchant
    {
        return $request->attributes->get('merchant');
    }
}
