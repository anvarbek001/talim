<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * "O'qituvchi va o'quvchilar uchun" bo'limi — OTM hisobi (university_id
 * bor) bilan kirganlar bu yerga kira olmaydi va OTM bo'limiga qaytariladi.
 * Mehmonlar o'tkazib yuboriladi — ularni `auth` middleware'i to'xtatadi.
 */
class EnsureUserIsPlatformMember
{
    /**
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user()?->isUniversityUser()) {
            return redirect()->route('universities.index');
        }

        return $next($request);
    }
}
