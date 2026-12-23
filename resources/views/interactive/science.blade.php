@extends($layout)

@section('title', $science->label())

@section('content')
    <div class="page">
        <div class="page-head">
            <div>
                <a href="{{ route('interactive.index') }}" class="im-back"><i class="bi bi-arrow-left"></i> {{ __('Fanlar') }}</a>
                <h1>{{ $science->label() }}</h1>
                <p class="page-sub">{{ __("Mavzuni tanlang, bosing va jonli ko'ring: 3D modellar va animatsiyalar bilan.") }}</p>
            </div>
        </div>

        <div class="im-filter" role="group" aria-label="{{ __("Sinf bo'yicha ajratish") }}">
            <button type="button" data-grade="" aria-pressed="true">{{ __('Hammasi') }}</button>
            @foreach ($grades as $grade)
                <button type="button" data-grade="{{ $grade }}" aria-pressed="false">{{ __(':grade-sinf', ['grade' => $grade]) }}</button>
            @endforeach
        </div>

        <div class="im-grid">
            @foreach ($topics as $topic)
                <a href="{{ route('interactive.show', $topic) }}" class="card im-card" id="{{ $topic->value }}" data-grades="{{ implode(' ', $topic->grades()) }}">
                    <span class="im-card-icon"><i class="bi {{ $topic->icon() }}"></i></span>
                    <span class="im-card-body">
                        <strong>{{ $topic->label() }} @if ($topic->is3d()) <em>3D</em> @endif</strong>
                        <span>{{ $topic->description() }}</span>
                        <span class="im-card-grade">{{ __(':grade-sinf', ['grade' => implode(', ', $topic->grades())]) }}</span>
                    </span>
                </a>
            @endforeach
        </div>
    </div>

    <script>
        (() => {
            const cards = [...document.querySelectorAll('.im-card')];
            const buttons = [...document.querySelectorAll('.im-filter button')];
            const KEY = @json('interactive-'.$science->value);
            let grade = '';

            const filter = (value) => {
                grade = value;
                buttons.forEach((button) => button.setAttribute('aria-pressed', String(button.dataset.grade === grade)));
                cards.forEach((card) => { card.hidden = grade !== '' && !card.dataset.grades.split(' ').includes(grade); });
            };
            buttons.forEach((button) => button.addEventListener('click', () => filter(button.dataset.grade)));

            // Mavzu ochilganda ro'yxatdagi o'rni va tanlangan sinf eslab qolinadi.
            cards.forEach((card) => card.addEventListener('click', () => {
                try { sessionStorage.setItem(KEY, JSON.stringify({ topic: card.id, grade, top: card.getBoundingClientRect().top })); } catch { /* xotira yopiq bo'lsa, shunchaki eslab qolinmaydi */ }
            }));

            let saved = null;
            try { saved = JSON.parse(sessionStorage.getItem(KEY)); } catch { /* eslab qolingan joy yo'q */ }
            const cameBack = performance.getEntriesByType('navigation')[0]?.type === 'back_forward';
            const topic = location.hash.slice(1) || (cameBack && saved?.topic);
            const card = topic && document.getElementById(topic);
            if (!card || !cards.includes(card)) { return; }

            const known = saved?.topic === topic;
            if (known && buttons.some((button) => button.dataset.grade === saved.grade)) { filter(saved.grade); }
            history.scrollRestoration = 'manual';
            addEventListener('pagehide', () => { history.scrollRestoration = 'auto'; });
            const restore = () => {
                const top = known ? saved.top : (innerHeight - card.offsetHeight) / 2;
                scrollTo({ top: scrollY + card.getBoundingClientRect().top - top, behavior: 'instant' });
            };
            restore();
            const placed = scrollY;
            addEventListener('load', () => { if (Math.abs(scrollY - placed) < 2 || location.hash) { restore(); } }, { once: true });
            card.classList.add('im-card-last');
        })();
    </script>

    @include('interactive.partials.card-styles')
    <style>
        .im-back { display: inline-block; margin-bottom: 6px; font-size: .88rem; font-weight: 600; color: var(--primary); text-decoration: none; }
        .im-filter { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 22px; }
        .im-filter button { padding: 7px 14px; border: 1px solid var(--border); border-radius: 999px; background: var(--card); color: var(--text); font: inherit; font-size: .88rem; cursor: pointer; }
        .im-filter button[aria-pressed="true"] { border-color: var(--primary); background: var(--primary); color: #fff; }
        .im-card-last { border-color: var(--primary); }
        .im-card[hidden] { display: none; }
        .im-card-grade { color: var(--primary); font-size: .78rem; font-weight: 600; }
    </style>
@endsection
