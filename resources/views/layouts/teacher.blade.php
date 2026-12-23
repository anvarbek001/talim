<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" data-theme="light">

    <head>
        <meta charset="UTF-8">
        @include('partials.favicon')
        <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="robots" content="noindex, nofollow">
        <title>@hasSection('title') @yield('title') — DarsQil @else {{ __("O'qituvchi kabineti — DarsQil") }} @endif</title>
        @includeWhen(session(\App\Listeners\LinkVisitToUser::SIGNED_UP_FLASH), 'partials.analytics', ['signUp' => true])

        <link href="{{ asset('vendor/bootstrap-5.3.3/bootstrap.min.css') }}" rel="stylesheet">
        <link rel="stylesheet" href="{{ asset('css/bootstrap-theme.css') }}?v={{ @filemtime(public_path('css/bootstrap-theme.css')) }}">
        <link
            href="{{ asset('vendor/fonts/fonts.css') }}"
            rel="stylesheet">
        <link rel="stylesheet" href="{{ asset('vendor/bootstrap-icons-1.11.3/bootstrap-icons.min.css') }}">

        <link rel="stylesheet" href="{{ asset('css/layouts/teacher.css') }}?v={{ @filemtime(public_path('css/layouts/teacher.css')) }}">
        @include('layouts.partials.ui-kit')
    </head>

    <body>

        <aside class="sidebar">
            <div class="brand">
                <div class="dot">D</div><span>DarsQil</span>
            </div>

            <div class="nav-eyebrow">{{ __('Umumiy') }}</div>
            <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-1x2-fill"></i> {{ __('Bosh sahifa') }}
            </a>
            @if (config('features.lessons_enabled'))
                <a href="{{ route('lessons.mine') }}"
                    class="nav-link {{ request()->routeIs('lessons.mine') ? 'active' : '' }}">
                    <i class="bi bi-collection-play"></i> {{ __('Mening darslarim') }}
                </a>
                <a href="{{ route('lesson') }}" class="nav-link {{ request()->routeIs('lesson') ? 'active' : '' }}">
                    <i class="bi bi-cloud-upload"></i> {{ __('Video dars joylash') }}
                </a>
            @endif
            <a href="{{ route('topics.index') }}"
                class="nav-link {{ request()->routeIs('topics.index', 'teacher-ai.curriculum.*') ? 'active' : '' }}">
                <i class="bi bi-diagram-3"></i> {{ __("Bo'lim va mavzular") }}
            </a>
            {{-- <a href="{{ route('book') }}" class="nav-link {{ request()->routeIs('book') ? 'active' : '' }}">
            <i class="bi bi-cloud-upload"></i> Yangi kitob joylash
        </a> --}}
            <a href="{{ route('tests.index') }}"
                class="nav-link {{ request()->routeIs('tests.index') ? 'active' : '' }}">
                <i class="bi bi-patch-question"></i> {{ __('Testlarim') }}
            </a>
            <a href="{{ route('question-bank.index') }}"
                class="nav-link {{ request()->routeIs('question-bank.*') ? 'active' : '' }}">
                <i class="bi bi-collection"></i> {{ __('Savollar bazasi') }}
            </a>
            <a href="{{ route('books.mine') }}"
                class="nav-link {{ request()->routeIs('books.mine') ? 'active' : '' }}">
                <i class="bi bi-journal-bookmark-fill"></i> {{ __('Kitoblarim') }}
            </a>
            <a href="{{ route('interesting.index') }}"
                class="nav-link {{ request()->routeIs('interesting.*', 'anagramma.*', 'yesno.*', 'games.*') ? 'active' : '' }}">
                <i class="bi bi-controller"></i> {{ __("O'quv o'yinlari") }}
            </a>

            <div class="nav-eyebrow">{{ __('Auditoriya') }}</div>
            <a href="{{ route('teacher-students.index') }}"
                class="nav-link {{ request()->routeIs('teacher-students.*') ? 'active' : '' }}">
                <i class="bi bi-mortarboard"></i> {{ __("O'quvchilarim") }}
            </a>
            @if (config('features.live_lessons_enabled'))
                <a href="{{ route('groups.index') }}"
                    class="nav-link {{ request()->routeIs('groups.*') ? 'active' : '' }}">
                    <i class="bi bi-camera-video-fill"></i> {{ __('Guruhlar / Jonli darslar') }}
                </a>
            @endif

            <div class="nav-eyebrow">{{ __('Hisob') }}</div>
            <a href="{{ route('teacher-plans.index') }}"
                class="nav-link {{ request()->routeIs('teacher-plans.*') ? 'active' : '' }}">
                <i class="bi bi-gem"></i> {{ __('Tariflar') }}
                @if (auth()->user()->hasAllAccess())
                    <span style="margin-left:auto;font-size:.68rem;font-weight:800;color:#F2A93B;">{{ __('PREMIUM') }}</span>
                @endif
            </a>
            <a href="{{ route('teacher-subscription.index') }}"
                class="nav-link {{ request()->routeIs('teacher-subscription.*') ? 'active' : '' }}">
                <i class="bi bi-star-fill"></i> {{ __('Obuna') }}
            </a>
            <a href="{{ route('teacher-wallet.index') }}"
                class="nav-link {{ request()->routeIs('teacher-wallet.*') ? 'active' : '' }}">
                <i class="bi bi-wallet2"></i> {{ __('Hisobim') }}
                <span style="margin-left:auto;font-size:.75rem;font-weight:700;opacity:.8;">{{ number_format((int) auth()->user()->balance, 0, '.', ' ') }}</span>
            </a>

            {{-- Claude ulash — vaqtincha yopiq (FEATURE_CLAUDE_CONNECT_ENABLED)
            <a href="{{ route('ai-connection.edit') }}"
                class="nav-link {{ request()->routeIs('ai-connection.*') ? 'active' : '' }}">
                <i class="bi bi-stars"></i> Claude ulash
                @if (auth()->user()->hasOwnClaudeKey())
                    <span style="margin-left:auto;font-size:.68rem;font-weight:800;color:#3ECF8E;">ULANGAN</span>
                @endif
            </a> --}}

            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
                @csrf
            </form>
            <a href="{{ route('logout') }}" class="nav-link logout-link"
                onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                <i class="bi bi-door-open"></i> {{ __('Chiqish') }}
            </a>

            <div class="sidebar-foot">
                <div class="mini-avatar">
                    @if (auth()->user()->avatarUrl())
                        <img src="{{ auth()->user()->avatarUrl() }}" alt="{{ auth()->user()->name }}">
                    @else
                        {{ auth()->user()->initials() }}
                    @endif
                </div>
                <div>
                    <div class="small fw-semibold" style="font-size:.85rem;font-weight:700;">@include('layouts.partials.user-name', ['name' => auth()->user()->name, 'withBadge' => false])
                    </div>
                    <div style="font-size:.72rem;color:var(--muted);">{{ auth()->user()->subscriptionBadge()['label'] ?? __("O'qituvchi") }}</div>
                </div>
                <a href="#" class="logout-icon-btn" title="{{ __('Chiqish') }}"
                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <i class="bi bi-door-open"></i>
                </a>
            </div>
        </aside>
        <div class="main">
            <div class="topbar">
                <div class="greet">
                    <div class="greet-eyebrow">{{ __('Xayrli kun') }}</div>
                    <h1>@include('layouts.partials.user-name', ['name' => auth()->user()->name])</h1>
                </div>
                <div class="topbar-right">
                    @include('layouts.partials.locale-switch')
                    <button class="icon-btn theme-toggle" id="themeToggle" title="{{ __('Rejimni almashtirish') }}">
                        <i class="bi bi-moon-stars-fill"></i>
                        <i class="bi bi-sun-fill"></i>
                    </button>
                    @include('layouts.partials.suggestion-button')
                    @include('layouts.partials.account-menu')
                </div>
            </div>
            @yield('content')
            {{-- OTM bilan umumiy sahifalar (masalan, Qiziqarli darslar) "body" bo'limini to'ldiradi. --}}
            @yield('body')
        </div>

        <nav class="bottom-nav">
            <a href="{{ route('dashboard') }}" class="bn-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-1x2-fill"></i><span>{{ __('Bosh') }}</span>
            </a>
            @if (config('features.lessons_enabled'))
                <a href="{{ route('lessons.mine') }}"
                    class="bn-link {{ request()->routeIs('lessons.mine', 'lesson') ? 'active' : '' }}">
                    <i class="bi bi-collection-play"></i><span>{{ __('Darslarim') }}</span>
                </a>
            @endif
            <a href="{{ route('tests.index') }}"
                class="bn-link {{ request()->routeIs('tests.index') ? 'active' : '' }}">
                <i class="bi bi-patch-question"></i><span>{{ __('Testlarim') }}</span>
            </a>
            <a href="{{ route('teacher-students.index') }}"
                class="bn-link {{ request()->routeIs('teacher-students.*') ? 'active' : '' }}">
                <i class="bi bi-mortarboard"></i><span>{{ __("O'quvchilar") }}</span>
            </a>
            <button type="button" class="bn-link" id="moreBtn">
                <i class="bi bi-grid-3x3-gap-fill"></i><span>{{ __("Ko'proq") }}</span>
            </button>
        </nav>

        <div class="sheet-overlay" id="sheetOverlay"></div>
        <div class="bottom-sheet" id="bottomSheet">
            <div class="sheet-handle"></div>
            <div class="sheet-title">{{ __("Barcha bo'limlar") }}</div>
            <a href="{{ route('dashboard') }}" class="sheet-link"><i class="bi bi-grid-1x2-fill"></i> {{ __('Bosh sahifa') }}</a>
            @if (config('features.lessons_enabled'))
                <a href="{{ route('lessons.mine') }}" class="sheet-link"><i class="bi bi-collection-play"></i> {{ __('Mening darslarim') }}</a>
                <a href="{{ route('lesson') }}" class="sheet-link"><i class="bi bi-cloud-upload"></i> {{ __('Video dars joylash') }}</a>
            @endif
            <a href="{{ route('topics.index') }}" class="sheet-link"><i class="bi bi-diagram-3"></i> {{ __("Bo'lim va mavzular") }}</a>
            <a href="{{ route('tests.index') }}" class="sheet-link"><i class="bi bi-patch-question"></i> {{ __('Testlarim') }}</a>
            <a href="{{ route('books.mine') }}" class="sheet-link"><i class="bi bi-journal-bookmark-fill"></i> {{ __('Kitoblarim') }}</a>
            <a href="{{ route('interesting.index') }}" class="sheet-link"><i class="bi bi-controller"></i> {{ __("O'quv o'yinlari") }}</a>
            <a href="{{ route('teacher-students.index') }}" class="sheet-link"><i class="bi bi-mortarboard"></i> {{ __("O'quvchilarim") }}</a>
            @if (config('features.live_lessons_enabled'))
                <a href="{{ route('groups.index') }}" class="sheet-link"><i class="bi bi-camera-video-fill"></i> {{ __('Guruhlar / Jonli darslar') }}</a>
            @endif
            <a href="{{ route('teacher-plans.index') }}" class="sheet-link"><i class="bi bi-gem"></i> {{ __('Tariflar') }}</a>
            <a href="{{ route('teacher-subscription.index') }}" class="sheet-link"><i class="bi bi-star-fill"></i> {{ __('Obuna') }}</a>
            <a href="{{ route('teacher-wallet.index') }}" class="sheet-link"><i class="bi bi-wallet2"></i> {{ __('Hisobim') }}
                <span style="margin-left:auto;font-size:.8rem;color:var(--muted);">{{ number_format((int) auth()->user()->balance, 0, '.', ' ') }}</span>
            </a>
            {{-- <a href="{{ route('ai-connection.edit') }}" class="sheet-link"><i class="bi bi-stars"></i> Claude ulash</a> --}}
            <a href="{{ route('profile.edit') }}" class="sheet-link"><i class="bi bi-person-circle"></i> {{ __('Profil') }}</a>
            <div class="sheet-divider"></div>
            <a href="{{ route('logout') }}" class="sheet-link logout-link"
                onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                <i class="bi bi-door-open"></i> {{ __('Chiqish') }}
            </a>
        </div>

        <script src="{{ asset('vendor/bootstrap-5.3.3/bootstrap.bundle.min.js') }}">
        </script>

        <script src="{{ asset('js/layouts/teacher.js') }}?v={{ @filemtime(public_path('js/layouts/teacher.js')) }}"></script>
        @yield('scripts')
        @stack('scripts')
        @include('layouts.partials.user-name-styles')
    @include('layouts.partials.claude-fab')
    </body>

</html>
