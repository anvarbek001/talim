<?php

namespace App\Http\Controllers\Concerns;

use App\Models\Group;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\Auth;

/**
 * Obuna tugagani sabab qulflangan guruhda (qarang: Group::isLocked())
 * jonli dars, a'zo qo'shish va kirish to'xtatiladi. Guruhni o'chirish,
 * a'zoni chiqarish, boshlangan darsni tugatish esa ochiq qoladi.
 */
trait GuardsLockedGroups
{
    protected function abortIfGroupLocked(Group $group): void
    {
        if (! $group->isLocked()) {
            return;
        }

        $isTeacher = $group->isTeacher(Auth::user());
        $message = $isTeacher
            ? __('Bu guruh vaqtincha yopiq: obunangiz tugagan. Guruhdan foydalanish uchun tarifni yangilang.')
            : __("Bu guruh vaqtincha yopiq: o'qituvchining obunasi tugagan.");

        if (request()->expectsJson()) {
            throw new HttpResponseException(response()->json([
                'message' => $message,
                'upgrade_url' => $isTeacher ? route('teacher-plans.index') : null,
            ], 403));
        }

        throw new HttpResponseException(
            redirect()->route($isTeacher ? 'groups.index' : 'student-groups.index')->with('error', $message)
        );
    }
}
