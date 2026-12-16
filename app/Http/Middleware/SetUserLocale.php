<?php

namespace App\Http\Middleware;

use App\Support\Localized;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Kabinet (va boshqa barcha web sahifalar) tili: foydalanuvchi saqlagan
 * til (users.locale), bo'lmasa sessiyadagi oxirgi tanlangan til
 * (SetPublicLocale::SESSION_KEY), bo'lmasa standart o'zbekcha. Ochiq
 * sahifalardagi "public.locale" route middleware'i bundan keyin ishlab,
 * tilni manzilga qarab qayta o'rnatadi.
 */
class SetUserLocale
{
    /**
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $locale = $request->user()?->locale
            ?? ($request->hasSession() ? $request->session()->get(SetPublicLocale::SESSION_KEY) : null);

        if (is_string($locale) && in_array($locale, Localized::LOCALES, true)) {
            app()->setLocale($locale);
        }

        return $next($request);
    }
}
