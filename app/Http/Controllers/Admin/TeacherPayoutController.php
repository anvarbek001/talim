<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\AdminController;
use App\Http\Controllers\Controller;
use App\Models\PayoutRequest;
use App\Models\TeacherEarning;
use App\Models\TeacherPayout;
use App\Models\User;
use App\Services\StudentPaymentService;
use App\Services\TeacherEarningService;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Admin → "O'qituvchi hisoblari": har bir o'qituvchining daromadi, berilgan
 * va berilishi kerak bo'lgan summa. Admin pul berganda shu yerda qayd etadi.
 */
class TeacherPayoutController extends Controller implements HasMiddleware
{
    public function __construct(protected TeacherEarningService $earningServ) {}

    public static function middleware(): array
    {
        return ['auth', 'admin'];
    }

    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $teacherId = $request->integer('teacher') ?: null;

        $teachers = User::role('teacher')
            ->when($q !== '', fn ($query) => $query->where(fn ($inner) => $inner
                ->where('name', 'like', "%{$q}%")
                ->orWhere('email', 'like', "%{$q}%")))
            ->withSum('teacherEarnings as earned_total', 'amount')
            ->withSum('teacherPayouts as paid_total', 'amount')
            ->withCount('teacherEarnings as sales_count')
            ->orderByDesc('earned_total')
            ->orderBy('name')
            ->paginate(AdminController::PER_PAGE)
            ->withQueryString();

        $teachers->getCollection()->each(function (User $teacher): void {
            $unpaid = (int) $teacher->earned_total - (int) $teacher->paid_total;
            $teacher->withdrawable = max(0, min($unpaid, (int) $teacher->balance));
        });

        $earnings = TeacherEarning::with(['teacher', 'buyer', 'purchasable'])
            ->when($teacherId, fn ($query) => $query->where('teacher_id', $teacherId))
            ->latest()
            ->paginate(AdminController::PER_PAGE, pageName: 'earnings')
            ->withQueryString();

        $payouts = TeacherPayout::with(['teacher', 'admin'])
            ->when($teacherId, fn ($query) => $query->where('teacher_id', $teacherId))
            ->latest()
            ->paginate(AdminController::PER_PAGE, pageName: 'payouts')
            ->withQueryString();

        $payoutRequests = PayoutRequest::with('teacher')
            ->when($teacherId, fn ($query) => $query->where('teacher_id', $teacherId))
            ->orderByRaw('CASE WHEN status = ? THEN 0 ELSE 1 END', [PayoutRequest::STATUS_PENDING])
            ->latest()
            ->paginate(AdminController::PER_PAGE, pageName: 'requests')
            ->withQueryString();

        $pendingRequestsCount = PayoutRequest::where('status', PayoutRequest::STATUS_PENDING)->count();

        $tabs = ['requests' => "So'rovlar", 'teachers' => "O'qituvchilar", 'earnings' => 'Daromadlar', 'payouts' => 'Berilgan pullar'];
        $tab = $request->query('tab');
        $tab = is_string($tab) && isset($tabs[$tab]) ? $tab : ($teacherId ? 'earnings' : ($pendingRequestsCount > 0 ? 'requests' : 'teachers'));

        return view('admin.payouts.index', [
            'tab' => $tab,
            'tabs' => $tabs,
            'teachers' => $teachers,
            'earnings' => $earnings,
            'payouts' => $payouts,
            'payoutRequests' => $payoutRequests,
            'pendingRequestsCount' => $pendingRequestsCount,
            'selectedTeacher' => $teacherId ? User::find($teacherId) : null,
            'totalOwed' => $this->totalOwed(),
            'totalEarned' => (int) TeacherEarning::sum('amount'),
            'totalPaidOut' => (int) TeacherPayout::sum('amount'),
            'typeLabels' => StudentPaymentService::TYPE_LABELS,
        ]);
    }

    public function store(Request $request, User $teacher): RedirectResponse
    {
        abort_unless($teacher->hasRole('teacher'), 404);

        $validated = $request->validate([
            'amount' => ['required', 'integer', 'min:1'],
            'note' => ['nullable', 'string', 'max:255'],
        ], [
            'amount.required' => 'Berilgan summani kiriting.',
            'amount.integer' => "Summa butun son bo'lishi kerak.",
            'amount.min' => "Summa 0 dan katta bo'lishi kerak.",
        ]);

        try {
            $this->earningServ->recordPayout($teacher, $request->user(), (int) $validated['amount'], $validated['note'] ?? null);
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', "{$teacher->name} uchun ".number_format((int) $validated['amount'], 0, '.', ' ')." so'm berildi deb qayd etildi");
    }

    /**
     * Admin so'ralgan summani kartaga o'tkazdi: TeacherPayout yoziladi (balansdan yechiladi)
     * va so'rov "To'landi" bo'ladi.
     */
    public function markRequestPaid(Request $request, PayoutRequest $payoutRequest): RedirectResponse
    {
        if (! $payoutRequest->isPending()) {
            return back()->with('error', "Bu so'rov allaqachon yakunlangan.");
        }

        try {
            DB::transaction(function () use ($request, $payoutRequest): void {
                $locked = PayoutRequest::whereKey($payoutRequest->id)->lockForUpdate()->firstOrFail();
                abort_unless($locked->isPending(), 409);

                $payout = $this->earningServ->recordPayout(
                    $locked->teacher,
                    $request->user(),
                    $locked->amount,
                    "So'rov #{$locked->id}: karta ".$locked->maskedCard(),
                );

                $locked->update([
                    'status' => PayoutRequest::STATUS_PAID,
                    'processed_by' => $request->user()->id,
                    'teacher_payout_id' => $payout->id,
                    'processed_at' => now(),
                ]);
            });
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', "{$payoutRequest->teacher?->name} so'rovi to'landi deb belgilandi: ".number_format($payoutRequest->amount, 0, '.', ' ')." so'm");
    }

    public function rejectRequest(Request $request, PayoutRequest $payoutRequest): RedirectResponse
    {
        $validated = $request->validate([
            'admin_note' => ['required', 'string', 'max:255'],
        ], [
            'admin_note.required' => 'Rad etish sababini yozing — o\'qituvchi uni ko\'radi.',
        ]);

        if (! $payoutRequest->isPending()) {
            return back()->with('error', "Bu so'rov allaqachon yakunlangan.");
        }

        $payoutRequest->update([
            'status' => PayoutRequest::STATUS_REJECTED,
            'admin_note' => $validated['admin_note'],
            'processed_by' => $request->user()->id,
            'processed_at' => now(),
        ]);

        return back()->with('success', "So'rov rad etildi.");
    }

    /**
     * Barcha o'qituvchilarga hali berilmagan (berilishi mumkin) jami summa.
     */
    protected function totalOwed(): int
    {
        return (int) User::role('teacher')
            ->withSum('teacherEarnings as earned_total', 'amount')
            ->withSum('teacherPayouts as paid_total', 'amount')
            ->get(['id', 'balance'])
            ->sum(fn (User $teacher) => max(0, min((int) $teacher->earned_total - (int) $teacher->paid_total, (int) $teacher->balance)));
    }
}
