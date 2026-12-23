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
    </div>

    <script>
        document.querySelectorAll('.im-filter button').forEach((button) => button.addEventListener('click', () => {
            const { grade } = button.dataset;
            document.querySelectorAll('.im-filter button').forEach((other) => other.setAttribute('aria-pressed', String(other === button)));
            document.querySelectorAll('.im-card').forEach((card) => { card.hidden = grade !== '' && !card.dataset.grades.split(' ').includes(grade); });
        }));
    </script>

    @include('interactive.partials.card-styles')
    <style>
        .im-back { display: inline-block; margin-bottom: 6px; font-size: .88rem; font-weight: 600; color: var(--primary); text-decoration: none; }
        .im-filter { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 22px; }
        .im-filter button { padding: 7px 14px; border: 1px solid var(--border); border-radius: 999px; background: var(--card); color: var(--text); font: inherit; font-size: .88rem; cursor: pointer; }
        .im-filter button[aria-pressed="true"] { border-color: var(--primary); background: var(--primary); color: #fff; }
        .im-card[hidden] { display: none; }
        .im-card-grade { color: var(--primary); font-size: .78rem; font-weight: 600; }
    </style>
@endsection
