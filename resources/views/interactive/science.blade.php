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

        @if ($featured)
            <a href="{{ route('interactive.show', $featured) }}" class="im-featured" id="{{ $featured->value }}">
                <span class="im-featured-cells" aria-hidden="true">
                    @foreach (['H' => 1, 'C' => 6, 'O' => 8, 'Fe' => 26] as $symbol => $number)
                        <span><small>{{ $number }}</small>{{ $symbol }}</span>
                    @endforeach
                </span>
                <span class="im-featured-body">
                    <strong>{{ $featured->label() }}</strong>
                    <span>{{ $featured->description() }}</span>
                </span>
                <span class="im-featured-open">{{ __('Jadvalni ochish') }} <i class="bi bi-arrow-right"></i></span>
            </a>
        @endif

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
            const featured = document.querySelector('.im-featured');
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
            [...cards, featured].forEach((card) => card?.addEventListener('click', () => {
                try { sessionStorage.setItem(KEY, JSON.stringify({ topic: card.id, grade, top: card.getBoundingClientRect().top })); } catch { /* xotira yopiq bo'lsa, shunchaki eslab qolinmaydi */ }
            }));

            let saved = null;
            try { saved = JSON.parse(sessionStorage.getItem(KEY)); } catch { /* eslab qolingan joy yo'q */ }
            const cameBack = performance.getEntriesByType('navigation')[0]?.type === 'back_forward';
            const topic = location.hash.slice(1) || (cameBack && saved?.topic);
            const card = topic && document.getElementById(topic);
            if (!card || (card !== featured && !cards.includes(card))) { return; }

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
        .im-featured { display: flex; align-items: center; gap: 18px; margin-bottom: 22px; padding: 20px 22px; border-radius: 18px; color: #fff; text-decoration: none; background: linear-gradient(120deg, #7C3AED, #2563EB); transition: transform .2s; }
        .im-featured:hover { color: #fff; transform: translateY(-3px); }
        .im-featured-cells { display: grid; grid-template-columns: repeat(2, 38px); gap: 5px; flex-shrink: 0; }
        .im-featured-cells > span { position: relative; height: 38px; display: flex; align-items: flex-end; justify-content: center; padding-bottom: 3px; border-radius: 8px; font-weight: 700; background: rgba(255, 255, 255, .2); }
        .im-featured-cells small { position: absolute; top: 2px; left: 5px; font-size: .58rem; font-weight: 500; }
        .im-featured-body { display: flex; flex: 1; flex-direction: column; gap: 4px; min-width: 0; font-size: .92rem; line-height: 1.5; }
        .im-featured-body strong { font-size: 1.25rem; line-height: 1.3; }
        .im-featured-open { flex-shrink: 0; padding: 10px 18px; border-radius: 999px; font-weight: 600; color: #5B21B6; background: #fff; }
        @media (max-width: 640px) { .im-featured { flex-wrap: wrap; } .im-featured-body { flex-basis: 60%; } .im-featured-open { width: 100%; text-align: center; } }
        @media (prefers-reduced-motion: reduce) { .im-featured { transition: none; } .im-featured:hover { transform: none; } }
        .im-filter { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 22px; }
        .im-filter button { padding: 7px 14px; border: 1px solid var(--border); border-radius: 999px; background: var(--card); color: var(--text); font: inherit; font-size: .88rem; cursor: pointer; }
        .im-filter button[aria-pressed="true"] { border-color: var(--primary); background: var(--primary); color: #fff; }
        .im-card-last { border-color: var(--primary); }
        .im-card[hidden] { display: none; }
        .im-card-grade { color: var(--primary); font-size: .78rem; font-weight: 600; }
    </style>
@endsection
