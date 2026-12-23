<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        @php
            $seoTitle = __("DarsQil — Video darslar orqali onlayn ta'lim platformasi | Matematika, Fizika, DTM tayyorgarlik");
            $seoDescription = __("DarsQil'da tajribali o'qituvchilardan video darslarni tomosha qiling: matematika, fizika, dasturlash va boshqa fanlar. Obuna orqali onlayn ta'lim oling, DTM va sertifikat testlariga tayyorgarlik ko'ring. :lessons ta video dars, :teachers ta o'qituvchi.", [
                'lessons' => number_format($overview['lessons_count'], 0, '.', ' '),
                'teachers' => number_format($overview['teachers_count'], 0, '.', ' '),
            ]);
            $seoUrl = \App\Support\Localized::route('welcome');
            $welcomeAlternates = \App\Support\Localized::alternates();
        @endphp
        @include('partials.seo-meta')
        @include('partials.hreflang', ['alternates' => $welcomeAlternates])

        <link
            href="{{ asset('vendor/fonts/fonts.css') }}"
            rel="stylesheet">
        <link href="{{ asset('vendor/bootstrap-5.3.3/bootstrap.min.css') }}" rel="stylesheet">
        <link rel="stylesheet" href="{{ asset('vendor/bootstrap-icons-1.11.3/bootstrap-icons.min.css') }}">

        {{-- JSON-LD: Google va Yandex uchun structured data (rich snippet imkoniyati) --}}
        <script type="application/ld+json">
        {!! json_encode([
            '@@context' => 'https://schema.org',
            '@type' => 'EducationalOrganization',
            'name' => 'DarsQil',
            'alternateName' => __("DarsQil — onlayn ta'lim platformasi"),
            'url' => rtrim(config('seo.url'), '/') . '/',
            'logo' => asset('icons/icon-512.png'),
            'description' => $seoDescription,
            'address' => [
                '@type' => 'PostalAddress',
                'addressLocality' => 'Toshkent',
                'addressCountry' => 'UZ',
            ],
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}
    </script>
        <script type="application/ld+json">
        {!! json_encode([
            '@@context' => 'https://schema.org',
            '@type' => 'WebSite',
            'name' => 'DarsQil',
            'url' => rtrim(config('seo.url'), '/') . '/',
            'inLanguage' => ['uz', 'ru'],
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}
    </script>

        <link rel="stylesheet" href="{{ asset('css/pages/welcome.css') }}?v={{ @filemtime(public_path('css/pages/welcome.css')) }}">
        <noscript>
            <style>
                .reveal { opacity: 1 !important; transform: none !important; }
                .bar-fill { width: var(--w) !important; }
            </style>
        </noscript>
    </head>

    <body>
        @php
            $formatNumber = fn (int $value): string => number_format($value, 0, '.', ' ');
            $maxScienceLessons = max(1, (int) $sciences->max('lessons_count'));
            $features = [
                ['icon' => 'bi-camera-reels', 'bg' => '#e6e9fb', 'fg' => '#2f3b73', 'title' => __('Video darslar'), 'text' => __("Bo'lim va mavzular bo'yicha tartiblangan darslarni istalgan vaqtda qayta tomosha qiling.")],
                ['icon' => 'bi-ui-checks-grid', 'bg' => '#d9f2ea', 'fg' => '#1f8a70', 'title' => __('DTM va sertifikat testlari'), 'text' => __("Mavzu testlari, DTM, sertifikat va til imtihonlari — natija va xatolar tahlili bilan.")],
                ['icon' => 'bi-journal-bookmark', 'bg' => '#fcebc7', 'fg' => '#8A6100', 'title' => __('Elektron kitoblar'), 'text' => __("O'qituvchilar tayyorlagan qo'llanma va kitoblarni platformaning o'zida o'qing.")],
                ['icon' => 'bi-controller', 'bg' => '#fde4ec', 'fg' => '#b23a63', 'title' => __("Qiziqarli o'yinlar"), 'text' => __("Anagramma, viktorina, xotira o'yini kabi interaktiv mashqlar bilan bilimni mustahkamlang.")],
                config('features.live_lessons_enabled')
                    ? ['icon' => 'bi-broadcast', 'bg' => '#e8f1fd', 'fg' => '#2563eb', 'title' => __('Jonli guruh darslari'), 'text' => __("O'qituvchi guruhiga qo'shilib, jonli video darslarda bevosita ishtirok eting.")]
                    : ['icon' => 'bi-person-check', 'bg' => '#e8f1fd', 'fg' => '#2563eb', 'title' => __("O'qituvchiga obuna"), 'text' => __("Bitta oylik obuna bilan o'qituvchining barcha pullik bo'lim va kitoblarini oching.")],
                ['icon' => 'bi-graph-up-arrow', 'bg' => '#efe7fb', 'fg' => '#6d3fc0', 'title' => __('Shaxsiy statistika'), 'text' => __("Ishlagan testlaringiz, ballaringiz va o'sishingizni bir sahifada kuzating.")],
            ];
            $steps = [
                ['title' => __("Ro'yxatdan o'ting"), 'text' => __('Bir necha daqiqada hisob yarating — Google orqali ham kirish mumkin.')],
                ['title' => __("Fan va o'qituvchi tanlang"), 'text' => __("Kerakli fanlarni toping, bepul darslar bilan tanishing va mos materialni oching.")],
                ['title' => __("O'rganing va sinang"), 'text' => __('Darslarni tomosha qiling, testlar ishlang va natijalaringizni kuzating.')],
            ];
            $stats = [
                ['value' => $overview['lessons_count'], 'label' => __('Video darslar')],
                ['value' => $overview['teachers_count'], 'label' => __("O'qituvchilar")],
                ['value' => $overview['students_count'], 'label' => __("O'quvchilar")],
                ['value' => $overview['tests_count'], 'label' => __('Testlar')],
                ['value' => $sciencesCount, 'label' => __("Fan yo'nalishi")],
            ];
        @endphp

        <!-- NAVBAR -->
        <nav class="py-3 navbar navbar-expand-lg sticky-top" id="mainNav">
            <div class="container">
                <a class="navbar-brand" href="{{ \App\Support\Localized::route('welcome') }}">Dars<span>Qil</span></a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu"
                    aria-label="{{ __('Menyu') }}">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navMenu">
                    <ul class="mx-auto navbar-nav gap-lg-3">
                        <li class="nav-item"><a class="nav-link" href="#imkoniyatlar">{{ __('Imkoniyatlar') }}</a></li>
                        <li class="nav-item">
                            <a class="nav-link nav-ai-link" href="#sun-iy-intellekt">
                                <i class="bi bi-stars"></i> SI <span class="nav-ai-badge">{{ \App\Models\Setting::aiEnabled() ? __('Yangi') : __('Tez orada') }}</span>
                            </a>
                        </li>
                        <li class="nav-item"><a class="nav-link" href="{{ \App\Support\Localized::route('catalog.index') }}">{{ __('Fanlar') }}</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ \App\Support\Localized::route('pricing') }}">{{ __('Narxlar') }}</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ \App\Support\Localized::route('dtm-trial') }}">{{ __('DTM sinov testi') }}</a></li>
                        <li class="nav-item"><a class="nav-link" href="#fikrlar">{{ __('Fikrlar') }}</a></li>
                        @if ($welcomeAlternates)
                            <li class="gap-1 nav-item d-flex align-items-center welcome-lang">
                                <a href="{{ $welcomeAlternates['uz'] }}" @class(['active' => app()->getLocale() === 'uz']) hreflang="uz">UZ</a>
                                <a href="{{ $welcomeAlternates['ru'] }}" @class(['active' => app()->getLocale() === 'ru']) hreflang="ru">RU</a>
                            </li>
                        @endif
                    </ul>
                    @auth
                        @php
                            $navUser = auth()->user();
                            $navRole = match (true) {
                                $navUser->isUniversityUser() => 'OTM',
                                $navUser->hasRole('admin') => 'Admin',
                                $navUser->hasRole('teacher') => __("O'qituvchi"),
                                default => __("O'quvchi"),
                            };
                        @endphp
                        <div class="mt-3 dropdown nav-profile mt-lg-0">
                            <button class="nav-profile-btn" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="{{ __('Profil menyusi') }}">
                                @if ($navUser->avatarUrl())
                                    <img src="{{ $navUser->avatarUrl() }}" alt="" class="nav-profile-avatar">
                                @else
                                    <span class="nav-profile-avatar">{{ $navUser->initials() }}</span>
                                @endif
                                <span class="nav-profile-meta">
                                    <span class="nav-profile-name">{{ $navUser->name }}</span>
                                    <span class="nav-profile-role">{{ $navRole }}</span>
                                </span>
                                <i class="bi bi-chevron-down nav-profile-caret"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end nav-profile-menu">
                                <li>
                                    <a class="dropdown-item" href="{{ route('dashboard') }}">
                                        <i class="bi bi-grid-1x2"></i> {{ __('Kabinetim') }}
                                    </a>
                                </li>
                                @unless ($navUser->isUniversityUser())
                                    <li>
                                        <a class="dropdown-item" href="{{ route('profile.edit') }}">
                                            <i class="bi bi-person-gear"></i> {{ __('Profil sozlamalari') }}
                                        </a>
                                    </li>
                                @endunless
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item nav-profile-logout">
                                            <i class="bi bi-box-arrow-right"></i> {{ __('Chiqish') }}
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @else
                        <div class="gap-2 mt-3 d-flex mt-lg-0">
                            <a href="{{ route('login') }}" class="px-4 btn btn-outline-navy">{{ __('Kirish') }}</a>
                            <a href="{{ route('register') }}" class="px-4 btn btn-gold">{{ __("Ro'yxatdan o'tish") }}</a>
                        </div>
                    @endauth
                </div>
            </div>
        </nav>

        <!-- HERO -->
        <header class="hero">
            <span class="orb orb-1"></span>
            <span class="orb orb-2"></span>
            <span class="orb orb-3"></span>
            <div class="container position-relative">
                <div class="row align-items-center gy-5">
                    <div class="col-lg-6">
                        <div class="mb-3 eyebrow-chip reveal"><span class="pulse-dot"></span> {{ __("Onlayn ta'lim platformasi") }}</div>
                        <h1 class="mb-3 reveal" style="--d:.1s;">
                            {!! __("O'qituvchilardan :highlight, testlar va kitoblar — bir joyda", ['highlight' => '<span class="text-gradient">'.e(__('video darslar')).'</span>']) !!}
                        </h1>
                        <p class="mb-4 lead reveal" style="--d:.2s;">
                            {{ __("Tajribali o'qituvchilarning darslarini o'z sur'atingizda tomosha qiling, DTM va sertifikat testlarida o'zingizni sinang, natijalaringizni kuzatib boring.") }}
                        </p>
                        <div class="flex-wrap gap-3 d-flex reveal" style="--d:.3s;">
                            <a href="{{ route('register') }}" class="px-4 btn btn-gold btn-lg">
                                {{ __('Boshlash') }} <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                            <a href="{{ \App\Support\Localized::route('catalog.index') }}" class="px-4 btn btn-outline-light btn-lg">{{ __("Fanlarni ko'rish") }}</a>
                        </div>
                        <div class="flex-wrap gap-2 mt-4 d-flex reveal" style="--d:.4s;">
                            <span class="hero-chip"><i class="bi bi-camera-reels"></i> {{ trans_choice(':count video dars', $overview['lessons_count'], ['count' => $formatNumber($overview['lessons_count'])]) }}</span>
                            <span class="hero-chip"><i class="bi bi-people"></i> {{ trans_choice(":count o'qituvchi", $overview['teachers_count'], ['count' => $formatNumber($overview['teachers_count'])]) }}</span>
                            <span class="hero-chip"><i class="bi bi-ui-checks"></i> {{ trans_choice(':count test', $overview['tests_count'], ['count' => $formatNumber($overview['tests_count'])]) }}</span>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="hero-visual reveal zoom" style="--d:.25s;">
                            <div class="platform-card">
                                <div class="platform-card-top">
                                    <div class="grid-lines"></div>
                                    <div class="gap-3 d-flex align-items-center position-relative">
                                        <div class="play-btn"><i class="bi bi-play-fill"></i></div>
                                        <div style="min-width:0;">
                                            @if ($latestLesson)
                                                <div class="small text-uppercase" style="color:var(--gold);letter-spacing:.06em;font-weight:700;">{{ __('Eng yangi dars') }}</div>
                                                <div class="fw-semibold text-truncate">{{ $latestLesson->title }}</div>
                                                <div class="small text-truncate" style="color:#c7cbe0;">
                                                    {{ $latestLesson->science?->title ?? __('Fan') }}@if ($latestLesson->user) · {{ $latestLesson->user->name }}@endif
                                                </div>
                                            @else
                                                <div class="small text-uppercase" style="color:var(--gold);letter-spacing:.06em;font-weight:700;">DarsQil</div>
                                                <div class="fw-semibold">{{ __('Video darslar tez orada') }}</div>
                                                <div class="small" style="color:#c7cbe0;">{{ __("O'qituvchilar darslarini joylashmoqda") }}</div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="p-4">
                                    <div class="mb-3 d-flex justify-content-between align-items-center">
                                        <div class="fw-bold display-font">{{ __("Fanlar bo'yicha darslar") }}</div>
                                        <span class="badge rounded-pill" style="background:var(--gold-soft);color:var(--navy);">{{ trans_choice(':count fan', $sciencesCount, ['count' => $formatNumber($sciencesCount)]) }}</span>
                                    </div>
                                    @forelse ($sciences->take(4) as $science)
                                        <div class="bar-row">
                                            <span class="bar-label">{{ $science->title }}</span>
                                            <span class="bar-track">
                                                <span class="bar-fill"
                                                    style="--w:{{ max(6, (int) round(((int) $science->lessons_count / $maxScienceLessons) * 100)) }}%;--d:{{ $loop->index * 0.15 + 0.4 }}s;background:{{ $science->color ?: 'var(--gold)' }};"></span>
                                            </span>
                                            <span class="bar-num">{{ (int) $science->lessons_count }}</span>
                                        </div>
                                    @empty
                                        <div class="text-muted small">{{ __("Hozircha fanlar qo'shilmagan.") }}</div>
                                    @endforelse
                                </div>
                            </div>
                            @if ($overview['books_count'] > 0)
                                <div class="float-badge b1">
                                    <i class="bi bi-journal-bookmark-fill" style="background:var(--gold-soft);color:#8A6100;"></i>
                                    {{ trans_choice(':count ta kitob', $overview['books_count'], ['count' => $formatNumber($overview['books_count'])]) }}
                                </div>
                            @endif
                            @if ($overview['students_count'] > 0)
                                <div class="float-badge b2">
                                    <i class="bi bi-mortarboard-fill" style="background:#d9f2ea;color:var(--teal);"></i>
                                    {{ trans_choice(":count o'quvchi", $overview['students_count'], ['count' => $formatNumber($overview['students_count'])]) }}
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <!-- STATS STRIP -->
        <div class="stats-strip">
            <div class="container">
                <div class="text-center row gy-3">
                    @foreach ($stats as $stat)
                        <div class="col-6 col-md reveal" style="--d:{{ $loop->index * 0.08 }}s;">
                            <div class="num" data-count="{{ (int) $stat['value'] }}">{{ $formatNumber((int) $stat['value']) }}</div>
                            <div class="lbl">{{ $stat['label'] }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- FEATURES -->
        <section id="imkoniyatlar">
            <div class="container">
                <div class="mb-5 text-center reveal">
                    <div class="section-eyebrow">{{ __('Imkoniyatlar') }}</div>
                    <h2 class="mt-2 section-title">{{ __("O'rganish uchun kerakli hamma narsa") }}</h2>
                </div>
                <div class="row g-4">
                    @foreach ($features as $feature)
                        <div class="col-md-6 col-lg-4">
                            <div class="feature-card reveal" style="--d:{{ ($loop->index % 3) * 0.1 }}s;">
                                <div class="feature-icon" style="background:{{ $feature['bg'] }};color:{{ $feature['fg'] }};">
                                    <i class="bi {{ $feature['icon'] }}"></i>
                                </div>
                                <h5 class="mb-2">{{ $feature['title'] }}</h5>
                                <p class="mb-0 text-muted">{{ $feature['text'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- SUN'IY INTELLEKT -->
        @include('partials.welcome-ai')

        <!-- HOW IT WORKS -->
        <section class="bg-white border-top border-bottom" style="border-color:var(--line) !important;">
            <div class="container">
                <div class="mb-5 text-center reveal">
                    <div class="section-eyebrow">{{ __('Qanday ishlaydi') }}</div>
                    <h2 class="mt-2 section-title">{{ __("Uch qadamda o'rganishni boshlang") }}</h2>
                </div>
                <div class="row g-4 position-relative">
                    <div class="steps-line d-none d-md-block"></div>
                    @foreach ($steps as $step)
                        <div class="col-md-4 position-relative" style="z-index:1;">
                            <div class="step-card reveal" style="--d:{{ $loop->index * 0.15 }}s;">
                                <div class="mb-3 step-num">0{{ $loop->iteration }}</div>
                                <h5 class="mb-2">{{ $step['title'] }}</h5>
                                <p class="mb-0 text-muted">{{ $step['text'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- SUBJECTS -->
        <section id="fanlar">
            <div class="container">
                <div class="mb-5 text-center reveal">
                    <div class="section-eyebrow">{{ __('Fanlar') }}</div>
                    <h2 class="mt-2 section-title">{{ __("Har bir fan bo'yicha darslar") }}</h2>
                </div>
                <div class="row g-3 g-md-4 justify-content-center">
                    @forelse ($sciences as $science)
                        <div class="col-6 col-md-4 col-lg-2">
                            <a href="{{ \App\Support\Localized::route('catalog.science', $science->slug()) }}" class="subject-pill d-block text-decoration-none text-reset reveal zoom"
                                style="--d:{{ ($loop->index % 6) * 0.06 }}s;">
                                <div class="icon" style="background:{{ $science->color ?: 'var(--navy)' }};color:#fff;">
                                    <i class="bi {{ $science->icon ?: 'bi-book' }}"></i>
                                </div>
                                <div class="fw-semibold">{{ $science->title }}</div>
                                @if ($science->lessons_count)
                                    <div class="text-muted small">{{ trans_choice(':count ta dars', $science->lessons_count) }}</div>
                                @endif
                            </a>
                        </div>
                    @empty
                        <div class="text-center col-12 text-muted">{{ __("Hozircha fanlar qo'shilmagan.") }}</div>
                    @endforelse
                </div>
                @if ($upcomingSciences->isNotEmpty())
                    <div class="mt-4 text-center reveal">
                        <div class="mb-2 small text-muted">{{ __('Tez kunda') }}</div>
                        <div class="flex-wrap gap-2 d-flex justify-content-center">
                            @foreach ($upcomingSciences as $science)
                                <span class="upcoming-chip"><i class="bi {{ $science->icon ?: 'bi-book' }}"></i> {{ $science->title }}</span>
                            @endforeach
                        </div>
                    </div>
                @endif
                <div class="mt-4 text-center">
                    <a href="{{ \App\Support\Localized::route('catalog.index') }}" class="px-4 btn btn-outline-navy">{{ __('Barcha fanlar va bepul darslar') }} <i class="bi bi-arrow-right ms-1"></i></a>
                </div>
            </div>
        </section>

        <!-- TEACHERS -->
        <section id="oqituvchilar" class="bg-white border-top border-bottom" style="border-color:var(--line) !important;">
            <div class="container">
                <div class="mb-5 text-center reveal">
                    <div class="section-eyebrow">{{ __("O'qituvchilar") }}</div>
                    <h2 class="mt-2 section-title">{{ __("Tajribali mutaxassislardan o'rganing") }}</h2>
                </div>
                <div class="row g-4 justify-content-center">
                    @forelse ($teachers as $teacher)
                        <div class="col-md-3 col-6">
                            <a href="{{ \App\Support\Localized::route('catalog.teacher', $teacher->publicSlug()) }}" class="teacher-card d-block text-decoration-none text-reset reveal" style="--d:{{ $loop->index * 0.1 }}s;">
                                <div class="teacher-avatar"><span>{{ $teacher->initials() }}</span></div>
                                <div class="p-3">
                                    <div class="fw-semibold">{{ $teacher->name }}</div>
                                    <div class="text-muted small">
                                        {{ trans_choice(':count ta dars', (int) $teacher->lessons_count) }}
                                        · {{ trans_choice(":count ta bo'lim", (int) $teacher->sections_count) }}
                                    </div>
                                </div>
                            </a>
                        </div>
                    @empty
                        <div class="text-center col-12 text-muted">{{ __("Hozircha o'qituvchilar qo'shilmagan.") }}</div>
                    @endforelse
                </div>
            </div>
        </section>

        <!-- FEEDBACK -->
        <section id="fikrlar">
            <div class="container">
                <div class="mb-5 text-center reveal">
                    <div class="section-eyebrow">{{ __('Fikrlar') }}</div>
                    <h2 class="mt-2 section-title">{{ __('Foydalanuvchilarimiz nima deydi') }}</h2>
                    @if ($averageRating)
                        <div class="mt-3 rating-summary">
                            <span class="stars">
                                @for ($i = 1; $i <= 5; $i++)
                                    <i class="bi {{ $i <= round($averageRating) ? 'bi-star-fill' : 'bi-star' }}"></i>
                                @endfor
                            </span>
                            {{ number_format($averageRating, 1) }} / 5 · {{ trans_choice(':count ta fikr', $feedbackCount) }}
                        </div>
                    @endif
                </div>

                @if ($feedbacks->isNotEmpty())
                    <div class="mb-5 row g-4">
                        @foreach ($feedbacks as $feedback)
                            <div class="col-md-6 col-lg-4">
                                <div class="testimonial-card reveal" style="--d:{{ ($loop->index % 3) * 0.1 }}s;">
                                    <i class="bi bi-quote quote-mark"></i>
                                    <div class="gap-3 mb-3 d-flex align-items-center">
                                        <div class="avatar-circle">{{ $feedback->initial() }}</div>
                                        <div>
                                            <div class="fw-semibold">{{ $feedback->name }}</div>
                                            <div class="stars small">
                                                @for ($i = 1; $i <= 5; $i++)
                                                    <i class="bi {{ $i <= $feedback->rating ? 'bi-star-fill' : 'bi-star' }}"></i>
                                                @endfor
                                            </div>
                                        </div>
                                    </div>
                                    <p class="mb-2 text-muted">{{ $feedback->message }}</p>
                                    @if ($feedback->role)
                                        <div class="small fw-semibold" style="color:var(--teal);">{{ $feedback->role }}</div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="mb-5 empty-feedback reveal">
                        <i class="bi bi-chat-heart"></i>
                        {{ __("Hozircha fikrlar yo'q — birinchi bo'lib fikringizni qoldiring!") }}
                    </div>
                @endif

                <div class="feedback-form-card reveal" id="fikr-qoldirish">
                    <span class="orb orb-1"></span>
                    <span class="orb orb-2"></span>
                    <div class="row g-4 align-items-center">
                        <div class="col-lg-5">
                            <div class="mb-3 eyebrow-chip"><i class="bi bi-chat-quote"></i> {{ __('Fikr qoldiring') }}</div>
                            <h3 class="mb-3 fw-bold">{{ __('Platforma haqida fikringiz biz uchun muhim') }}</h3>
                            <p style="color:#c7cbe0;" class="mb-0">
                                {{ __("Taklif, tanqid yoki minnatdorchiligingizni yozing. Fikringiz admin tomonidan tekshirilgach, shu sahifada ko'rinadi.") }}
                            </p>
                        </div>
                        <div class="col-lg-7">
                            @if (session('feedback_success'))
                                <div class="mb-3 alert-feedback"><i class="bi bi-check-circle-fill me-1"></i> {{ session('feedback_success') }}</div>
                            @endif
                            <form action="{{ route('feedback.store') }}" method="POST">
                                @csrf
                                <div class="honeypot" aria-hidden="true">
                                    <label for="website">Website</label>
                                    <input type="text" name="website" id="website" tabindex="-1" autocomplete="off">
                                </div>
                                <div class="row g-3">
                                    <div class="col-sm-6">
                                        <label for="fb-name" class="form-label-light">{{ __('Ismingiz') }}</label>
                                        <input type="text" id="fb-name" name="name" maxlength="100"
                                            class="form-control @error('name') is-invalid @enderror"
                                            value="{{ old('name', auth()->user()?->name) }}" placeholder="{{ __('Masalan: Madina') }}" required>
                                        @error('name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-sm-6">
                                        <label for="fb-role" class="form-label-light">{{ __('Kimsiz?') }} <span style="color:#8f95b2;">({{ __('ixtiyoriy') }})</span></label>
                                        <input type="text" id="fb-role" name="role" maxlength="100"
                                            class="form-control @error('role') is-invalid @enderror"
                                            value="{{ old('role') }}" placeholder="{{ __("11-sinf o'quvchisi, o'qituvchi...") }}">
                                        @error('role')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-12">
                                        <span class="form-label-light">{{ __('Bahoingiz') }}</span>
                                        <div class="star-input" role="radiogroup" aria-label="{{ __('Baho') }}">
                                            @for ($i = 5; $i >= 1; $i--)
                                                <input type="radio" name="rating" id="star{{ $i }}" value="{{ $i }}"
                                                    {{ (int) old('rating', 5) === $i ? 'checked' : '' }}>
                                                <label for="star{{ $i }}" title="{{ trans_choice(':count yulduz', $i) }}"><i class="bi bi-star-fill"></i></label>
                                            @endfor
                                        </div>
                                        @error('rating')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-12">
                                        <label for="fb-message" class="form-label-light">{{ __('Fikringiz') }}</label>
                                        <textarea id="fb-message" name="message" rows="4" maxlength="1000" minlength="10"
                                            class="form-control @error('message') is-invalid @enderror"
                                            placeholder="{{ __('Platforma sizga qanday yordam berdi?') }}" required>{{ old('message') }}</textarea>
                                        <div class="gap-2 d-flex justify-content-between">
                                            <div>
                                                @error('message')
                                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                                @enderror
                                            </div>
                                            <small style="color:#8f95b2;"><span id="fb-count">0</span>/1000</small>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <button type="submit" class="px-4 btn btn-gold btn-lg">
                                            <i class="bi bi-send me-1"></i> {{ __('Yuborish') }}
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- FINAL CTA -->
        <section class="pt-0">
            <div class="container">
                <div class="text-center final-cta reveal zoom">
                    <span class="orb orb-1"></span>
                    <span class="orb orb-2"></span>
                    <h2 class="mb-3">{{ __("Bugundan o'rganishni boshlang") }}</h2>
                    <p class="mb-4" style="color:#c7cbe0;">{{ __("Ro'yxatdan o'ting va o'qituvchilarning bepul darslari bilan tanishing.") }}</p>
                    <div class="flex-wrap gap-3 d-flex justify-content-center">
                        <a href="{{ route('register') }}" class="px-4 btn btn-gold btn-lg">{{ __("Ro'yxatdan o'tish") }}</a>
                        <a href="{{ route('login') }}" class="px-4 btn btn-outline-light btn-lg">{{ __('Kirish') }}</a>
                    </div>
                </div>
            </div>
        </section>

        <!-- FOOTER -->
        <footer>
            <div class="container">
                <div class="row gy-4">
                    <div class="col-lg-4">
                        <h5 class="mb-3 text-white">Dars<span style="color:var(--gold);">Qil</span></h5>
                        <p class="mb-0 small">{{ __("O'qituvchilar video darslar, testlar va kitoblar joylaydigan, o'quvchilar esa o'z sur'atida o'rganadigan ta'lim platformasi.") }}</p>
                    </div>
                    <div class="col-lg-2 col-6">
                        <h6 class="mb-3">{{ __('Platforma') }}</h6>
                        <ul class="gap-2 mb-0 list-unstyled d-flex flex-column">
                            <li><a href="#imkoniyatlar">{{ __('Imkoniyatlar') }}</a></li>
                            <li><a href="{{ \App\Support\Localized::route('catalog.index') }}">{{ __('Fanlar') }}</a></li>
                            <li><a href="{{ \App\Support\Localized::route('pricing') }}">{{ __('Narxlar') }}</a></li>
                            <li><a href="{{ \App\Support\Localized::route('dtm-trial') }}">{{ __('DTM sinov testi') }}</a></li>
                            <li><a href="#fikrlar">{{ __('Fikrlar') }}</a></li>
                        </ul>
                    </div>
                    <div class="col-lg-3 col-6">
                        <h6 class="mb-3">{{ __('Aloqa') }}</h6>
                        <ul class="gap-2 mb-0 list-unstyled d-flex flex-column">
                            <li><a href="https://t.me/darsqil_uz" target="_blank" rel="noopener"><i class="bi bi-telegram me-1"></i> Telegram</a></li>
                            <li><a href="tel:+998938731809"><i class="bi bi-telephone me-1"></i> +998 93 873 18 09</a></li>
                        </ul>
                    </div>
                    <div class="col-lg-3">
                        <h6 class="mb-3">{{ __("O'qituvchi bo'lishni xohlaysizmi?") }}</h6>
                        <p class="mb-3 small">{{ __("Darslaringizni joylang va o'quvchilarga bilim ulashing.") }}</p>
                        <a href="{{ route('register') }}" class="btn btn-outline-light btn-sm">{{ __("Ro'yxatdan o'tish") }}</a>
                    </div>
                </div>
                <hr class="my-4" style="border-color:#2A3157;">
                <div class="flex-wrap gap-2 d-flex justify-content-between small">
                    <span>© {{ date('Y') }} DarsQil. {{ __('Barcha huquqlar himoyalangan.') }}</span>
                    <span class="flex-wrap gap-3 d-flex">
                        <a href="{{ route('legal.offer') }}">{{ __('Ommaviy oferta') }}</a>
                        <a href="{{ route('legal.privacy') }}">{{ __('Maxfiylik siyosati') }}</a>
                        <a href="{{ route('legal.terms') }}">{{ __('Foydalanish shartlari') }}</a>
                    </span>
                    <span>{{ __('Muallif:') }} <a href="https://t.me/Anvarbek_Ergashev" target="_blank" rel="noopener">Anvarbek Ergashev</a></span>
                </div>
            </div>
        </footer>

        <button type="button" class="back-to-top" id="backToTop" aria-label="Yuqoriga"><i class="bi bi-arrow-up"></i></button>

        <script src="{{ asset('vendor/bootstrap-5.3.3/bootstrap.bundle.min.js') }}" defer></script>
        <script src="{{ asset('js/pages/welcome.js') }}?v={{ @filemtime(public_path('js/pages/welcome.js')) }}"></script>
    </body>

</html>
