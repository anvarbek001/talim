{{--
    Google Analytics 4 va Yandex Metrika (GOOGLE_ANALYTICS_ID / YANDEX_METRIKA_ID, .env).
    Faqat ochiq sahifalarda yuklanadi; kabinetda esa faqat ro'yxatdan o'tgandan keyingi
    birinchi sahifada — "sign_up" maqsadini yuborish uchun ($signUp = true).
--}}
@php
    $googleId = (string) config('services.analytics.google_id');
    $googleId = preg_match('/^G-[A-Z0-9]+$/i', $googleId) ? $googleId : null;
    $yandexId = (string) config('services.analytics.yandex_id');
    $yandexId = ctype_digit($yandexId) ? (int) $yandexId : null;
@endphp
@if ($googleId)
    <script async src="https://www.googletagmanager.com/gtag/js?id={{ $googleId }}"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag() { dataLayer.push(arguments); }
        gtag('js', new Date());
        gtag('config', @js($googleId));
        @if ($signUp ?? false)
            gtag('event', 'sign_up');
        @endif
    </script>
@endif
@if ($yandexId)
    <script>
        (function (m, e, t, r, i, k, a) {
            m[i] = m[i] || function () { (m[i].a = m[i].a || []).push(arguments); };
            m[i].l = 1 * new Date();
            k = e.createElement(t); a = e.getElementsByTagName(t)[0];
            k.async = 1; k.src = r; a.parentNode.insertBefore(k, a);
        })(window, document, 'script', 'https://mc.yandex.ru/metrika/tag.js', 'ym');
        ym({{ $yandexId }}, 'init', { clickmap: true, trackLinks: true, accurateTrackBounce: true, webvisor: false });
        @if ($signUp ?? false)
            ym({{ $yandexId }}, 'reachGoal', 'sign_up');
        @endif
    </script>
@endif
