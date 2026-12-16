@php
    $legal = config('legal');
    $missing = "<span class=\"legal-missing\">[to'ldirilmagan]</span>";
    $legalValue = fn (?string $value): string => filled($value) ? e($value) : $missing;
@endphp
<!DOCTYPE html>
<html lang="uz">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') — DarsQil</title>
    <meta name="description" content="@yield('description')">
    <link rel="canonical" href="{{ url()->current() }}">
    <link href="{{ asset('vendor/bootstrap-5.3.3/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('vendor/fonts/fonts.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap-icons-1.11.3/bootstrap-icons.min.css') }}">
    <style>
        body { font-family: 'Inter', sans-serif; background: #F6F5FB; color: #1F1E2B; }
        .legal-top { background: #fff; border-bottom: 1px solid #ECEBF2; }
        .legal-brand { font-family: 'Sora', sans-serif; font-weight: 800; font-size: 1.25rem; color: #6C5CE7; text-decoration: none; }
        .legal-nav a { color: #5F5E6B; text-decoration: none; font-size: .9rem; font-weight: 600; }
        .legal-nav a.active, .legal-nav a:hover { color: #6C5CE7; }
        .legal-card { background: #fff; border: 1px solid #ECEBF2; border-radius: 18px; padding: 36px 40px; box-shadow: 0 6px 24px rgba(23, 23, 29, .04); }
        .legal-card h1 { font-family: 'Sora', sans-serif; font-weight: 800; font-size: 1.75rem; margin-bottom: 6px; }
        .legal-card h2 { font-family: 'Sora', sans-serif; font-weight: 700; font-size: 1.1rem; margin: 28px 0 10px; }
        .legal-card p, .legal-card li { line-height: 1.7; font-size: .95rem; }
        .legal-meta { color: #83828F; font-size: .85rem; margin-bottom: 22px; }
        .legal-missing { color: #C0392B; font-weight: 700; }
        .legal-requisites { background: #F6F5FB; border-radius: 12px; padding: 16px 20px; }
        .legal-requisites dt { font-weight: 600; }
        @media (max-width: 576px) { .legal-card { padding: 22px 18px; } }
    </style>
</head>

<body>
    <header class="legal-top">
        <div class="container py-3 d-flex flex-wrap align-items-center justify-content-between gap-2">
            <a href="{{ route('welcome') }}" class="legal-brand">DarsQil</a>
            <nav class="legal-nav d-flex flex-wrap gap-3">
                <a href="{{ route('legal.offer') }}" @class(['active' => request()->routeIs('legal.offer')])>Ommaviy oferta</a>
                <a href="{{ route('legal.privacy') }}" @class(['active' => request()->routeIs('legal.privacy')])>Maxfiylik siyosati</a>
                <a href="{{ route('legal.terms') }}" @class(['active' => request()->routeIs('legal.terms')])>Foydalanish shartlari</a>
            </nav>
        </div>
    </header>

    <main class="container py-4 py-md-5" style="max-width: 900px;">
        <article class="legal-card">
            <h1>@yield('title')</h1>
            <div class="legal-meta">Amalga kirgan sana: {{ \Illuminate\Support\Carbon::parse($legal['effective_date'])->format('d.m.Y') }}</div>

            @yield('content')

            <h2>Platforma egasi rekvizitlari</h2>
            <dl class="legal-requisites row mb-0">
                <dt class="col-sm-4">Nomi</dt><dd class="col-sm-8">{!! $legalValue($legal['company_name']) !!}</dd>
                <dt class="col-sm-4">STIR (INN)</dt><dd class="col-sm-8">{!! $legalValue($legal['tin']) !!}</dd>
                <dt class="col-sm-4">Manzil</dt><dd class="col-sm-8">{!! $legalValue($legal['address']) !!}</dd>
                <dt class="col-sm-4">Bank rekvizitlari</dt><dd class="col-sm-8">{!! $legalValue($legal['bank_details']) !!}</dd>
                <dt class="col-sm-4">Email</dt><dd class="col-sm-8">{!! $legalValue($legal['email']) !!}</dd>
                <dt class="col-sm-4">Telefon</dt><dd class="col-sm-8">{!! $legalValue($legal['phone']) !!}</dd>
            </dl>
        </article>

        <p class="text-center text-muted small mt-4 mb-0">© {{ date('Y') }} DarsQil. <a href="{{ route('welcome') }}">Bosh sahifaga qaytish</a></p>
    </main>
</body>

</html>
