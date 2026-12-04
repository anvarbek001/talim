<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * "Qiziqarli darslar" (anagramma, ha/yo'q o'yinlari) — OTM bo'limida ham,
 * o'qituvchi panelida ham ishlatiladi. O'quvchi va admin o'z bosh
 * sahifasiga qaytariladi.
 */
class EnsureUserCanUseInterestingLessons
{
    /**
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && ! $user->isUniversityUser() && ! $user->hasRole('teacher')) {
            return redirect()->route($user->hasRole('admin') ? 'admin.dashboard' : 'student_dashboard');
        }

        return $next($request);
    }
}
