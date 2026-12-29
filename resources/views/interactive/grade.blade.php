@extends($layout)

@section('title', $science->label().', '.__(':grade-sinf', ['grade' => $grade]))

@section('content')
    <div class="page">
        <div class="page-head">
            <div>
                @include('interactive.partials.trail')
                <h1>{{ $science->label() }}, {{ __(':grade-sinf', ['grade' => $grade]) }}</h1>
                <p class="page-sub">{{ __('Mavzuni tanlang — animatsiyasi darrov ochiladi.') }}</p>
            </div>
        </div>

        {{-- Darslikning har bir qismida (Algebra, Geometriya) boblar va paragraflar 1 dan sanaladi. --}}
        @foreach (collect($chapters)->groupBy(fn (array $chapter): string => $chapter['part'] ?? '') as $part => $partChapters)
            @php
                $lessonsBefore = array_key_first($partChapters[0]['lessons']) - 1;
            @endphp
            @if ($part !== '')
                <h2 class="im-part">{{ __($part) }}</h2>
            @endif
            @foreach ($partChapters as $chapter)
                <section class="im-chapter">
                    <h2><small>{{ __(':number-bob', ['number' => $loop->iteration]) }}</small> {{ __($chapter['title']) }}</h2>
                    <div class="im-grid">
                        @foreach ($chapter['lessons'] as $number => $lesson)
                            <a href="{{ route('interactive.lesson', [$science, $grade, $number]) }}" class="card im-card" id="mavzu-{{ $number }}">
                                <span class="im-card-icon">{{ $number - $lessonsBefore }}</span>
                                <span class="im-card-body">
                                    <strong>{{ __($lesson['title']) }} @if ($lesson['topic']->is3d()) <em>3D</em> @endif</strong>
                                    <span>{{ $lesson['topic']->description() }}</span>
                                </span>
                            </a>
                        @endforeach
                    </div>
                </section>
            @endforeach
        @endforeach

        @if ($topics)
            <section class="im-chapter">
                @if ($chapters)
                    <h2>{{ __("Qo'shimcha animatsiyalar") }}</h2>
                @endif
                <div class="im-grid">
                    @foreach ($topics as $topic)
                        <a href="{{ route('interactive.show', ['topic' => $topic, 'sinf' => $grade]) }}" class="card im-card" id="{{ $topic->value }}">
                            <span class="im-card-icon"><i class="bi {{ $topic->icon() }}"></i></span>
                            <span class="im-card-body">
                                <strong>{{ $topic->label() }} @if ($topic->is3d()) <em>3D</em> @endif</strong>
                                <span>{{ $topic->description() }}</span>
                            </span>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif
    </div>

    <script>
        (() => {
            const cards = [...document.querySelectorAll('.im-card')];
            const KEY = @json('interactive-'.$science->value.'-'.$grade);

            // Mavzu ochilganda ro'yxatdagi o'rni eslab qolinadi.
            cards.forEach((card) => card.addEventListener('click', () => {
                try { sessionStorage.setItem(KEY, JSON.stringify({ topic: card.id, top: card.getBoundingClientRect().top })); } catch { /* xotira yopiq bo'lsa, shunchaki eslab qolinmaydi */ }
            }));

            let saved = null;
            try { saved = JSON.parse(sessionStorage.getItem(KEY)); } catch { /* eslab qolingan joy yo'q */ }
            const cameBack = performance.getEntriesByType('navigation')[0]?.type === 'back_forward';
            const topic = location.hash.slice(1) || (cameBack && saved?.topic);
            const card = topic && document.getElementById(topic);
            if (!cards.includes(card)) { return; }

            history.scrollRestoration = 'manual';
            addEventListener('pagehide', () => { history.scrollRestoration = 'auto'; });
            const restore = () => {
                const top = saved?.topic === topic ? saved.top : (innerHeight - card.offsetHeight) / 2;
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
        .im-part { margin: 36px 0 18px; padding-bottom: 10px; font-size: 1.4rem; border-bottom: 2px solid var(--primary-soft); }
        .im-chapter { margin-bottom: 30px; }
        .im-chapter h2 { margin: 0 0 14px; font-size: 1.15rem; line-height: 1.4; }
        .im-chapter h2 small { margin-right: 6px; padding: 3px 10px; border-radius: 8px; font-size: .8rem; font-weight: 700; color: var(--primary); background: var(--primary-soft); }
        .im-chapter .im-card-icon { font-weight: 800; }
        .im-card-last { border-color: var(--primary); }
    </style>
@endsection
