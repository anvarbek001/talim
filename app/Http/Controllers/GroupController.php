<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\GuardsLockedGroups;
use App\Http\Requests\GroupInviteRequest;
use App\Http\Requests\GroupRequest;
use App\Models\Group;
use App\Models\User;
use App\Services\GroupAssignmentService;
use App\Services\GroupService;
use App\Services\LiveLimitService;
use App\Services\LiveSessionService;
use App\Services\ReferenceDataService;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\Auth;

class GroupController extends Controller
{
    use GuardsLockedGroups;

    public function __construct(
        protected GroupService $groupServ,
        protected LiveSessionService $liveSessionServ,
        protected ReferenceDataService $referenceDataServ,
        protected GroupAssignmentService $assignmentServ,
        protected LiveLimitService $liveLimitServ,
    ) {}

    public static function middleware(): array
    {
        return ['auth', 'live.enabled'];
    }

    public function index()
    {
        $groups = $this->groupServ->groupsForTeacher(Auth::id());
        $slotsUsed = Auth::user()->groupSlotsUsed();
        $slotLimit = Auth::user()->groupSlotLimit();
        $hasActivePlan = Auth::user()->activeGroupPlan() !== null || Auth::user()->hasAllAccess();

        return view('groups.index', compact('groups', 'slotsUsed', 'slotLimit', 'hasActivePlan'));
    }

    public function create()
    {
        $this->authorizeSlotAvailable();

        $sciences = $this->referenceDataServ->sciences();

        return view('groups.create', compact('sciences'));
    }

    public function store(GroupRequest $request)
    {
        $this->authorizeSlotAvailable();

        $group = $this->groupServ->createGroup($request->validated(), Auth::id());

        return redirect()->route('groups.show', $group)->with('success', __("Guruh yaratildi. Endi o'quvchilarni taklif qiling."));
    }

    public function show(Group $group)
    {
        $this->authorizeAccess($group);

        $group->load(['members', 'science', 'teacher']);
        $isTeacher = $group->isTeacher(Auth::user());
        $isLocked = $group->isLocked();

        // O'qituvchi qulflangan guruhini ko'ra oladi (o'chirish, a'zolarni
        // boshqarish uchun), o'quvchi esa obuna yangilanmaguncha kira olmaydi.
        if (! $isTeacher) {
            $this->abortIfGroupLocked($group);
        }
        $sessions = $this->liveSessionServ->sessionsForGroup($group);
        $inviteLink = $this->groupServ->inviteLink($group);
        $liveLimit = $isTeacher ? $this->liveLimitServ->summary($group->teacher) : null;

        $assignments = $isTeacher
            ? $this->assignmentServ->progressFor($group)
            : $this->assignmentServ->forStudent(Auth::user())->filter(fn (array $row) => (int) $row['assignment']->group_id === (int) $group->id)->values();
        $assignableTests = $isTeacher ? $this->assignmentServ->assignableTestsFor(Auth::user()) : collect();

        return view('groups.show', compact('group', 'isTeacher', 'isLocked', 'sessions', 'inviteLink', 'assignments', 'assignableTests', 'liveLimit'));
    }

    public function addMember(GroupInviteRequest $request, Group $group)
    {
        $this->authorizeTeacher($group);
        $this->abortIfGroupLocked($group);

        $result = $this->groupServ->inviteByEmail($group, $request->validated()['email'], Auth::id());

        $message = $result === 'added'
            ? "O'quvchi guruhga qo'shildi."
            : 'Taklif email orqali yuborildi — ro\'yxatdan o\'tgach avtomatik qo\'shiladi.';

        return back()->with('success', $message);
    }

    public function removeMember(Group $group, User $member)
    {
        $this->authorizeTeacher($group);

        $this->groupServ->removeMember($group, $member);

        return back()->with('success', __("O'quvchi guruhdan chiqarildi."));
    }

    public function destroy(Group $group)
    {
        $this->authorizeTeacher($group);

        $group->delete();

        return redirect()->route('groups.index')->with('success', __("Guruh o'chirildi."));
    }

    protected function authorizeTeacher(Group $group): void
    {
        abort_unless($group->isTeacher(Auth::user()), 403);
    }

    protected function authorizeAccess(Group $group): void
    {
        abort_unless($group->hasMember(Auth::user()), 403);
    }

    /**
     * Guruh yaratishdan oldingi tarif tekshiruvi — joriy tarifda bo'sh joy
     * qolmagan bo'lsa (yoki tarif umuman tanlanmagan bo'lsa), tarif sahifasiga
     * yo'naltiradi. Frontendda tugma allaqachon bloklangan bo'ladi — bu
     * to'g'ridan-to'g'ri URL orqali kirishga qarshi himoya qatlami.
     */
    protected function authorizeSlotAvailable(): void
    {
        if (Auth::user()->groupSlotsRemaining() > 0) {
            return;
        }

        // abort()ga Response berib bo'lmaydi — HttpResponseException shu
        // response'ni to'g'ridan-to'g'ri qaytarib, controllerni to'xtatadi.
        throw new HttpResponseException(
            redirect()->route('group-plans.index')
                ->with('error', __('Guruh yaratish uchun tarif tanlang yoki mavjud tarifingizni oshiring.'))
        );
    }
}
