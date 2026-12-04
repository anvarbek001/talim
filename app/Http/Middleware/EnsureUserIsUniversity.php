<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * "OTMlar uchun" bo'limi — faqat universitetga biriktirilgan (university_id
 * bor) foydalanuvchilar kira oladi. O'qituvchi/o'quvchi hisobi bilan
 * kelganlar o'z bo'limining bosh sahifasiga qaytariladi.
 */
class EnsureUserIsUniversity
{
    /**
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && ! $user->isUniversityUser()) {
            return redirect()->route($user->hasRole('admin') ? 'admin.dashboard' : 'dashboard');
        }

        return $next($request);
    }
}
