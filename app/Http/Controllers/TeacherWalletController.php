<?php

namespace App\Http\Controllers;

use App\Models\PayoutRequest;
use App\Models\TeacherEarning;
use App\Models\TeacherPayout;
use App\Services\ClickPaymentService;
use App\Services\StudentPaymentService;
use App\Services\TeacherEarningService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * O'qituvchi paneli → "Hisobim": balans, hisobni to'ldirish, sotuvlardan
 * tushgan daromad va admin bergan pullar tarixi.
 */
class TeacherWalletController extends Controller
{
    public function __construct(protected TeacherEarningService $earningServ) {}

    public function index(Request $request): View
    {
        $teacher = $request->user();
        abort_unless($teacher->hasRole('teacher'), 403);

        $earnings = TeacherEarning::where('teacher_id', $teacher->id)
            ->with(['buyer', 'purchasable'])
            ->latest()
            ->paginate(15, pageName: 'earnings')
            ->withQueryString();

        $payouts = TeacherPayout::where('teacher_id', $teacher->id)
            ->latest()
            ->limit(20)
            ->get();

        return view('teacher.wallet.index', [
            'balance' => (int) $teacher->balance,
            'totalEarned' => $this->earningServ->totalEarned($teacher->id),
            'totalPaidOut' => $this->earningServ->totalPaidOut($teacher->id),
            'withdrawable' => $this->earningServ->withdrawable($teacher),
            'earnings' => $earnings,
            'payouts' => $payouts,
            'payoutRequests' => $teacher->payoutRequests()->latest()->limit(10)->get(),
            'hasPendingRequest' => $teacher->payoutRequests()->where('status', PayoutRequest::STATUS_PENDING)->exists(),
            'typeLabels' => StudentPaymentService::TYPE_LABELS,
            'minTopUp' => ClickPaymentService::MIN_TOPUP_AMOUNT,
        ]);
    }

    /**
     * O'qituvchi daromadini kartasiga o'tkazishni so'raydi. Admin "O'qituvchi hisoblari →
     * So'rovlar"da ko'rib, pulni o'tkazgach "To'landi" bosadi. Bir vaqtda bitta ochiq so'rov.
     */
    public function storePayoutRequest(Request $request): RedirectResponse
    {
        $teacher = $request->user();
        abort_unless($teacher->hasRole('teacher'), 403);

        $request->merge(['card_number' => preg_replace('/\D+/', '', (string) $request->input('card_number'))]);

        $withdrawable = $this->earningServ->withdrawable($teacher);

        $validated = $request->validateWithBag('payoutRequest', [
            'payout_amount' => ['required', 'integer', 'min:1', 'max:'.$withdrawable],
            'card_number' => ['required', 'digits:16'],
            'card_holder' => ['required', 'string', 'max:120'],
        ], [
            'payout_amount.required' => __('Summani kiriting.'),
            'payout_amount.integer' => __("Summa butun son bo'lishi kerak."),
            'payout_amount.min' => __("Summa 0 dan katta bo'lishi kerak."),
            'payout_amount.max' => __("Eng ko'pi bilan :max so'm so'rashingiz mumkin.", ['max' => number_format($withdrawable, 0, '.', ' ')]),
            'card_number.required' => __('Karta raqamini kiriting.'),
            'card_number.digits' => __("Karta raqami 16 ta raqamdan iborat bo'lishi kerak."),
            'card_holder.required' => __('Karta egasining ismini kiriting.'),
        ]);

        if ($teacher->payoutRequests()->where('status', PayoutRequest::STATUS_PENDING)->exists()) {
            return back()->with('error', __("Sizda ko'rib chiqilayotgan so'rov bor. U yakunlangach yangisini yuborishingiz mumkin."));
        }

        $teacher->payoutRequests()->create([
            'amount' => (int) $validated['payout_amount'],
            'card_number' => $validated['card_number'],
            'card_holder' => $validated['card_holder'],
            'status' => PayoutRequest::STATUS_PENDING,
        ]);

        return back()->with('success', __("So'rov yuborildi. Admin ko'rib chiqib, pulni kartangizga o'tkazadi."));
    }
}
