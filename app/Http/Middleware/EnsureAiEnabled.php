<?php

namespace App\Http\Middleware;

use App\Models\Setting;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAiEnabled
{
    /**
     * SI bo'limi admin SI'ni yoqqan bo'lsa obunachiga (Premium o'qituvchi yoki obunasi
     * bor o'quvchi), bepul sinovi qolgan foydalanuvchiga, adminga va o'z Claude kalitini
     * ulaganga ochiladi. Sinovni ishlatib bo'lgan foydalanuvchiga Premium taklif qilinadi.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user?->canUseAi()) {
            return $next($request);
        }

        abort_unless($user !== null && Setting::aiEnabled(), 404);

        $message = $user->hasRole('teacher')
            ? __("Bepul SI sinovidan foydalandingiz. SI'dan doimiy foydalanish uchun Premium paketni faollashtiring.")
            : __("Bepul SI sinovidan foydalandingiz. SI'dan doimiy foydalanish uchun biror o'qituvchiga obuna bo'ling.");

        if ($request->expectsJson()) {
            return response()->json(['message' => $message, 'upgrade_url' => $user->aiUpgradeUrl()], 403);
        }

        if ($request->isMethod('GET')) {
            return redirect()->to($user->aiUpgradeUrl())->with('error', $message);
        }

        return back()->with('error', $message)->with('ai_error', $message);
    }
}
