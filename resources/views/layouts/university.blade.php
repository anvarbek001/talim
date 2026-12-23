<!DOCTYPE html>
<html lang="uz" data-theme="light">

<head>
    <meta charset="UTF-8">
    @include('partials.favicon')
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>@hasSection('title') @yield('title') — DarsQil @else OTM kabineti — DarsQil @endif</title>

    <link href="{{ asset('vendor/bootstrap-5.3.3/bootstrap.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/bootstrap-theme.css') }}?v={{ @filemtime(public_path('css/bootstrap-theme.css')) }}">
    <link
        href="{{ asset('vendor/fonts/fonts.css') }}"
        rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap-icons-1.11.3/bootstrap-icons.min.css') }}">

    <link rel="stylesheet" href="{{ asset('css/layouts/university.css') }}?v={{ @filemtime(public_path('css/layouts/university.css')) }}">
</head>

<body>

    <aside class="sidebar">
        <div class="brand">
            <div class="dot">D</div><span>DarsQil</span>
        </div>

        <div class="nav-eyebrow">Boshqaruv</div>
        @if (auth()->user()->canViewUniversity())
            <a href="{{ route('university.show') }}"
                class="nav-link {{ request()->routeIs('university.show') ? 'active' : '' }}">
                <i class="bi bi-bank2"></i>
                Universitetim
            </a>
        @endif

        <a href="{{ route('universities.index') }}"
            class="nav-link {{ request()->routeIs('universities.index') ? 'active' : '' }}"><i
                class="bi bi-bar-chart-line"></i>
            Statistika</a>
        @if (!auth()->user()->canViewUniversity())
            <a href="{{ route('guruhs.index') }}"
                class="nav-link {{ request()->routeIs('guruhs.index') ? 'active' : '' }}">
                <i class="bi bi-people"></i> Guruhlarim
            </a>

            <a href="{{ route('darses.index') }}"
                class="nav-link {{ request()->routeIs('darses.index') ? 'active' : '' }}">
                <i class="bi bi-journal-bookmark"></i> Darslarim
            </a>

            <a href="{{ route('interesting.index') }}"
                class="nav-link {{ request()->routeIs('interesting.index') ? 'active' : '' }}">
                <i class="bi bi-book-half"></i> Qiziqarli dars
            </a>
            <div class="nav-eyebrow">Hisob</div>
            <a href="{{ route('payments.index') }}"
                class="nav-link {{ request()->routeIs('payments.*') ? 'active' : '' }}">
                <i class="bi bi-wallet2"></i> To'lovlarim
            </a>

            {{-- <a href="#" class="nav-link">
                <i class="bi bi-book"></i> Qo'llanmalar
            </a> --}}
        @endif

        <div class="sidebar-foot">
            <div class="mini-avatar">{{ mb_strtoupper(mb_substr(auth()->user()->name ?? '', 0, 2)) }}</div>
            <div>
                <div style="font-size:.85rem;font-weight:700;">{{ auth()->user()->name }}</div>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout-icon-btn" style="background: transparent;" title="Chiqish"><i
                        class="bi bi-box-arrow-right"></i></button>
            </form>
        </div>
    </aside>

    <div class="main">
        <div class="topbar">
            <div class="greet">
                <div class="greet-eyebrow">{{ auth()->user()->university->title ?? '' }}</div>
                <h1>{{ auth()->user()->name ?? '' }}</h1>
                <div class="balance">
                    <p><span style="color: greenyellow;">Balans:</span> <span
                            style="color:skyblue;">{{ number_format((int) auth()->user()->balance, 0, '.', ' ') }} so'm</span></p>
                </div>
            </div>
            <div class="topbar-right">
                <button class="icon-btn theme-toggle" id="themeToggle" title="Rejimni almashtirish">
                    <i class="bi bi-moon-stars-fill"></i>
                    <i class="bi bi-sun-fill"></i>
                </button>
                @include('layouts.partials.suggestion-button')
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="icon-btn" title="Chiqish"><i
                            class="bi bi-box-arrow-right"></i></button>
                </form>
                <div class="avatar-lg">{{ mb_strtoupper(mb_substr(auth()->user()->name ?? '', 0, 2)) }}</div>
            </div>
        </div>

        @yield('body')

        <div class="toast-stack" id="toastStack"></div>
    </div>

    <script src="{{ asset('vendor/bootstrap-5.3.3/bootstrap.bundle.min.js') }}">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

    <script src="{{ asset('js/layouts/university.js') }}?v={{ @filemtime(public_path('js/layouts/university.js')) }}"></script>

    <script>
        function showToast(type, message, title = null) {
            const stack = document.getElementById('toastStack');
            if (!stack || !message) return;

            const isSuccess = type === 'success';
            const defaultTitle = isSuccess ? 'Muvaffaqiyatli' : 'Xatolik';
            const icon = isSuccess ? 'bi-check-circle-fill' : 'bi-exclamation-circle-fill';

            const item = document.createElement('div');
            item.className = `toast-item ${isSuccess ? 'success' : 'error'}`;
            item.innerHTML = `
            <div class="toast-icon"><i class="bi ${icon}"></i></div>
            <div class="toast-body">
                <div class="toast-title">${title || defaultTitle}</div>
                <div class="toast-text">${message}</div>
            </div>
            <button class="toast-close" aria-label="Yopish"><i class="bi bi-x-lg"></i></button>
        `;

            stack.appendChild(item);

            const remove = () => {
                item.classList.add('hide');
                setTimeout(() => item.remove(), 280);
            };

            item.querySelector('.toast-close').addEventListener('click', remove);
            setTimeout(remove, 5000);
        }

        // Backenddan (Laravel session flash) kelgan xabarlarni avtomatik ko'rsatish
        @if (session('success'))
            showToast('success', @json(session('success')));
        @endif

        @if (session('error'))
            showToast('error', @json(session('error')));
        @endif

        @if ($errors->any())
            showToast('error', @json($errors->first()));
        @endif
    </script>

    @stack('scripts')
</body>

</html>
