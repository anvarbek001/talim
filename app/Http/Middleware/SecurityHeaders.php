<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Barcha javoblarga xavfsizlik sarlavhalarini qo'shadi: HSTS,
 * Content-Security-Policy, X-Frame-Options va Referrer-Policy.
 *
 * Himoyalangan sahifalar (ContentProtection::responseHeaders) o'zi qo'ygan
 * qattiqroq qiymatlar saqlanib qoladi.
 */
class SecurityHeaders
{
    protected const HSTS_MAX_AGE = 31536000;

    /**
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);
        $headers = $response->headers;

        // Eskirgan sarlavha: zamonaviy brauzerlar o'qimaydi, eskilarida esa o'zi zaiflik.
        $headers->remove('X-XSS-Protection');

        foreach (['X-Frame-Options' => 'SAMEORIGIN', 'Referrer-Policy' => 'strict-origin-when-cross-origin'] as $name => $value) {
            if (! $headers->has($name)) {
                $headers->set($name, $value);
            }
        }

        if ($this->servedOverHttps($request)) {
            $headers->set('Strict-Transport-Security', 'max-age='.self::HSTS_MAX_AGE);
        }

        if (str_contains((string) $headers->get('Content-Type', 'text/html'), 'text/html')) {
            $headers->set('Content-Security-Policy', $this->contentSecurityPolicy());
        } elseif (! $headers->has('Content-Security-Policy')) {
            $headers->set('Content-Security-Policy', "frame-ancestors 'self'");
        }

        return $response;
    }

    /**
     * HTTPS nginx'da tugab, PHP'ga http bo'lib kelishi mumkin — shuning uchun
     * sayt manzili (APP_URL) ham hisobga olinadi. Brauzer HSTS'ni http javobda
     * baribir e'tiborsiz qoldiradi.
     */
    protected function servedOverHttps(Request $request): bool
    {
        return $request->isSecure() || str_starts_with((string) config('app.url'), 'https://');
    }

    /**
     * Sahifalarda inline skript va uslublar ko'p, shuning uchun 'unsafe-inline'
     * qoldirilgan; himoya begona domenlardan skript/iframe yuklanishini yopadi.
     *
     * form-action ataylab yo'q: to'lov formasi Click'ka, Claude ruxsat sahifasi
     * esa ulanayotgan dastur manziliga yo'naltiradi (brauzer redirect'ni ham tekshiradi).
     */
    protected function contentSecurityPolicy(): string
    {
        $google = filled(config('services.analytics.google_id'));
        $yandex = filled(config('services.analytics.yandex_id'));

        $directives = [
            'default-src' => ["'self'"],
            'script-src' => array_merge(
                ["'self'", "'unsafe-inline'", 'https://cdn.jsdelivr.net', 'https://cdnjs.cloudflare.com'],
                $google ? ['https://www.googletagmanager.com'] : [],
                $yandex ? ['https://mc.yandex.ru', 'https://mc.yandex.com', 'https://yastatic.net'] : [],
            ),
            'style-src' => ["'self'", "'unsafe-inline'", 'https://fonts.bunny.net'],
            'font-src' => ["'self'", 'data:', 'https://fonts.bunny.net'],
            'img-src' => ["'self'", 'data:', 'blob:', 'https:'],
            'media-src' => ["'self'", 'blob:'],
            'worker-src' => ["'self'", 'blob:', 'https://cdnjs.cloudflare.com'],
            'connect-src' => array_merge(
                ["'self'", 'https://cdn.jsdelivr.net', 'https://cdnjs.cloudflare.com'],
                $this->liveKitSources(),
                $google ? ['https://*.google-analytics.com', 'https://*.analytics.google.com', 'https://*.googletagmanager.com'] : [],
                $yandex ? ['https://mc.yandex.ru', 'https://mc.yandex.com', 'wss://mc.yandex.ru', 'wss://mc.yandex.com'] : [],
            ),
            'frame-src' => array_merge(
                ["'self'", 'blob:', 'https://www.youtube-nocookie.com', 'https://www.youtube.com'],
                $yandex ? ['https://mc.yandex.ru', 'https://mc.yandex.com'] : [],
            ),
            'object-src' => ["'none'"],
            'base-uri' => ["'self'"],
            'frame-ancestors' => ["'self'"],
        ];

        return collect($directives)
            ->map(fn (array $sources, string $name): string => $name.' '.implode(' ', $sources))
            ->implode('; ');
    }

    /**
     * Jonli darslar serveri: LiveKit Cloud (hududiy subdomenlari bilan) yoki o'z serveri.
     *
     * @return list<string>
     */
    protected function liveKitSources(): array
    {
        $sources = ['https://*.livekit.cloud', 'wss://*.livekit.cloud'];
        $url = (string) config('livekit.url');
        $host = parse_url($url, PHP_URL_HOST);

        if (! $host || str_ends_with($host, '.livekit.cloud')) {
            return $sources;
        }

        $port = parse_url($url, PHP_URL_PORT);
        $authority = $host.($port ? ':'.$port : '');

        return array_merge(
            $sources,
            ['https://'.$authority, 'wss://'.$authority],
            str_starts_with($url, 'ws://') ? ['http://'.$authority, 'ws://'.$authority] : [],
        );
    }
}
