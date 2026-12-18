<!DOCTYPE html>
<html lang="uz" data-theme="light">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="robots" content="noindex, nofollow">
        <title>@hasSection('title') @yield('title') — DarsQil Admin @else Administrator kabineti — DarsQil @endif</title>

        <link href="{{ asset('vendor/bootstrap-5.0.2/bootstrap.min.css') }}" rel="stylesheet">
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
                overflow-x: clip;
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

            /* ===== SIDEBAR ===== */
            .sidebar {
                position: fixed;
                top: 0;
                left: 0;
                bottom: 0;
                width: var(--rail-w);
                background: var(--card);
                border-right: 1px solid var(--line);
                padding: 18px 14px;
                display: flex;
                flex-direction: column;
                z-index: 40;
                transition: background .35s ease, border-color .35s ease;
                overflow-y: auto;
                overscroll-behavior: contain;
                scrollbar-width: none;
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
                margin-bottom: 8px;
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
                margin: 12px 10px 4px;
            }

            .nav-link {
                display: flex;
                align-items: center;
                gap: 12px;
                padding: 7px 10px;
                border-radius: 10px;
                color: var(--muted);
                font-weight: 600;
                font-size: .87rem;
                margin-bottom: 1px;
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
                padding-top: 12px;
                display: flex;
                align-items: center;
                gap: 10px;
            }

            .mini-avatar {
                width: 36px;
                height: 36px;
                border-radius: 10px;
                background: var(--coral-soft);
                color: var(--coral);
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

            /* ===== MAIN ===== */
            .main {
                margin-left: var(--rail-w);
                min-height: 100vh;
            }

            .topbar {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 10px;
                padding: 12px 32px;
                border-bottom: 1px solid var(--line);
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

            .greet-name {
                font-family: 'Sora', sans-serif;
                font-weight: 700;
                font-size: 1rem;
                margin: 2px 0 0;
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
                background: linear-gradient(135deg, var(--coral), #FF9B7B);
                display: flex;
                align-items: center;
                justify-content: center;
                color: #fff;
                font-weight: 700;
                font-family: 'Sora', sans-serif;
                overflow: hidden;
                flex-shrink: 0;
            }

            .page {
                padding: 22px 32px 40px;
                max-width: 1440px;
            }

            /* ===== BOTTOM NAV (mobile) ===== */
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
                font-size: .95rem;
                margin-bottom: 10px;
                color: var(--muted);
                text-transform: uppercase;
                letter-spacing: .06em;
                font-size: .7rem;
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
                    padding: 10px 16px;
                }

                .page {
                    padding: 16px 16px 24px;
                }

                .greet-name {
                    font-size: .95rem;
                }
            }

            /* ===== SHARED ADMIN PAGE COMPONENTS ===== */
            .page-head {
                margin-bottom: 16px;
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 16px;
                flex-wrap: wrap;
            }

            .page-head h1 {
                font-size: 1.5rem;
                margin: 4px 0 6px;
            }

            .page-sub {
                color: var(--muted);
                font-size: .88rem;
                margin: 0;
                max-width: 680px;
            }

            .card {
                background: var(--card);
                border: 1px solid var(--line);
                border-radius: 16px;
                padding: 18px;
                box-shadow: var(--shadow-sm);
                margin-bottom: 18px;
            }

            .card-head {
                display: flex;
                align-items: center;
                justify-content: space-between;
                margin-bottom: 16px;
                gap: 10px;
                flex-wrap: wrap;
            }

            .card-title {
                font-weight: 700;
                font-size: 1rem;
            }

            .card-sub-text {
                font-size: .82rem;
                color: var(--muted);
                margin-top: 2px;
            }

            .data-table {
                width: 100%;
                border-collapse: collapse;
                font-size: .86rem;
            }

            .data-table th,
            .data-table td {
                padding: 10px;
                text-align: left;
                vertical-align: middle;
                overflow-wrap: anywhere;
                font-variant-numeric: tabular-nums;
            }

            .data-table th {
                color: var(--muted);
                font-size: .72rem;
                font-weight: 700;
                text-transform: uppercase;
                letter-spacing: .03em;
                border-bottom: 1.5px solid var(--line);
                overflow-wrap: normal;
            }

            .data-table tbody tr {
                border-bottom: 1px solid var(--line);
            }

            .data-table tbody tr:last-child {
                border-bottom: none;
            }

            .data-table tbody tr:hover {
                background: var(--bg-soft);
            }

            .cell-strong {
                font-weight: 700;
            }

            .cell-muted {
                color: var(--muted);
                font-size: .82rem;
            }

            .empty-hint {
                display: flex;
                align-items: center;
                gap: 8px;
                padding: 11px 13px;
                border-radius: 10px;
                background: var(--amber-soft);
                color: #8A6100;
                font-size: .84rem;
                border: 1px dashed #E0B24C;
            }

            [data-theme="dark"] .empty-hint {
                color: var(--amber);
            }

            .empty-hint.is-success {
                margin-bottom: 14px;
                background: var(--mint-soft);
                color: var(--mint);
                border-color: var(--mint);
            }

            .empty-hint.is-error {
                margin-bottom: 14px;
                background: var(--coral-soft);
                color: var(--coral);
                border-color: var(--coral);
            }

            .badge-role {
                display: inline-flex;
                align-items: center;
                gap: 5px;
                padding: 4px 10px;
                border-radius: 20px;
                font-size: .72rem;
                font-weight: 700;
                background: var(--primary-soft);
                color: var(--primary);
                text-transform: capitalize;
            }

            .btn {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                gap: 6px;
                border: none;
                border-radius: 10px;
                cursor: pointer;
                font-weight: 600;
                font-size: .84rem;
                padding: 9px 16px;
                transition: .2s;
                font-family: 'Inter', sans-serif;
            }

            .btn-primary {
                background: var(--primary);
                color: #fff;
            }

            .btn-primary:hover {
                filter: brightness(1.08);
            }

            .btn-outline {
                background: transparent;
                border: 1px solid var(--line);
                color: var(--text);
            }

            .btn-outline:hover {
                background: var(--bg-soft);
            }

            .btn-danger {
                background: var(--coral-soft);
                color: var(--coral);
            }

            .btn-danger:hover {
                background: var(--coral);
                color: #fff;
            }

            .btn-sm {
                padding: 6px 12px;
                font-size: .78rem;
                border-radius: 8px;
            }

            .actions-cell {
                white-space: nowrap;
            }

            .actions-cell form {
                display: inline-block;
                margin-left: 4px;
            }

            /* Tor ekranda jadval yon tomonga surilmaydi: har qator "nom — qiymat" ko'rinishidagi kartochka. */
            @media (max-width:1023px) {
                .data-table,
                .data-table tbody,
                .data-table tr,
                .data-table td {
                    display: block;
                }

                .data-table thead {
                    display: none;
                }

                .data-table tbody tr,
                .data-table tbody tr:last-child {
                    border: 1px solid var(--line);
                    border-radius: 12px;
                    padding: 6px 12px;
                    margin-bottom: 10px;
                }

                .data-table td {
                    position: relative;
                    padding: 6px 0 6px 40%;
                    text-align: right;
                    min-height: 32px;
                }

                .data-table td::before {
                    content: attr(data-label);
                    position: absolute;
                    left: 0;
                    top: 6px;
                    width: 38%;
                    text-align: left;
                    color: var(--muted);
                    font-size: .78rem;
                    font-weight: 600;
                }

                .data-table td.actions-cell {
                    padding-left: 0;
                }
            }

            /* ===== TABS / PAGER / STATS ===== */
            .admin-tabs {
                display: flex;
                flex-wrap: wrap;
                gap: 8px;
                margin-bottom: 14px;
            }

            .admin-tab {
                padding: 7px 14px;
                border-radius: 999px;
                border: 1px solid var(--line);
                background: var(--card);
                color: var(--text);
                font-weight: 600;
                font-size: .84rem;
                transition: .2s;
            }

            .admin-tab span {
                margin-left: 4px;
                padding: 1px 8px;
                border-radius: 999px;
                background: var(--bg-soft);
                color: var(--muted);
                font-size: .75rem;
            }

            .admin-tab:hover {
                border-color: var(--primary);
                color: var(--primary);
            }

            .admin-tab.active {
                background: var(--primary);
                border-color: var(--primary);
                color: #fff;
            }

            .admin-tab.active span {
                background: rgba(255, 255, 255, .25);
                color: #fff;
            }

            .admin-pager {
                display: flex;
                align-items: center;
                justify-content: space-between;
                flex-wrap: wrap;
                gap: 10px;
                margin-top: 14px;
            }

            .admin-pager .pager {
                margin-top: 0;
            }

            .admin-pager-info {
                color: var(--muted);
                font-size: .82rem;
                font-variant-numeric: tabular-nums;
            }

            .stats-grid {
                display: grid;
                grid-template-columns: repeat(4, minmax(0, 1fr));
                gap: 14px;
                margin-bottom: 14px;
            }

            .stats-grid.is-three {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }

            .stat-card {
                background: var(--card);
                border: 1px solid var(--line);
                border-radius: 16px;
                padding: 16px;
                box-shadow: var(--shadow-sm);
            }

            .stat-icon {
                width: 36px;
                height: 36px;
                border-radius: 10px;
                display: flex;
                align-items: center;
                justify-content: center;
                margin-bottom: 10px;
            }

            .stat-num,
            .stat-num-sm {
                font-family: 'Sora', sans-serif;
                font-weight: 800;
                font-size: 1.4rem;
                font-variant-numeric: tabular-nums;
                overflow-wrap: anywhere;
            }

            .stat-num-sm {
                font-weight: 700;
                font-size: 1.1rem;
            }

            .stat-lbl {
                color: var(--muted);
                font-size: .8rem;
                margin-top: 2px;
            }

            .stat-card-sm {
                padding: 12px 16px;
            }

            @media (max-width:1023px) {
                .stats-grid {
                    grid-template-columns: repeat(2, minmax(0, 1fr));
                    gap: 10px;
                }
            }

            @media (max-width:600px) {
                .stats-grid.is-three {
                    grid-template-columns: minmax(0, 1fr);
                }

                .stat-num {
                    font-size: 1.2rem;
                }
            }

            .form-label {
                font-size: .82rem;
                font-weight: 600;
                margin-bottom: 5px;
                display: block;
            }

            .form-control,
            .form-select {
                width: 100%;
                border: 1px solid var(--line);
                border-radius: 10px;
                padding: 9px 12px;
                font-size: .88rem;
                background: var(--card);
                color: var(--text);
            }

            .form-control:focus,
            .form-select:focus {
                outline: none;
                border-color: var(--primary);
                box-shadow: 0 0 0 3px var(--primary-soft);
            }

            .modal-content {
                background: var(--card);
                color: var(--text);
                border: 1px solid var(--line);
                border-radius: 16px;
            }

            .modal-header,
            .modal-footer {
                border-color: var(--line);
            }

            .btn-close {
                filter: var(--btn-close-filter, none);
            }

            [data-theme="dark"] .btn-close {
                filter: invert(1);
            }

            @media (max-width:767px) {
                .page-head {
                    flex-direction: column;
                    align-items: flex-start;
                }
            }

            .filter-bar {
                display: flex;
                flex-wrap: wrap;
                gap: 10px;
                margin-bottom: 14px;
            }

            @media (max-width:767px) {
                .filter-select {
                    flex: 1 1 140px;
                    max-width: none;
                }
            }

            .filter-input {
                flex: 1 1 240px;
                min-width: 0;
                border: 1px solid var(--line);
                border-radius: 10px;
                padding: 9px 14px;
                font-size: .86rem;
                background: var(--card);
                color: var(--text);
            }

            .filter-select {
                max-width: 220px;
                border: 1px solid var(--line);
                border-radius: 10px;
                padding: 9px 12px;
                font-size: .86rem;
                background: var(--card);
                color: var(--text);
            }

            .filter-reset {
                display: inline-flex;
                align-items: center;
                font-size: .84rem;
                font-weight: 600;
                color: var(--muted);
            }

            .filter-reset:hover {
                color: var(--coral);
            }

            @yield('styles')
        </style>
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
            @php($pendingFeedbackCount = \App\Models\Feedback::where('status', \App\Enums\FeedbackStatus::Pending)->count())
            <a href="{{ route('admin.feedback.index') }}"
                class="nav-link {{ request()->routeIs('admin.feedback.*') ? 'active' : '' }}">
                <i class="bi bi-chat-quote"></i> Fikr-mulohazalar
                @if ($pendingFeedbackCount > 0)
                    <span style="margin-left:auto;background:var(--coral);color:#fff;font-size:.7rem;font-weight:700;padding:1px 8px;border-radius:999px;">{{ $pendingFeedbackCount }}</span>
                @endif
            </a>
            @php($newSuggestionCount = \App\Models\Suggestion::where('status', \App\Enums\SuggestionStatus::New)->count())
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

        <script src="{{ asset('vendor/bootstrap-5.0.2/bootstrap.bundle.min.js') }}">
        </script>

        <script>
            const sheet = document.getElementById('bottomSheet');
            const sheetOverlay = document.getElementById('sheetOverlay');

            document.getElementById('moreBtn')?.addEventListener('click', () => {
                sheet.classList.add('show');
                sheetOverlay.classList.add('show');
                document.body.style.overflow = 'hidden';
            });
            sheetOverlay?.addEventListener('click', () => {
                sheet.classList.remove('show');
                sheetOverlay.classList.remove('show');
                document.body.style.overflow = '';
            });

            const root = document.documentElement;
            const toggleBtn = document.getElementById('themeToggle');
            const saved = localStorage.getItem('darsqil-theme');
            if (saved) root.setAttribute('data-theme', saved);

            toggleBtn.addEventListener('click', () => {
                const next = root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
                root.setAttribute('data-theme', next);
                localStorage.setItem('darsqil-theme', next);
            });
        </script>

        @yield('scripts')
    </body>

</html>
