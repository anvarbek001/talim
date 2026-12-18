<?php

namespace App\Http\Middleware;

use App\Models\PlatformClick;
use App\Models\Visit;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

/**
 * Ro'yxatdan o'tmagan mehmonlarning ochiq sahifalardagi tashrifi: qayerdan
 * keldi, qaysi sahifadan kirdi va qaysi sahifada to'xtadi. Bitta sessiya —
 * bitta yozuv (visits). IP manzil saqlanmaydi.
 */
class TrackVisit
{
    public const SESSION_KEY = 'visit_id';

    /** @var list<string> */
    protected const TRACKED_ROUTES = [
        'welcome', 'catalog.*', 'pricing', 'dtm-trial', 'ru.*',
        'login', 'register', 'google.choose-role', 'legal.*',
    ];

    /** @var list<string> */
    protected const REGISTER_ROUTES = ['register', 'google.choose-role'];

    protected const BOT_PATTERN = '/bot|crawl|spider|slurp|preview|curl|wget|python|headless|lighthouse|monitor|facebookexternalhit|whatsapp/i';

    /**
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if ($this->shouldTrack($request, $response)) {
            // Statistika xatosi (masalan migratsiya hali ishlatilmagan) sahifani buzmasligi kerak.
            rescue(fn () => $this->record($request));
        }

        return $response;
    }

    protected function shouldTrack(Request $request, Response $response): bool
    {
        $purpose = (string) ($request->header('Sec-Purpose') ?? $request->header('Purpose'));

        return $request->isMethod('GET')
            && $response->getStatusCode() === 200
            && $request->hasSession()
            && ! $request->user()
            && ! $request->ajax()
            && $request->routeIs(...self::TRACKED_ROUTES)
            && ! str_contains($purpose, 'prefetch')
            && ! self::isBot($request);
    }

    public static function isBot(Request $request): bool
    {
        $userAgent = (string) $request->userAgent();

        return $userAgent === '' || preg_match(self::BOT_PATTERN, $userAgent) === 1;
    }

    public static function isMobile(Request $request): bool
    {
        return preg_match('/mobile|android|iphone|ipad/i', (string) $request->userAgent()) === 1;
    }

    protected function record(Request $request): void
    {
        $path = Str::limit('/'.ltrim($request->decodedPath(), '/'), 180, '');
        $isRegisterPage = $request->routeIs(...self::REGISTER_ROUTES);
        $visitId = $request->session()->get(self::SESSION_KEY);

        if ($visitId && $visit = Visit::find($visitId)) {
            $visit->update([
                'exit_path' => $path,
                'page_views' => $visit->page_views + 1,
                'reached_register_at' => $visit->reached_register_at ?? ($isRegisterPage ? now() : null),
            ]);

            return;
        }

        $referrerHost = $this->referrerHost($request);

        $visit = Visit::create([
            'source' => $this->source($request, $referrerHost),
            'referrer_host' => $referrerHost,
            'utm_campaign' => $this->utm($request, 'utm_campaign'),
            'landing_path' => $path,
            'exit_path' => $path,
            'page_views' => 1,
            'is_mobile' => self::isMobile($request),
            'reached_register_at' => $isRegisterPage ? now() : null,
        ]);

        $request->session()->put(self::SESSION_KEY, $visit->id);
    }

    protected function referrerHost(Request $request): ?string
    {
        $host = Str::lower((string) parse_url((string) $request->headers->get('referer'), PHP_URL_HOST));

        if ($host === '' || $host === Str::lower($request->getHost())) {
            return null;
        }

        return Str::limit((string) preg_replace('/^www\./', '', $host), 120, '');
    }

    protected function source(Request $request, ?string $referrerHost): string
    {
        $name = Str::lower($this->utm($request, 'utm_source') ?? $referrerHost ?? '');

        return match (true) {
            $name === '' => Visit::SOURCE_DIRECT,
            $name === 't.me', str_contains($name, 'telegram') => 'Telegram',
            str_contains($name, 'instagram') => 'Instagram',
            str_contains($name, 'facebook') => 'Facebook',
            str_contains($name, 'youtube') => 'YouTube',
            str_contains($name, 'google') => 'Google',
            str_contains($name, 'yandex'), $name === 'ya.ru' => 'Yandex',
            $name === 'boshqa' => PlatformClick::PLATFORMS['boshqa'],
            default => $name,
        };
    }

    protected function utm(Request $request, string $key): ?string
    {
        $value = $request->query($key);

        return is_string($value) && trim($value) !== '' ? Str::limit(trim($value), 60, '') : null;
    }
}
