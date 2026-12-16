<?php

namespace App\Http\Middleware;

use App\Support\Localized;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Ochiq sahifalarning /ru/... nusxasi uchun tilni rus tiliga o'tkazadi.
 * Prefiksiz manzillar o'zbekcha (asosiy til) qoladi. Tanlangan til
 * sessiyada eslab qolinadi — kirish/ro'yxatdan o'tish sahifalari
 * ("public.locale:session") shu tilda ochiladi, ?lang=ru|uz bilan almashtiriladi.
 */
class SetPublicLocale
{
    public const FROM_SESSION = 'session';

    public const SESSION_KEY = 'public_locale';

    /**
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string $locale = 'uz'): Response
    {
        if ($locale === self::FROM_SESSION) {
            $requested = $request->query('lang');

            if (is_string($requested) && in_array($requested, Localized::LOCALES, true) && $request->hasSession()) {
                $request->session()->put(self::SESSION_KEY, $requested);
            }

            $locale = $request->hasSession()
                ? (string) $request->session()->get(self::SESSION_KEY, Localized::DEFAULT_LOCALE)
                : Localized::DEFAULT_LOCALE;
        } elseif ($request->hasSession() && in_array($locale, Localized::LOCALES, true)) {
            $request->session()->put(self::SESSION_KEY, $locale);
        }

        if (in_array($locale, Localized::LOCALES, true)) {
            app()->setLocale($locale);
        }

        return $next($request);
    }
}
