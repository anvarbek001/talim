<?php

namespace App\Services;

use App\Contracts\Purchasable;
use App\Models\Purchase;
use App\Models\Sale;
use App\Support\SaleFees;

/**
 * Sotuvni qayd etadi: o'qituvchiga ulushini o'tkazadi va summa qanday
 * taqsimlanganini (Click, soliq, o'qituvchi, platforma) yozib qo'yadi.
 */
class SaleService
{
    public function __construct(protected TeacherEarningService $earningServ) {}

    /**
     * Chaqiruvchi tranzaksiya ichida ishlatishi kerak (xarid, balans va yozuv birga saqlansin).
     */
    public function record(Purchase $purchase, Purchasable $purchasable, int $price, string $source): ?Sale
    {
        if ($price <= 0) {
            return null;
        }

        $earning = $this->earningServ->creditForPurchase($purchase, $purchasable, $price, $source);
        $clickFee = SaleFees::clickFee($price);
        $tax = SaleFees::tax($price);
        $teacherAmount = (int) $earning?->amount;

        return Sale::create([
            'buyer_id' => $purchase->user_id,
            'teacher_id' => $earning?->teacher_id,
            'purchasable_type' => $purchasable::class,
            'purchasable_id' => $purchasable->getKey(),
            'price' => $price,
            'click_fee' => $clickFee,
            'tax' => $tax,
            'teacher_amount' => $teacherAmount,
            'platform_amount' => $price - $clickFee - $tax - $teacherAmount,
            'source' => $source,
        ]);
    }
}
