{{--
    Ochiq (ro'yxatdan o'tmasdan ko'rinadigan) sahifalar shabloni: fanlar,
    o'qituvchi, dars, narxlar, DTM sinov. Ikki tilli — matnlar __() orqali
    (ruscha tarjima: lang/ru.json), hreflang avtomatik qo'yiladi.

    @param string $seoTitle, $seoDescription (ixtiyoriy) — partials.seo-meta
    @stack jsonld — sahifaga xos structured data (schema.org)
--}}
@use('App\Support\Localized')
@php
    $locale = app()->getLocale();
    $alternates = Localized::alternates();
@endphp
<!DOCTYPE html>
<html lang="{{ $locale }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @include('partials.seo-meta')
    @include('partials.hreflang', ['alternates' => $alternates])

    <link href="{{ asset('vendor/fonts/fonts.css') }}" rel="stylesheet">
    <link href="{{ asset('vendor/bootstrap-5.3.3/bootstrap.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap-icons-1.11.3/bootstrap-icons.min.css') }}">

    <script type="application/ld+json">
    {!! json_encode([
        '@@context' => 'https://schema.org',
        '@type' => 'EducationalOrganization',
        'name' => 'DarsQil',
        'url' => rtrim(config('seo.url'), '/').'/',
        'logo' => asset('icons/icon-512.png'),
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}
    </script>
    @stack('jsonld')

    <style>
        :root { --navy: #141b33; --gold: #f2a93b; --gold-soft: #fcebc7; --teal: #1f8a70; --paper: #f7f6f2; --ink: #1b1b18; --muted: #6b7280; --line: #BDB6A2; }
        body { font-family: 'Inter', sans-serif; background: var(--paper); color: var(--ink); }
        h1, h2, h3, .pub-brand { font-family: 'Sora', sans-serif; }
        .pub-nav { background: var(--navy); }
        .pub-brand { color: #fff; font-weight: 800; font-size: 1.3rem; text-decoration: none; }
        .pub-brand span { color: var(--gold); }
        .pub-nav .nav-link { color: rgba(255, 255, 255, .8); font-weight: 600; font-size: .92rem; }
        .pub-nav .nav-link:hover, .pub-nav .nav-link.active { color: var(--gold); }
        .pub-lang a { color: rgba(255, 255, 255, .6); font-weight: 700; font-size: .8rem; text-decoration: none; padding: 3px 7px; border-radius: 6px; }
        .pub-lang a.active { background: rgba(255, 255, 255, .12); color: #fff; }
        .btn-gold { background: var(--gold); color: var(--navy); font-weight: 700; border: 0; }
        .btn-gold:hover { background: #e39a2a; color: var(--navy); }
        .pub-hero { background: linear-gradient(135deg, var(--navy), #2f3b73); color: #fff; padding: 46px 0 38px; }
        .pub-hero .lead { color: rgba(255, 255, 255, .78); }
        .pub-breadcrumb a { color: rgba(255, 255, 255, .7); text-decoration: none; }
        .pub-breadcrumb { font-size: .85rem; color: rgba(255, 255, 255, .55); margin-bottom: 10px; }
        .pub-card { background: #fff; border: 1px solid var(--line); border-radius: 16px; padding: 22px; }
        .pub-chip { display: inline-flex; align-items: center; gap: 5px; padding: 3px 10px; border-radius: 999px; font-size: .75rem; font-weight: 700; background: var(--gold-soft); color: var(--navy); }
        .pub-chip.is-free { background: #d9f2e9; color: var(--teal); }
        .pub-chip.is-locked { background: #eceaf3; color: #5f5e6b; }
        .pub-footer { background: var(--navy); color: rgba(255, 255, 255, .7); font-size: .88rem; }
        .pub-footer a { color: rgba(255, 255, 255, .85); text-decoration: none; }
        .pub-footer a:hover { color: var(--gold); }
    </style>
    @stack('styles')
</head>

<body>
    <nav class="navbar navbar-expand-lg pub-nav navbar-dark py-3">
        <div class="container">
            <a href="{{ Localized::route('welcome') }}" class="pub-brand">Dars<span>Qil</span></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#pubNav" aria-label="{{ __('Menyu') }}">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="pubNav">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                    <li class="nav-item"><a class="nav-link @if (request()->routeIs('catalog.*', 'ru.catalog.*')) active @endif" href="{{ Localized::route('catalog.index') }}">{{ __('Fanlar') }}</a></li>
                    <li class="nav-item"><a class="nav-link @if (request()->routeIs('pricing', 'ru.pricing')) active @endif" href="{{ Localized::route('pricing') }}">{{ __('Narxlar') }}</a></li>
                    <li class="nav-item"><a class="nav-link @if (request()->routeIs('dtm-trial', 'ru.dtm-trial')) active @endif" href="{{ Localized::route('dtm-trial') }}">{{ __('DTM sinov testi') }}</a></li>
                    @if ($alternates)
                        <li class="nav-item pub-lang d-flex gap-1 ms-lg-2 my-2 my-lg-0">
                            <a href="{{ $alternates['uz'] }}" @class(['active' => $locale === 'uz']) hreflang="uz">UZ</a>
                            <a href="{{ $alternates['ru'] }}" @class(['active' => $locale === 'ru']) hreflang="ru">RU</a>
                        </li>
                    @endif
                    @auth
                        <li class="nav-item ms-lg-2"><a href="{{ route('dashboard') }}" class="btn btn-gold btn-sm px-3">{{ __('Kabinetim') }}</a></li>
                    @else
                        <li class="nav-item ms-lg-2"><a href="{{ route('login') }}" class="nav-link">{{ __('Kirish') }}</a></li>
                        <li class="nav-item"><a href="{{ route('register') }}" class="btn btn-gold btn-sm px-3">{{ __("Ro'yxatdan o'tish") }}</a></li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <footer class="pub-footer py-4 mt-5">
        <div class="container d-flex flex-wrap justify-content-between gap-3">
            <span>{{ __('© :v1 DarsQil', ['v1' => date('Y')]) }}</span>
            <span class="d-flex flex-wrap gap-3">
                <a href="{{ Localized::route('catalog.index') }}">{{ __('Fanlar') }}</a>
                <a href="{{ Localized::route('pricing') }}">{{ __('Narxlar') }}</a>
                <a href="{{ route('legal.offer') }}">{{ __('Ommaviy oferta') }}</a>
                <a href="{{ route('legal.privacy') }}">{{ __('Maxfiylik siyosati') }}</a>
                <a href="{{ route('legal.terms') }}">{{ __('Foydalanish shartlari') }}</a>
            </span>
        </div>
    </footer>

    <script src="{{ asset('vendor/bootstrap-5.3.3/bootstrap.bundle.min.js') }}" defer></script>
    @stack('scripts')
</body>

</html>
