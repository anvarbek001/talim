<?php

namespace App\Http\Controllers;

use App\Models\TeacherEarning;
use App\Models\TeacherPayout;
use App\Services\ClickPaymentService;
use App\Services\StudentPaymentService;
use App\Services\TeacherEarningService;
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
            'typeLabels' => StudentPaymentService::TYPE_LABELS,
            'minTopUp' => ClickPaymentService::MIN_TOPUP_AMOUNT,
        ]);
    }
}
