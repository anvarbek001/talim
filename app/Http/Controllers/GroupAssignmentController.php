<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\GuardsLockedGroups;
use App\Http\Requests\GroupAssignmentRequest;
use App\Models\Group;
use App\Models\GroupAssignment;
use App\Services\GroupAssignmentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * Guruhga muddatli test (uyga vazifa) berish va guruh analitikasi — faqat guruh o'qituvchisi uchun.
 */
class GroupAssignmentController extends Controller
{
    use GuardsLockedGroups;

    public function __construct(protected GroupAssignmentService $assignmentServ) {}

    public static function middleware(): array
    {
        return ['auth', 'live.enabled'];
    }

    public function store(GroupAssignmentRequest $request, Group $group): RedirectResponse
    {
        $this->authorizeTeacher($group);
        $this->abortIfGroupLocked($group);

        $this->assignmentServ->assign($group, $request->validated('test'), Carbon::parse($request->validated('due_at')), Auth::user());

        return back()->with('success', __('Vazifa guruhga berildi.'));
    }

    public function destroy(GroupAssignment $assignment): RedirectResponse
    {
        $this->authorizeTeacher($assignment->group);

        $assignment->delete();

        return back()->with('success', __('Vazifa olib tashlandi.'));
    }

    public function analytics(Group $group): View
    {
        $this->authorizeTeacher($group);

        $group->load(['members', 'teacher', 'science']);
        $progress = $this->assignmentServ->progressFor($group);

        return view('groups.analytics', [
            'group' => $group,
            'progress' => $progress,
            'memberSummary' => $this->assignmentServ->memberSummary($group, $progress),
            'hardestQuestions' => $this->assignmentServ->hardestQuestions($group),
        ]);
    }

    protected function authorizeTeacher(Group $group): void
    {
        abort_unless($group->isTeacher(Auth::user()), 403);
    }
}
