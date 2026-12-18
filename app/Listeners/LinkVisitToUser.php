<?php

namespace App\Listeners;

use App\Http\Middleware\TrackVisit;
use App\Models\PlatformClick;
use App\Models\Visit;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Registered;

/**
 * Mehmon ro'yxatdan o'tsa yoki kirsa, joriy tashrif (TrackVisit) shunga
 * belgilanadi — hisobotda "ro'yxatdan o'tmay ketgan" deb sanalmaydi.
 */
class LinkVisitToUser
{
    public const SIGNED_UP_FLASH = 'analytics_signed_up';

    public function handle(Login|Registered $event): void
    {
        $request = request();

        if (! $request->hasSession()) {
            return;
        }

        $isSignUp = $event instanceof Registered;

        if ($isSignUp) {
            $request->session()->flash(self::SIGNED_UP_FLASH, true);

            if ($clickId = $request->session()->get(PlatformClick::SESSION_KEY)) {
                rescue(fn () => PlatformClick::whereKey($clickId)->whereNull('registered_at')->update(['registered_at' => now()]));
            }
        }

        $visitId = $request->session()->get(TrackVisit::SESSION_KEY);
        $column = $isSignUp ? 'registered_at' : 'logged_in_at';

        if ($visitId) {
            rescue(fn () => Visit::whereKey($visitId)->whereNull($column)->update([$column => now()]));
        }
    }
}
