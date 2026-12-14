<?php

namespace App\Mcp\Tools\Concerns;

use App\Models\User;
use Laravel\Mcp\Request;

/**
 * Asbob kim uchun: o'qituvchi yoki o'quvchi. OTM hisoblari platformaning bu qismiga kirmaydi.
 */
trait ChecksAudience
{
    protected function isTeacher(?User $user): bool
    {
        return $user !== null && ! $user->isUniversityUser() && $user->hasRole('teacher');
    }

    protected function isStudent(?User $user): bool
    {
        return $user !== null && ! $user->isUniversityUser() && ! $user->hasRole('teacher');
    }

    protected function teacherFrom(Request $request): ?User
    {
        $user = $request->user();

        return $user instanceof User && $this->isTeacher($user) ? $user : null;
    }

    protected function studentFrom(Request $request): ?User
    {
        $user = $request->user();

        return $user instanceof User && $this->isStudent($user) ? $user : null;
    }
}
