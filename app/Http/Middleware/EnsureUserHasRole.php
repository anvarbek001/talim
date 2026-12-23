<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Sahifani faqat ko'rsatilgan rol(lar) egalari ochadi: `role:teacher,inspector`.
 * Admin hamma joyga kira oladi. Rolsiz hisob rol tanlash sahifasiga,
 * boshqa roldagi foydalanuvchi esa o'z kabinetiga yuboriladi (GET bo'lmagan
 * so'rovlarda — 403).
 */
class EnsureUserHasRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user || $user->hasRole('admin') || $user->hasAnyRole($roles)) {
            return $next($request);
        }

        if ($user->needsRole()) {
            return redirect()->route('role.choose');
        }

        abort_unless($request->isMethod('GET') && ! $request->expectsJson(), 403);

        return redirect()->route($user->homeRouteName());
    }
}
