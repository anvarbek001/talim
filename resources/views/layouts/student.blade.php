<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" data-theme="light">

<head>
    <meta charset="UTF-8">
    @include('partials.favicon')
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <title>@hasSection('title') @yield('title') — DarsQil @else {{ __("O'quvchi kabineti — DarsQil") }} @endif</title>
    @includeWhen(session(\App\Listeners\LinkVisitToUser::SIGNED_UP_FLASH), 'partials.analytics', ['signUp' => true])

    <link
        href="{{ asset('vendor/fonts/fonts.css') }}"
        rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap-icons-1.11.3/bootstrap-icons.min.css') }}">

    <link rel="stylesheet" href="{{ asset('css/layouts/student.css') }}?v={{ @filemtime(public_path('css/layouts/student.css')) }}">
    @include('layouts.partials.ui-kit')
</head>

<body>

    <aside class="sidebar">
        <div class="brand">
            <div class="dot">D</div><span>DarsQil</span>
        </div>

        <div class="nav-eyebrow">{{ __('Umumiy') }}</div>
        <a href="{{ route('student_dashboard') }}"
            class="nav-link {{ request()->routeIs('student_dashboard') ? 'active' : '' }}">
            <i class="bi bi-grid-1x2-fill"></i> {{ __('Bosh sahifa') }}
        </a>
        @if (config('features.lessons_enabled'))
            <a href="{{ route('student-lessons.index') }}"
                class="nav-link {{ request()->routeIs('student-lessons.*') ? 'active' : '' }}">
                <i class="bi bi-camera-reels"></i> {{ __('Darslarim') }}
            </a>
        @endif
        <a href="{{ route('student-tests.index') }}"
            class="nav-link {{ request()->routeIs('student-tests.*') ? 'active' : '' }}">
            <i class="bi bi-patch-question"></i> {{ __('Testlarim') }}
        </a>
        <a href="{{ route('student-review.index') }}"
            class="nav-link {{ request()->routeIs('student-review.*') ? 'active' : '' }}">
            <i class="bi bi-arrow-repeat"></i> {{ __('Xatolar ustida ishlash') }}
        </a>
        <a href="{{ route('student-books.index') }}"
            class="nav-link {{ request()->routeIs('student-books.*') ? 'active' : '' }}">
            <i class="bi bi-journal-bookmark-fill"></i> {{ __('Kitoblarim') }}
        </a>
        <a href="{{ route('student-teachers.index') }}"
            class="nav-link {{ request()->routeIs('student-teachers.*') ? 'active' : '' }}">
            <i class="bi bi-person-video3"></i> {{ __("O'qituvchilar") }}
        </a>
        <a href="{{ route('student-statistics.index') }}"
            class="nav-link {{ request()->routeIs('student-statistics.*') ? 'active' : '' }}">
            <i class="bi bi-graph-up"></i> {{ __('Progressim') }}
        </a>
        @if (config('features.live_lessons_enabled'))
            <a href="{{ route('student-groups.index') }}"
                class="nav-link {{ request()->routeIs(['student-groups.*', 'groups.show']) ? 'active' : '' }}">
                <i class="bi bi-camera-video-fill"></i> {{ __('Guruhlarim') }}
            </a>
        @endif

        <div class="nav-eyebrow">{{ __('Hisob') }}</div>
        <a href="{{ route('student-payments.index') }}"
            class="nav-link {{ request()->routeIs('student-payments.*') ? 'active' : '' }}">
            <i class="bi bi-wallet2"></i> {{ __("To'lovlarim") }}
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
                <div style="font-size:.85rem;font-weight:700;">@include('layouts.partials.user-name', ['name' => auth()->user()->name, 'withBadge' => false])</div>
                <div style="font-size:.72rem;color:var(--muted);">{{ auth()->user()->subscriptionBadge()['label'] ?? __("O'quvchi") }}</div>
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
                <h1>{!! __('Salom, :name!', ['name' => trim(view('layouts.partials.user-name', ['name' => explode(' ', auth()->user()->name)[0], 'withBadge' => false])->render())]) !!}@include('layouts.partials.user-name', ['name' => '', 'onlyBadge' => true])</h1>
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

        @unless (request()->routeIs('student-tests.show'))
            @php($activeAttempt = auth()->user()->activeTestAttempt())
            @if ($activeAttempt)
                @php($activeRemaining = $activeAttempt->remainingSeconds())
                <div class="active-test-banner {{ $activeRemaining === 0 ? 'is-expired' : '' }}" id="activeTestBanner"
                    data-remaining="{{ $activeRemaining }}">
                    <div class="atb-icon"><i class="bi bi-hourglass-split"></i></div>
                    <div class="atb-body">
                        <div class="atb-eyebrow">{{ __('Yakunlanmagan test') }}</div>
                        <div class="atb-title">{{ $activeAttempt->testable->title }}</div>
                        <div class="atb-note" id="activeTestNote">
                            @if ($activeRemaining === 0)
                                {{ __('Vaqt tugadi — belgilagan javoblaringiz bilan yakunlang.') }}
                            @else
                                {{ __("Vaqt to'xtamaydi, test ishlanmoqda. Javoblaringiz saqlangan.") }}
                            @endif
                        </div>
                    </div>
                    <div class="atb-timer" id="activeTestTimer">
                        <i class="bi bi-stopwatch"></i>
                        <span>{{ gmdate($activeRemaining >= 3600 ? 'G:i:s' : 'i:s', $activeRemaining) }}</span>
                    </div>
                    <a href="{{ route('student-tests.show', $activeAttempt) }}" class="atb-btn" id="activeTestBtn">
                        @if ($activeRemaining === 0)
                            <i class="bi bi-check2-circle"></i> {{ __('Yakunlash') }}
                        @else
                            <i class="bi bi-play-fill"></i> {{ __('Davom etish') }}
                        @endif
                    </a>
                </div>
            @endif
        @endunless

        @yield('content')
    </div>

    <nav class="bottom-nav">
        <a href="{{ route('student_dashboard') }}"
            class="bn-link {{ request()->routeIs('student_dashboard') ? 'active' : '' }}">
            <i class="bi bi-grid-1x2-fill"></i><span>{{ __('Bosh') }}</span>
        </a>
        @if (config('features.lessons_enabled'))
            <a href="{{ route('student-lessons.index') }}"
                class="bn-link {{ request()->routeIs('student-lessons.*') ? 'active' : '' }}">
                <i class="bi bi-camera-reels"></i><span>{{ __('Darslar') }}</span>
            </a>
        @endif
        <a href="{{ route('student-tests.index') }}"
            class="bn-link {{ request()->routeIs('student-tests.*') ? 'active' : '' }}">
            <i class="bi bi-patch-question"></i><span>{{ __('Testlar') }}</span>
        </a>
        <a href="{{ route('student-books.index') }}"
            class="bn-link {{ request()->routeIs('student-books.*') ? 'active' : '' }}">
            <i class="bi bi-journal-bookmark-fill"></i><span>{{ __('Kitoblar') }}</span>
        </a>
        <a href="{{ route('student-statistics.index') }}"
            class="bn-link {{ request()->routeIs('student-statistics.*') ? 'active' : '' }}">
            <i class="bi bi-graph-up"></i><span>{{ __('Progress') }}</span>
        </a>
        <button type="button" class="bn-link" id="moreBtn"><i
                class="bi bi-grid-3x3-gap-fill"></i><span>{{ __("Ko'proq") }}</span></button>
    </nav>

    <div class="sheet-overlay" id="sheetOverlay"></div>
    <div class="bottom-sheet" id="bottomSheet">
        <div class="sheet-handle"></div>
        <div class="sheet-title">{{ __("Barcha bo'limlar") }}</div>
        <a href="#" class="sheet-link"><i class="bi bi-bell"></i> {{ __('Bildirishnomalar') }}</a>
        <a href="{{ route('student_dashboard') }}" class="sheet-link"><i class="bi bi-grid-1x2-fill"></i> {{ __('Bosh sahifa') }}</a>
        @if (config('features.lessons_enabled'))
            <a href="{{ route('student-lessons.index') }}" class="sheet-link"><i class="bi bi-camera-reels"></i>
                {{ __('Darslarim') }}</a>
        @endif
        <a href="{{ route('student-tests.index') }}" class="sheet-link"><i class="bi bi-patch-question"></i>
            {{ __('Testlarim') }}</a>
        <a href="{{ route('student-review.index') }}" class="sheet-link"><i class="bi bi-arrow-repeat"></i> {{ __('Xatolar ustida ishlash') }}</a>
        <a href="{{ route('student-books.index') }}" class="sheet-link"><i class="bi bi-journal-bookmark-fill"></i>
            {{ __('Kitoblarim') }}</a>
        <a href="{{ route('student-teachers.index') }}" class="sheet-link"><i class="bi bi-person-video3"></i>
            {{ __("O'qituvchilar va obuna") }}</a>
        <a href="{{ route('student-statistics.index') }}" class="sheet-link"><i class="bi bi-graph-up"></i>
            {{ __('Progressim') }}</a>
        @if (config('features.live_lessons_enabled'))
            <a href="{{ route('student-groups.index') }}" class="sheet-link"><i class="bi bi-camera-video-fill"></i>
                {{ __('Guruhlarim') }}</a>
        @endif
        <a href="{{ route('student-payments.index') }}" class="sheet-link"><i class="bi bi-wallet2"></i>
            {{ __("To'lovlarim") }}</a>
        {{-- <a href="{{ route('ai-connection.edit') }}" class="sheet-link"><i class="bi bi-stars"></i> Claude ulash</a> --}}
        <div class="sheet-divider"></div>
        <a href="{{ route('logout') }}" class="sheet-link logout-link"
            onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
            <i class="bi bi-door-open"></i> {{ __('Chiqish') }}
        </a>
    </div>

    <script src="{{ asset('js/layouts/student.js') }}?v={{ @filemtime(public_path('js/layouts/student.js')) }}"></script>

    @yield('scripts')
    @include('layouts.partials.user-name-styles')
    @include('layouts.partials.claude-fab')
</body>

</html>
