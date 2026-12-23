<!DOCTYPE html>
<html lang="uz" data-theme="light">

    <head>
        <meta charset="UTF-8">
        @include('partials.favicon')
        <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="robots" content="noindex, nofollow">
        <title>@hasSection('title') @yield('title') — DarsQil Admin @else Administrator kabineti — DarsQil @endif</title>

        <link href="{{ asset('vendor/bootstrap-5.3.3/bootstrap.min.css') }}" rel="stylesheet">
        <link rel="stylesheet" href="{{ asset('css/bootstrap-theme.css') }}?v={{ @filemtime(public_path('css/bootstrap-theme.css')) }}">
        <link
            href="{{ asset('vendor/fonts/fonts.css') }}"
            rel="stylesheet">
        <link rel="stylesheet" href="{{ asset('vendor/bootstrap-icons-1.11.3/bootstrap-icons.min.css') }}">

        <link rel="stylesheet" href="{{ asset('css/layouts/admin.css') }}?v={{ @filemtime(public_path('css/layouts/admin.css')) }}">
    </head>

    <body>

        <aside class="sidebar">
            <div class="brand">
                <div class="dot">D</div><span>DarsQil</span>
            </div>

            <div class="nav-eyebrow">Umumiy</div>
            <a href="{{ route('admin.dashboard') }}"
                class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="bi bi-bar-chart-line"></i> Statistika
            </a>
            <a href="{{ route('admin.traffic') }}"
                class="nav-link {{ request()->routeIs('admin.traffic') ? 'active' : '' }}">
                <i class="bi bi-graph-up-arrow"></i> Trafik
            </a>
            <a href="{{ route('admin.users.index') }}"
                class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                <i class="bi bi-people"></i> Foydalanuvchilar
            </a>
            <div class="nav-eyebrow">Kontent</div>
            <a href="{{ route('admin.books.index') }}"
                class="nav-link {{ request()->routeIs('admin.books.*') ? 'active' : '' }}">
                <i class="bi bi-file-earmark-pdf"></i> Kitoblar
            </a>
            @if (config('features.lessons_enabled'))
                <a href="{{ route('admin.lessons.index') }}"
                    class="nav-link {{ request()->routeIs('admin.lessons.*') ? 'active' : '' }}">
                    <i class="bi bi-camera-reels"></i> Video darslar
                </a>
            @endif
            <a href="{{ route('admin.tests.index') }}"
                class="nav-link {{ request()->routeIs('admin.tests.*') ? 'active' : '' }}">
                <i class="bi bi-patch-question"></i> Testlar
            </a>
            <div class="nav-eyebrow">Moliya</div>
            <a href="{{ route('admin.profit') }}"
                class="nav-link {{ request()->routeIs('admin.profit') ? 'active' : '' }}">
                <i class="bi bi-piggy-bank"></i> Platforma foydasi
            </a>
            <a href="{{ route('admin.purchases.index') }}"
                class="nav-link {{ request()->routeIs('admin.purchases.*') ? 'active' : '' }}">
                <i class="bi bi-receipt"></i> Xaridlar
            </a>
            <a href="{{ route('admin.transactions.index') }}"
                class="nav-link {{ request()->routeIs('admin.transactions.*') ? 'active' : '' }}">
                <i class="bi bi-credit-card-2-front"></i> Tranzaksiyalar
            </a>
            <a href="{{ route('admin.payouts.index') }}"
                class="nav-link {{ request()->routeIs('admin.payouts.*') ? 'active' : '' }}">
                <i class="bi bi-cash-coin"></i> O'qituvchi hisoblari
            </a>
            <div class="nav-eyebrow">Muloqot</div>
            <a href="{{ route('admin.feedback.index') }}"
                class="nav-link {{ request()->routeIs('admin.feedback.*') ? 'active' : '' }}">
                <i class="bi bi-chat-quote"></i> Fikr-mulohazalar
                @if ($pendingFeedbackCount > 0)
                    <span style="margin-left:auto;background:var(--coral);color:#fff;font-size:.7rem;font-weight:700;padding:1px 8px;border-radius:999px;">{{ $pendingFeedbackCount }}</span>
                @endif
            </a>
            <a href="{{ route('admin.suggestions.index') }}"
                class="nav-link {{ request()->routeIs('admin.suggestions.*') ? 'active' : '' }}">
                <i class="bi bi-lightbulb"></i> Taklif va kamchiliklar
                @if ($newSuggestionCount > 0)
                    <span style="margin-left:auto;background:var(--coral);color:#fff;font-size:.7rem;font-weight:700;padding:1px 8px;border-radius:999px;">{{ $newSuggestionCount }}</span>
                @endif
            </a>

            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
                @csrf
            </form>
            <div class="sidebar-foot">
                <div class="mini-avatar">
                    @if (auth()->user()->avatarUrl())
                        <img src="{{ auth()->user()->avatarUrl() }}" alt="{{ auth()->user()->name }}">
                    @else
                        {{ auth()->user()->initials() }}
                    @endif
                </div>
                <div>
                    <div style="font-size:.85rem;font-weight:700;">{{ auth()->user()->name }}</div>
                    <div style="font-size:.72rem;color:var(--muted);">Administrator</div>
                </div>
                <a href="#" class="logout-icon-btn" title="Chiqish" aria-label="Chiqish"
                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <i class="bi bi-box-arrow-right"></i>
                </a>
            </div>
        </aside>

        <div class="main">
            <div class="topbar">
                <div class="greet">
                    <div class="greet-eyebrow">Administrator</div>
                    <div class="greet-name">{{ auth()->user()->name }}</div>
                </div>
                <div class="topbar-right">
                    <button class="icon-btn theme-toggle" id="themeToggle" title="Rejimni almashtirish" aria-label="Rejimni almashtirish">
                        <i class="bi bi-moon-stars-fill"></i>
                        <i class="bi bi-sun-fill"></i>
                    </button>
                    <a href="{{ route('logout') }}" class="icon-btn topbar-logout" aria-label="Chiqish" title="Chiqish"
                        onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="bi bi-box-arrow-right"></i>
                    </a>
                    <div class="avatar-lg">
                        @if (auth()->user()->avatarUrl())
                            <img src="{{ auth()->user()->avatarUrl() }}" alt="{{ auth()->user()->name }}">
                        @else
                            {{ auth()->user()->initials() }}
                        @endif
                    </div>
                </div>
            </div>
            @yield('content')
        </div>

        <nav class="bottom-nav">
            <a href="{{ route('admin.dashboard') }}"
                class="bn-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="bi bi-bar-chart-line"></i><span>Statistika</span>
            </a>
            <a href="{{ route('admin.users.index') }}"
                class="bn-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                <i class="bi bi-people"></i><span>Userlar</span>
            </a>
            <a href="{{ route('admin.purchases.index') }}"
                class="bn-link {{ request()->routeIs('admin.purchases.*') ? 'active' : '' }}">
                <i class="bi bi-receipt"></i><span>Xaridlar</span>
            </a>
            <a href="{{ route('admin.payouts.index') }}"
                class="bn-link {{ request()->routeIs('admin.payouts.*') ? 'active' : '' }}">
                <i class="bi bi-cash-coin"></i><span>To'lovlar</span>
            </a>
            <button type="button" class="bn-link" id="moreBtn">
                <i class="bi bi-grid-3x3-gap-fill"></i><span>Ko'proq</span>
            </button>
        </nav>

        <div class="sheet-overlay" id="sheetOverlay"></div>
        <div class="bottom-sheet" id="bottomSheet">
            <div class="sheet-handle"></div>
            <div class="sheet-title">Barcha bo'limlar</div>
            <a href="{{ route('admin.dashboard') }}" class="sheet-link"><i class="bi bi-bar-chart-line"></i> Statistika</a>
            <a href="{{ route('admin.traffic') }}" class="sheet-link"><i class="bi bi-graph-up-arrow"></i> Trafik</a>
            <a href="{{ route('admin.profit') }}" class="sheet-link"><i class="bi bi-piggy-bank"></i> Platforma foydasi</a>
            <a href="{{ route('admin.users.index') }}" class="sheet-link"><i class="bi bi-people"></i> Foydalanuvchilar</a>
            <a href="{{ route('admin.books.index') }}" class="sheet-link"><i class="bi bi-file-earmark-pdf"></i> Kitoblar</a>
            @if (config('features.lessons_enabled'))
                <a href="{{ route('admin.lessons.index') }}" class="sheet-link"><i class="bi bi-camera-reels"></i> Video darslar</a>
            @endif
            <a href="{{ route('admin.tests.index') }}" class="sheet-link"><i class="bi bi-patch-question"></i> Testlar</a>
            <a href="{{ route('admin.purchases.index') }}" class="sheet-link"><i class="bi bi-receipt"></i> Xaridlar</a>
            <a href="{{ route('admin.transactions.index') }}" class="sheet-link"><i class="bi bi-credit-card-2-front"></i> Tranzaksiyalar</a>
            <a href="{{ route('admin.feedback.index') }}" class="sheet-link"><i class="bi bi-chat-quote"></i> Fikr-mulohazalar
                @if ($pendingFeedbackCount > 0)
                    <span style="margin-left:auto;background:var(--coral);color:#fff;font-size:.7rem;font-weight:700;padding:1px 8px;border-radius:999px;">{{ $pendingFeedbackCount }}</span>
                @endif
            </a>
            <a href="{{ route('admin.suggestions.index') }}" class="sheet-link"><i class="bi bi-lightbulb"></i> Taklif va kamchiliklar
                @if ($newSuggestionCount > 0)
                    <span style="margin-left:auto;background:var(--coral);color:#fff;font-size:.7rem;font-weight:700;padding:1px 8px;border-radius:999px;">{{ $newSuggestionCount }}</span>
                @endif
            </a>
            <a href="{{ route('admin.payouts.index') }}" class="sheet-link"><i class="bi bi-cash-coin"></i> O'qituvchi hisoblari</a>
            <div class="sheet-divider"></div>
            <a href="{{ route('logout') }}" class="sheet-link logout-link"
                onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                <i class="bi bi-box-arrow-right"></i> Chiqish
            </a>
        </div>

        <script src="{{ asset('vendor/bootstrap-5.3.3/bootstrap.bundle.min.js') }}">
        </script>

        <script src="{{ asset('js/layouts/admin.js') }}?v={{ @filemtime(public_path('js/layouts/admin.js')) }}"></script>

        @yield('scripts')
    </body>

</html>
