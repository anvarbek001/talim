<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\AdminController;
use App\Http\Controllers\Controller;
use App\Models\TeacherEarning;
use App\Models\TeacherPayout;
use App\Models\User;
use App\Services\StudentPaymentService;
use App\Services\TeacherEarningService;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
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

        $tabs = ['teachers' => "O'qituvchilar", 'earnings' => 'Daromadlar', 'payouts' => 'Berilgan pullar'];
        $tab = $request->query('tab');
        $tab = is_string($tab) && isset($tabs[$tab]) ? $tab : ($teacherId ? 'earnings' : 'teachers');

        return view('admin.payouts.index', [
            'tab' => $tab,
            'tabs' => $tabs,
            'teachers' => $teachers,
            'earnings' => $earnings,
            'payouts' => $payouts,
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
