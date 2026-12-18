<?php

namespace App\Http\Controllers;

use App\Http\Middleware\TrackVisit;
use App\Models\PlatformClick;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Str;

/**
 * Ijtimoiy tarmoqlarga qo'yiladigan havolalar (/instagram, /telegram, ...):
 * kirishni yozib qo'yadi va bosh sahifaga o'tkazadi.
 */
class PlatformLinkController extends Controller
{
    public const VISITOR_COOKIE = 'dq_visitor';

    protected const COOKIE_MINUTES = 60 * 24 * 365;

    public function __invoke(Request $request, string $platform): RedirectResponse
    {
        if ($request->isMethod('GET') && ! TrackVisit::isBot($request)) {
            // Statistika xatosi mehmonning saytga kirishiga to'sqinlik qilmasligi kerak.
            rescue(fn () => $this->record($request, $platform));
        }

        return redirect()->route('welcome', ['utm_source' => $platform])
            ->header('X-Robots-Tag', 'noindex');
    }

    protected function record(Request $request, string $platform): void
    {
        $visitorId = $request->cookie(self::VISITOR_COOKIE);
        $visitorId = is_string($visitorId) && Str::isUuid($visitorId) ? $visitorId : (string) Str::uuid();

        Cookie::queue(self::VISITOR_COOKIE, $visitorId, self::COOKIE_MINUTES);

        $click = PlatformClick::create([
            'platform' => $platform,
            'visitor_id' => $visitorId,
            'is_mobile' => TrackVisit::isMobile($request),
        ]);

        $request->session()->put(PlatformClick::SESSION_KEY, $click->id);
    }
}
