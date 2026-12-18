<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" data-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <title>@hasSection('title') @yield('title') — DarsQil @else {{ __("O'quvchi kabineti — DarsQil") }} @endif</title>
    @includeWhen(session(\App\Listeners\LinkVisitToUser::SIGNED_UP_FLASH), 'partials.analytics', ['signUp' => true])

    <link
        href="{{ asset('vendor/fonts/fonts.css') }}"
        rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap-icons-1.11.3/bootstrap-icons.min.css') }}">

    <style>
        :root {
            --bg: #FAFAFB;
            --bg-soft: #F2F1F7;
            --card: #FFFFFF;
            --line: #ECEBF2;
            --text: #17171D;
            --muted: #83828F;
            --primary: #6C5CE7;
            --primary-soft: #EFEAFE;
            --mint: #12B886;
            --mint-soft: #E3F9F1;
            --coral: #FF6B6B;
            --coral-soft: #FFE9E9;
            --amber: #FFB020;
            --amber-soft: #FFF3DC;
            --shadow: 0 14px 34px -16px rgba(30, 25, 60, .14);
            --shadow-sm: 0 6px 16px -8px rgba(30, 25, 60, .10);
            --rail-w: 236px;
        }

        [data-theme="dark"] {
            --bg: #0E0E13;
            --bg-soft: #17171F;
            --card: #1A1A22;
            --line: #28282F;
            --text: #F1F1F6;
            --muted: #93939F;
            --primary: #9C8CFF;
            --primary-soft: rgba(156, 140, 255, .14);
            --mint: #2FD9A6;
            --mint-soft: rgba(47, 217, 166, .12);
            --coral: #FF8585;
            --coral-soft: rgba(255, 133, 133, .12);
            --amber: #FFC24B;
            --amber-soft: rgba(255, 194, 75, .12);
            --shadow: 0 14px 34px -16px rgba(0, 0, 0, .55);
            --shadow-sm: 0 6px 16px -8px rgba(0, 0, 0, .4);
        }

        * {
            box-sizing: border-box;
        }

        html,
        body {
            margin: 0;
            overflow-x: hidden;
        }

        body {
            background: var(--bg);
            color: var(--text);
            font-family: 'Inter', sans-serif;
            transition: background .35s ease, color .35s ease;
            -webkit-tap-highlight-color: transparent;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        button {
            font-family: inherit;
            cursor: pointer;
        }

        h1,
        h2,
        h3,
        .display {
            font-family: 'Sora', sans-serif;
        }

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(16px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .fade-up {
            animation: fadeUp .55s cubic-bezier(.2, .7, .3, 1) both;
        }

        /* SIDEBAR */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            width: var(--rail-w);
            background: var(--card);
            border-right: 1px solid var(--line);
            padding: 24px 18px;
            display: flex;
            flex-direction: column;
            z-index: 40;
            transition: background .35s ease, border-color .35s ease;
            overflow-y: auto;
            overscroll-behavior: contain;
            scrollbar-width: none;
            -ms-overflow-style: none;
        }

        .sidebar::-webkit-scrollbar {
            display: none;
        }

        /* Menyu ekranga sig'masa ham bandlar siqilmasin — sidebar o'zi aylantiriladi. */
        .sidebar > * {
            flex-shrink: 0;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 30px;
            padding: 0 6px;
        }

        .brand .dot {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            background: linear-gradient(135deg, var(--primary), #9C8CFF);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-weight: 800;
            font-family: 'Sora', sans-serif;
        }

        .brand span {
            font-family: 'Sora', sans-serif;
            font-weight: 800;
            font-size: 1.15rem;
        }

        .nav-eyebrow {
            font-size: .68rem;
            letter-spacing: .09em;
            text-transform: uppercase;
            color: var(--muted);
            font-weight: 700;
            margin: 16px 8px 8px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 12px;
            border-radius: 11px;
            color: var(--muted);
            font-weight: 600;
            font-size: .9rem;
            margin-bottom: 3px;
            transition: .2s;
        }

        .nav-link i {
            font-size: 1.05rem;
            width: 20px;
            text-align: center;
        }

        .nav-link:hover {
            background: var(--bg-soft);
            color: var(--text);
        }

        .nav-link.active {
            background: var(--primary-soft);
            color: var(--primary);
        }

        .sidebar-foot {
            margin-top: auto;
            border-top: 1px solid var(--line);
            padding-top: 16px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .mini-avatar {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: var(--mint-soft);
            color: #0C6B4F;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-family: 'Sora', sans-serif;
            overflow: hidden;
            flex-shrink: 0;
        }

        .mini-avatar img,
        .avatar-lg img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .logout-link {
            color: var(--coral) !important;
        }

        .logout-link:hover {
            background: var(--coral-soft) !important;
        }

        .logout-icon-btn {
            margin-left: auto;
            width: 34px;
            height: 34px;
            border-radius: 9px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--muted);
            font-size: 1rem;
            transition: .2s;
        }

        .logout-icon-btn:hover {
            background: var(--coral-soft);
            color: var(--coral);
        }

        /* MAIN */
        .main {
            margin-left: var(--rail-w);
            min-height: 100vh;
        }

        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 22px 32px;
            position: sticky;
            top: 0;
            background: var(--bg);
            z-index: 30;
            transition: background .35s ease;
        }

        .greet {
            min-width: 0;
            flex: 1 1 auto;
            overflow: hidden;
        }

        .greet-eyebrow {
            font-size: .72rem;
            letter-spacing: .09em;
            text-transform: uppercase;
            color: var(--primary);
            font-weight: 700;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .greet h1 {
            font-size: 1.5rem;
            margin: 4px 0 0;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 14px;
            flex-shrink: 0;
        }

        .icon-btn {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: var(--card);
            border: 1px solid var(--line);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--muted);
            font-size: 1.05rem;
            box-shadow: var(--shadow-sm);
            position: relative;
            transition: .2s;
        }

        .icon-btn:hover {
            color: var(--text);
            transform: translateY(-2px);
        }

        .icon-btn .dot {
            position: absolute;
            top: 8px;
            right: 9px;
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--coral);
        }

        .theme-toggle .bi-sun-fill {
            display: none;
        }

        [data-theme="dark"] .theme-toggle .bi-moon-stars-fill {
            display: none;
        }

        [data-theme="dark"] .theme-toggle .bi-sun-fill {
            display: inline;
        }

        .avatar-lg {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: linear-gradient(135deg, var(--mint), #33D6A0);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-weight: 700;
            font-family: 'Sora', sans-serif;
            overflow: hidden;
            flex-shrink: 0;
        }

        /* ===== YAKUNLANMAGAN TEST BANNERI ===== */
        .active-test-banner {
            display: flex;
            align-items: center;
            gap: 14px;
            margin: 0 32px 18px;
            padding: 14px 18px;
            border-radius: 16px;
            background: var(--primary-soft);
            border: 1.5px solid var(--primary);
            box-shadow: var(--shadow-sm);
            animation: fadeUp .45s ease both;
        }

        .atb-icon {
            width: 42px;
            height: 42px;
            flex-shrink: 0;
            border-radius: 12px;
            background: var(--primary);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.15rem;
        }

        .atb-body {
            flex: 1 1 auto;
            min-width: 0;
        }

        .atb-eyebrow {
            font-size: .68rem;
            font-weight: 700;
            letter-spacing: .08em;
            text-transform: uppercase;
            color: var(--primary);
        }

        .atb-title {
            font-family: 'Sora', sans-serif;
            font-weight: 700;
            font-size: .98rem;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .atb-note {
            font-size: .78rem;
            color: var(--muted);
        }

        .atb-timer {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            flex-shrink: 0;
            padding: 8px 12px;
            border-radius: 10px;
            background: var(--card);
            border: 1.5px solid var(--line);
            font-family: 'Sora', sans-serif;
            font-weight: 800;
            font-variant-numeric: tabular-nums;
        }

        .atb-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            flex-shrink: 0;
            padding: 10px 16px;
            border-radius: 10px;
            background: var(--primary);
            color: #fff;
            font-weight: 700;
            font-size: .88rem;
        }

        .atb-btn:hover {
            color: #fff;
            filter: brightness(1.08);
        }

        .active-test-banner.is-danger .atb-timer {
            border-color: var(--coral);
            color: var(--coral);
        }

        .active-test-banner.is-expired {
            background: var(--coral-soft);
            border-color: var(--coral);
        }

        .active-test-banner.is-expired .atb-icon,
        .active-test-banner.is-expired .atb-btn {
            background: var(--coral);
        }

        .active-test-banner.is-expired .atb-eyebrow,
        .active-test-banner.is-expired .atb-timer {
            color: var(--coral);
        }

        @media (max-width:767px) {
            .active-test-banner {
                margin: 0 18px 14px;
                flex-wrap: wrap;
                gap: 10px 12px;
            }

            .atb-body {
                flex-basis: calc(100% - 60px);
            }

            .atb-timer {
                margin-left: 54px;
            }

            .atb-btn {
                margin-left: auto;
            }
        }

        .page {
            padding: 6px 32px 50px;
        }

        .card {
            background: var(--card);
            border: 1px solid var(--line);
            border-radius: 18px;
            padding: 22px;
            box-shadow: var(--shadow-sm);
            margin-bottom: 18px;
            transition: background .35s ease, border-color .35s ease;
        }

        .card-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 16px;
        }

        .card-title {
            font-weight: 700;
            font-size: 1rem;
        }

        .card-link {
            font-size: .82rem;
            color: var(--primary);
            font-weight: 600;
        }

        /* BOTTOM NAV */
        .bottom-nav {
            display: none;
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: var(--card);
            border-top: 1px solid var(--line);
            padding: 8px 4px calc(8px + env(safe-area-inset-bottom));
            z-index: 50;
            justify-content: space-around;
            box-shadow: 0 -8px 20px -14px rgba(0, 0, 0, .15);
        }

        .bn-link {
            display: flex;
            flex: 1 1 0;
            min-width: 0;
            flex-direction: column;
            align-items: center;
            gap: 3px;
            color: var(--muted);
            font-size: 1.15rem;
            padding: 4px 8px;
            border-radius: 10px;
            background: none;
            border: none;
        }

        .bn-link span {
            font-size: .6rem;
            max-width: 100%;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            font-weight: 700;
        }

        .bn-link.active {
            color: var(--primary);
        }

        /* ===== BOTTOM SHEET (all sections, mobile) ===== */
        .sheet-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15, 15, 20, .5);
            z-index: 60;
            opacity: 0;
            transition: opacity .25s ease;
        }

        .sheet-overlay.show {
            display: block;
            opacity: 1;
        }

        .bottom-sheet {
            position: fixed;
            left: 0;
            right: 0;
            bottom: 0;
            background: var(--card);
            border-radius: 20px 20px 0 0;
            z-index: 61;
            padding: 10px 18px calc(18px + env(safe-area-inset-bottom));
            transform: translateY(100%);
            transition: transform .3s cubic-bezier(.2, .8, .3, 1);
            max-height: 78vh;
            overflow-y: auto;
            box-shadow: 0 -10px 40px rgba(0, 0, 0, .2);
        }

        .bottom-sheet.show {
            transform: translateY(0);
        }

        .sheet-handle {
            width: 38px;
            height: 4px;
            border-radius: 4px;
            background: var(--line);
            margin: 6px auto 14px;
        }

        .sheet-title {
            font-weight: 700;
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: .06em;
            font-size: .7rem;
            margin-bottom: 10px;
        }

        .sheet-link {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 13px 8px;
            border-radius: 12px;
            color: var(--text);
            font-weight: 600;
            font-size: .92rem;
        }

        .sheet-link i {
            font-size: 1.2rem;
            width: 22px;
            text-align: center;
            color: var(--muted);
        }

        .sheet-link:active {
            background: var(--bg-soft);
        }

        .sheet-divider {
            height: 1px;
            background: var(--line);
            margin: 8px 0;
        }

        .sheet-link.logout-link i {
            color: var(--coral);
        }

        @media (max-width:767px) {
            .sidebar {
                display: none;
            }

            .main {
                margin-left: 0;
                padding-bottom: 76px;
            }

            .bottom-nav {
                display: flex;
            }

            .topbar {
                padding: 16px 18px;
            }

            .page {
                padding: 0 18px 30px;
            }

            .greet h1 {
                font-size: 1.2rem;
            }

            .card {
                padding: 16px;
            }

            .icon-btn {
                width: 38px;
                height: 38px;
                font-size: .95rem;
            }

            .avatar-lg {
                width: 38px;
                height: 38px;
            }

            .topbar-right {
                gap: 8px;
            }
        }

        @yield('styles');

        /* Katalog guruhlari (testlar, kitoblar): fan yoki o'qituvchi sarlavhasi va obuna holati */
        .catalog-total {
            display: inline-block;
            margin-left: 6px;
            padding: 2px 9px;
            border-radius: 999px;
            background: var(--primary-soft);
            color: var(--primary);
            font-size: .74rem;
            vertical-align: middle;
        }

        .catalog-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
        }

        .group-switch {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 4px;
            border-radius: 12px;
            background: var(--bg-soft);
            font-size: .8rem;
            flex-wrap: wrap;
            max-width: 100%;
        }

        @media (max-width: 360px) {
            .group-switch > span {
                display: none;
            }
        }

        .group-switch > span {
            color: var(--muted);
            padding: 0 6px;
        }

        .group-switch a {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 6px 12px;
            border-radius: 9px;
            color: var(--muted);
            font-weight: 700;
        }

        .group-switch a.active {
            background: var(--card);
            color: var(--primary);
            box-shadow: 0 1px 4px rgba(0, 0, 0, .08);
        }

        .catalog-group + .catalog-group {
            margin-top: 26px;
            padding-top: 22px;
            border-top: 1px dashed var(--line);
        }

        .group-head {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 14px;
        }

        .group-avatar {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            flex-shrink: 0;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, var(--primary), #9C8CFF);
            color: #fff;
            font-family: 'Sora', sans-serif;
            font-weight: 700;
        }

        .group-avatar.is-science {
            border-radius: 12px;
            background: var(--primary-soft);
            color: var(--primary);
            font-size: 1.2rem;
        }

        .group-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .group-info {
            flex: 1;
            min-width: 0;
        }

        .group-title {
            font-family: 'Sora', sans-serif;
            font-weight: 700;
            font-size: 1.02rem;
        }

        .group-sub {
            font-size: .78rem;
            color: var(--muted);
        }

        .sub-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 12px;
            border-radius: 10px;
            font-size: .8rem;
            font-weight: 700;
            border: none;
        }

        .sub-pill.is-active {
            background: var(--mint-soft);
            color: var(--mint);
        }

        .sub-pill.is-offer {
            background: var(--primary);
            color: #fff;
            cursor: pointer;
        }

        .access-pill {
            display: flex;
            align-items: center;
            gap: 6px;
            min-height: 32px;
            padding: 7px 10px;
            border-radius: 10px;
            font-size: .78rem;
            font-weight: 700;
            line-height: 1.25;
            margin: 0;
        }

        .access-pill.is-free {
            background: var(--mint-soft);
            color: var(--mint);
        }

        .access-pill.is-price {
            background: var(--amber-soft);
            color: #8A6100;
        }

        /* Katalog kartalari (testlar, kitoblar): bir qatordagi kartalar bir xil
           balandlikda, holat va tugmalar esa har doim kartaning pastida turadi. */
        .test-grid,
        .book-grid {
            align-items: stretch;
        }

        .test-card,
        .book-card {
            height: 100%;
        }

        .test-card-title,
        .book-card-title {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            min-height: calc(1.35em * 2);
        }

        .test-card-meta span,
        .book-card-meta span {
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .book-card-desc {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .card-foot {
            margin-top: auto;
            padding-top: 6px;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .card-foot form {
            margin: 0;
        }

        .card-foot .test-card-btn,
        .card-foot .book-card-btn {
            margin-top: 0;
            min-height: 42px;
        }

        .card-foot .buy-btn-row {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 8px;
        }

        .card-foot .buy-btn-row button {
            width: 100%;
            height: 100%;
        }

        @media (max-width: 767px) {
            .test-card-title,
            .book-card-title {
                min-height: 0;
            }

            /* Mobil: qidiruv to'liq kenglikda, filtrlar va tugma ikki ustunda. */
            .test-filter-bar,
            .book-filter-bar {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .test-filter-bar > input,
            .book-filter-bar > input {
                grid-column: 1 / -1;
            }

            .test-filter-bar > select,
            .test-filter-bar > button,
            .book-filter-bar > select,
            .book-filter-bar > button {
                width: 100%;
                min-width: 0;
                justify-content: center;
            }
        }

        .access-pill.is-subscription {
            background: var(--mint-soft);
            color: var(--mint);
        }

        .access-pill.is-bought {
            background: var(--primary-soft);
            color: var(--primary);
        }

        .access-note {
            font-size: .74rem;
            line-height: 1.4;
            color: var(--muted);
            margin: 0;
        }

        .test-card-teacher {
            font-weight: 700;
            color: var(--primary);
        }
    </style>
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
            <i class="bi bi-box-arrow-right"></i> {{ __('Chiqish') }}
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
                <i class="bi bi-box-arrow-right"></i>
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
                <a href="{{ route('logout') }}" class="icon-btn logout-topbar-btn" title="{{ __('Chiqish') }}"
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
            <i class="bi bi-box-arrow-right"></i> {{ __('Chiqish') }}
        </a>
    </div>

    <script>
        const root = document.documentElement;

        const sheet = document.getElementById('bottomSheet');
        const sheetOverlay = document.getElementById('sheetOverlay');
        const moreBtn = document.getElementById('moreBtn');

        function openSheet() {
            sheet.classList.add('show');
            sheetOverlay.classList.add('show');
            document.body.style.overflow = 'hidden';
        }

        function closeSheet() {
            sheet.classList.remove('show');
            sheetOverlay.classList.remove('show');
            document.body.style.overflow = '';
        }
        moreBtn?.addEventListener('click', openSheet);
        sheetOverlay?.addEventListener('click', closeSheet);
        const toggleBtn = document.getElementById('themeToggle');
        const saved = localStorage.getItem('darsqil-theme');
        if (saved) root.setAttribute('data-theme', saved);

        toggleBtn.addEventListener('click', () => {
            const next = root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
            root.setAttribute('data-theme', next);
            localStorage.setItem('darsqil-theme', next);
        });
    </script>

    <script>
        // Test vaqti: 1 soatdan ko'p bo'lsa "1:05:09", aks holda "05:09".
        window.formatTestTime = function(totalSeconds) {
            const h = Math.floor(totalSeconds / 3600);
            const m = Math.floor((totalSeconds % 3600) / 60);
            const s = totalSeconds % 60;
            const mm = String(m).padStart(2, '0');
            const ss = String(s).padStart(2, '0');
            return h > 0 ? h + ':' + mm + ':' + ss : mm + ':' + ss;
        };

        // Yakunlanmagan test banneri — vaqt boshqa sahifalarda ham jonli kamayib boradi.
        (function() {
            const banner = document.getElementById('activeTestBanner');
            if (!banner) return;

            const timer = banner.querySelector('#activeTestTimer span');
            const note = document.getElementById('activeTestNote');
            const btn = document.getElementById('activeTestBtn');
            const deadline = Date.now() + parseInt(banner.dataset.remaining, 10) * 1000;

            function tick() {
                const remaining = Math.max(0, Math.round((deadline - Date.now()) / 1000));
                timer.textContent = window.formatTestTime(remaining);
                banner.classList.toggle('is-danger', remaining > 0 && remaining <= 300);

                if (remaining === 0) {
                    banner.classList.add('is-expired');
                    note.textContent = 'Vaqt tugadi — belgilagan javoblaringiz bilan yakunlang.';
                    btn.innerHTML = '<i class="bi bi-check2-circle"></i> Yakunlash';
                    clearInterval(interval);
                }
            }

            const interval = setInterval(tick, 1000);
            tick();
        })();
    </script>

    @yield('scripts')
    @include('layouts.partials.user-name-styles')
    @include('layouts.partials.claude-fab')
</body>

</html>
