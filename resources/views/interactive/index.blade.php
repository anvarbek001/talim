@extends($layout)

@section('title', __('Interaktiv mavzular'))

@section('content')
    <div class="page">
        <div class="page-head">
            <div>
                <h1>{{ __('Interaktiv mavzular') }}</h1>
                <p class="page-sub">{{ __("Mavzuni tanlang, bosing va jonli ko'ring: 3D modellar va animatsiyalar bilan.") }}</p>
            </div>
        </div>

        <div class="im-filter" role="group" aria-label="{{ __("Sinf bo'yicha ajratish") }}">
            <button type="button" data-grade="" aria-pressed="true">{{ __('Hammasi') }}</button>
            @foreach ($grades as $grade)
                <button type="button" data-grade="{{ $grade }}" aria-pressed="false">{{ __(':grade-sinf', ['grade' => $grade]) }}</button>
            @endforeach
        </div>

        @foreach ($topicsByScience as $science => $topics)
            <section class="im-science">
                <h2>{{ $science }}</h2>
                <div class="im-grid">
                    @foreach ($topics as $topic)
                        <a href="{{ route('interactive.show', $topic) }}" class="card im-card" data-grades="{{ implode(' ', $topic->grades()) }}">
                            <span class="im-card-icon"><i class="bi {{ $topic->icon() }}"></i></span>
                            <span class="im-card-body">
                                <strong>{{ $topic->label() }} @if ($topic->is3d()) <em>3D</em> @endif</strong>
                                <span>{{ $topic->description() }}</span>
                                <span class="im-card-grade">{{ __(':grade-sinf', ['grade' => implode(', ', $topic->grades())]) }}</span>
                            </span>
                        </a>
                    @endforeach
                </div>
            </section>
        @endforeach
    </div>

    <script>
        document.querySelectorAll('.im-filter button').forEach((button) => button.addEventListener('click', () => {
            const { grade } = button.dataset;
            document.querySelectorAll('.im-filter button').forEach((other) => other.setAttribute('aria-pressed', String(other === button)));
            document.querySelectorAll('.im-science').forEach((section) => {
                const cards = [...section.querySelectorAll('.im-card')];
                cards.forEach((card) => { card.hidden = grade !== '' && !card.dataset.grades.split(' ').includes(grade); });
                section.hidden = cards.every((card) => card.hidden);
            });
        }));
    </script>

    <style>
        .im-filter { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 22px; }
        .im-filter button { padding: 7px 14px; border: 1px solid var(--border); border-radius: 999px; background: var(--card); color: var(--text); font: inherit; font-size: .88rem; cursor: pointer; }
        .im-filter button[aria-pressed="true"] { border-color: var(--primary); background: var(--primary); color: #fff; }
        .im-card[hidden], .im-science[hidden] { display: none; }
        .im-card-grade { color: var(--primary); font-size: .78rem; font-weight: 600; }
        .im-science { margin-bottom: 28px; }
        .im-science h2 { font-size: 1.1rem; margin: 0 0 12px; }
        .im-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(min(300px, 100%), 1fr)); gap: 14px; }
        .im-card { display: flex; gap: 14px; align-items: flex-start; margin: 0; padding: 18px; color: var(--text); text-decoration: none; transition: border-color .2s, transform .2s; }
        .im-card:hover { color: var(--text); border-color: var(--primary); transform: translateY(-3px); }
        .im-card-icon { width: 46px; height: 46px; flex-shrink: 0; border-radius: 13px; display: flex; align-items: center; justify-content: center; font-size: 1.25rem; color: #fff; background: linear-gradient(120deg, #7C3AED, #2563EB); }
        .im-card-body { display: flex; flex-direction: column; gap: 4px; min-width: 0; color: var(--muted); font-size: .86rem; line-height: 1.5; }
        .im-card strong { color: var(--text); font-size: 1rem; line-height: 1.35; }
        .im-card em { margin-left: 4px; padding: 1px 7px; border-radius: 6px; font-style: normal; font-size: .72rem; color: var(--primary); background: var(--primary-soft); }
        @media (prefers-reduced-motion: reduce) { .im-card { transition: none; } .im-card:hover { transform: none; } }
    </style>
@endsection
